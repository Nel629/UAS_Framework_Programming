<?php

namespace App\Http\Controllers;

use App\Services\KitsuService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AnimeController extends Controller
{
    private const PER_PAGE = 20;
    private const MAX_PAGE = 500; // batas offset Kitsu (~10.000 data)

    public function __construct(private KitsuService $kitsu)
    {
    }

    /** Halaman Explore: grid anime + filter + pagination. */
    public function index(Request $request)
    {
        $data = $request->validate([
            'sort'     => 'nullable|in:popularityRank,-averageRating,-startDate,-userCount',
            'status'   => 'nullable|in:current,finished,upcoming',
            'subtype'  => 'nullable|in:TV,movie,OVA,ONA,special,music',
            'year'     => 'nullable|integer|between:1960,' . ((int) date('Y') + 1),
            'category' => 'nullable|regex:/^[a-z0-9-]+$/|max:60',
            'page'     => 'nullable|integer|min:1',
        ]);

        $page = min((int) ($data['page'] ?? 1), self::MAX_PAGE);

        $params = ['sort' => $data['sort'] ?? 'popularityRank'];
        if (! empty($data['status']))   $params['filter[status]']     = $data['status'];
        if (! empty($data['subtype']))  $params['filter[subtype]']    = $data['subtype'];
        if (! empty($data['year']))     $params['filter[year]']       = $data['year'];
        if (! empty($data['category'])) $params['filter[categories]'] = $data['category'];

        $result = $this->kitsu->animeList($params, $page, self::PER_PAGE);

        $total = min((int) ($result['total'] ?? 0), self::MAX_PAGE * self::PER_PAGE);

        $paginator = (new LengthAwarePaginator(
            $result['items'], $total, self::PER_PAGE, $page,
            ['path' => route('anime.index')]
        ))->withQueryString();

        return view('anime.index', [
            'paginator'  => $paginator,
            'error'      => $result['error'],
            'categories' => $this->kitsu->categories(),
            'filters'    => $data,
            'total'      => (int) ($result['total'] ?? 0),
        ]);
    }

        /** Halaman Search: pencarian anime berdasarkan judul. */
    public function search(Request $request)
    {
        $data = $request->validate([
            'q'    => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        $keyword = trim($data['q'] ?? '');
        $page    = min((int) ($data['page'] ?? 1), self::MAX_PAGE);

        $paginator = null;
        $error     = null;
        $total     = 0;

        if ($keyword !== '') {
            $result = $this->kitsu->search($keyword, $page, self::PER_PAGE);

            $total = (int) ($result['total'] ?? 0);
            $error = $result['error'];

            $paginator = (new LengthAwarePaginator(
                $result['items'],
                min($total, self::MAX_PAGE * self::PER_PAGE),
                self::PER_PAGE,
                $page,
                ['path' => route('anime.search')]
            ))->withQueryString();
        }

        return view('anime.search', [
            'keyword'   => $keyword,
            'paginator' => $paginator,
            'error'     => $error,
            'total'     => $total,
        ]);
    }

        /** Halaman detail satu anime. */
        public function show(Request $request, string $id)
    {
        $result = $this->kitsu->find($id);

        if (! $result['ok']) {
            abort_if(in_array($result['error'], ['Data tidak ditemukan.', 'Anime tidak ditemukan.', 'ID anime tidak valid.'], true), 404);

            return view('anime.show', [
                'anime' => null, 'error' => $result['error'],
                'back' => $this->backUrl(), 'isFavorite' => false,
            ]);
        }

        $isFavorite = $request->user()
            ? $request->user()->favorites()->where('kitsu_anime_id', (int) $id)->exists()
            : false;

        return view('anime.show', [
            'anime' => $result['anime'], 'error' => null,
            'back' => $this->backUrl(), 'isFavorite' => $isFavorite,
        ]);
    }

    /** URL tombol kembali: halaman sebelumnya jika masih di AniWorld, selain itu Explore. */
    private function backUrl(): string
    {
        $previous = url()->previous();

        return str_starts_with($previous, url('/')) && $previous !== url()->current()
            ? $previous
            : route('anime.index');
    }
}