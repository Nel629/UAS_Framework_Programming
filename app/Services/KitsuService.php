<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class KitsuService
{
    /** Kitsu membatasi maksimal 20 data per permintaan. */
    private const MAX_PER_PAGE = 20;

    // ---------------------------------------------------------------
    // METODE PUBLIK (dipanggil oleh controller)
    // ---------------------------------------------------------------

    /** Daftar anime populer (urut peringkat popularitas). */
    public function popular(int $page = 1, int $perPage = 20): array
    {
        return $this->animeList(['sort' => 'popularityRank'], $page, $perPage);
    }

    /** Anime terbaru (urut tanggal tayang terbaru). */
    public function latest(int $page = 1, int $perPage = 20): array
    {
        return $this->animeList(['sort' => '-startDate'], $page, $perPage);
    }

    /** Pencarian berdasarkan judul memakai filter[text]. */
    public function search(string $keyword, int $page = 1, int $perPage = 20): array
    {
        $keyword = mb_substr(trim($keyword), 0, 100);

        if ($keyword === '') {
            return $this->emptyList($page, $perPage);
        }

        return $this->animeList(['filter[text]' => $keyword], $page, $perPage);
    }

        /** Daftar kategori/genre populer untuk dropdown filter (di-cache lebih lama). */
    public function categories(int $limit = 20): array
    {
        $res = $this->get('/categories', [
            'page[limit]' => $limit,
            'sort'        => '-totalMediaCount',
        ]);

        if (! $res['ok']) {
            return [];
        }

        return collect($res['body']['data'] ?? [])
            ->map(fn (array $c) => [
                'slug'  => $c['attributes']['slug'] ?? null,
                'title' => $c['attributes']['title'] ?? null,
            ])
            ->filter(fn (array $c) => $c['slug'] && $c['title'])
            ->values()
            ->all();
    }

    /** Detail satu anime berdasarkan ID. */
    public function find(int|string $id): array
    {
        if (! ctype_digit((string) $id)) {
            return ['ok' => false, 'anime' => null, 'error' => 'ID anime tidak valid.'];
        }

        $res = $this->get('/anime/' . $id);

        if (! $res['ok']) {
            return ['ok' => false, 'anime' => null, 'error' => $res['error']];
        }

        $anime = $this->normalize($res['body']['data'] ?? []);

        // Konten dewasa diperlakukan seolah tidak ada.
        if (! $anime['is_safe']) {
            return ['ok' => false, 'anime' => null, 'error' => 'Anime tidak ditemukan.'];
        }

        return ['ok' => true, 'anime' => $anime, 'error' => null];
    }

    /** Metode umum untuk daftar anime (dipakai metode lain di atas). */
    public function animeList(array $params = [], int $page = 1, int $perPage = 20): array
    {
        $page    = max(1, $page);
        $perPage = min(max(1, $perPage), self::MAX_PER_PAGE);

        $query = array_merge($params, [
            'page[limit]'  => $perPage,
            'page[offset]' => ($page - 1) * $perPage,
        ]);

        $res = $this->get('/anime', $query);

        if (! $res['ok']) {
            return $this->emptyList($page, $perPage, $res['error']);
        }

        $items = collect($res['body']['data'] ?? [])
            ->map(fn (array $row) => $this->normalize($row))
            ->filter(fn (array $anime) => $anime['is_safe'])
            ->values()
            ->all();

        return [
            'ok'       => true,
            'items'    => $items,
            'total'    => $res['body']['meta']['count'] ?? null,
            'page'     => $page,
            'per_page' => $perPage,
            'error'    => null,
        ];
    }

    // ---------------------------------------------------------------
    // METODE INTERNAL
    // ---------------------------------------------------------------

    /** Memanggil Kitsu API dengan timeout, cache, dan penanganan error. */
    private function get(string $path, array $query = []): array
    {
        $key = 'kitsu:' . md5($path . json_encode($query));

        $cached = Cache::get($key);
        if ($cached !== null) {
            return $cached;
        }

        try {
            $response = Http::withHeaders(['Accept' => 'application/vnd.api+json'])
                ->timeout((int) config('services.kitsu.timeout', 10))
                ->retry(2, 300, throw: false)
                ->get(rtrim(config('services.kitsu.base_url'), '/') . $path, $query);
        } catch (Throwable $e) {
            Log::warning('Kitsu API tidak terjangkau: ' . $e->getMessage());

            return $this->failure('Tidak dapat terhubung ke Kitsu API. Periksa koneksi internet Anda.');
        }

        if ($response->status() === 404) {
            return $this->failure('Data tidak ditemukan.');
        }

        if ($response->failed()) {
            Log::warning('Kitsu API error ' . $response->status() . ' pada ' . $path);

            return $this->failure('Kitsu API sedang bermasalah. Coba lagi beberapa saat lagi.');
        }

        $result = ['ok' => true, 'body' => $response->json() ?? [], 'error' => null];

        Cache::put($key, $result, (int) config('services.kitsu.cache_ttl', 600));

        return $result;
    }

    /** Mengubah satu data JSON:API Kitsu menjadi array datar untuk view. */
    private function normalize(array $row): array
    {
        $a      = $row['attributes'] ?? [];
        $poster = $a['posterImage'] ?? [];
        $cover  = $a['coverImage'] ?? [];
        $titles = $a['titles'] ?? [];

        $ageRating = $a['ageRating'] ?? null;
        $rating    = isset($a['averageRating']) ? round(((float) $a['averageRating']) / 10, 1) : null;

        return [
            'id'             => $row['id'] ?? null,
            'title'          => $a['canonicalTitle'] ?? ($titles['en'] ?? $titles['en_jp'] ?? 'Tanpa judul'),
            'alt_titles'     => array_filter($titles),
            'synopsis'       => $a['synopsis'] ?? null,
            'poster'         => $poster['small'] ?? $poster['medium'] ?? $poster['original'] ?? null,
            'poster_large'   => $poster['large'] ?? $poster['original'] ?? null,
            'cover'          => $cover['large'] ?? $cover['original'] ?? null,
            'cover_small'    => $cover['small'] ?? $cover['large'] ?? null,
            'rating'         => $rating,
            'episodes'       => $a['episodeCount'] ?? null,
            'episode_length' => $a['episodeLength'] ?? null,
            'status'         => $a['status'] ?? null,
            'status_label'   => $this->statusLabel($a['status'] ?? null),
            'subtype'        => $a['subtype'] ?? null,
            'start_date'     => $a['startDate'] ?? null,
            'end_date'       => $a['endDate'] ?? null,
            'age_rating'     => $ageRating,
            'age_guide'      => $a['ageRatingGuide'] ?? null,
            'youtube_id'     => $a['youtubeVideoId'] ?? null,
            'is_safe'        => ! ($a['nsfw'] ?? false) && $ageRating !== 'R18',
        ];
    }

    private function statusLabel(?string $status): string
    {
        return match ($status) {
            'current'    => 'Sedang Tayang',
            'finished'   => 'Selesai',
            'upcoming'   => 'Akan Tayang',
            'unreleased' => 'Belum Rilis',
            'tba'        => 'Segera Diumumkan',
            default      => 'Tidak diketahui',
        };
    }

    private function failure(string $message): array
    {
        return ['ok' => false, 'body' => [], 'error' => $message];
    }

    private function emptyList(int $page, int $perPage, ?string $error = null): array
    {
        return [
            'ok'       => $error === null,
            'items'    => [],
            'total'    => 0,
            'page'     => $page,
            'per_page' => $perPage,
            'error'    => $error,
        ];
    }
}