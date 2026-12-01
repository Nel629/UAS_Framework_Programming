<?php

namespace App\Http\Controllers;

use App\Services\KitsuService;

class DashboardController extends Controller
{
    public function __construct(private KitsuService $kitsu)
    {
    }

    public function index()
    {
        // Tiga permintaan ke Kitsu (hasilnya di-cache 10 menit)
        $popular     = $this->kitsu->popular(1, 20);
        $latest      = $this->kitsu->animeList(
            ['sort' => '-startDate', 'filter[status]' => 'current'], 1, 12
        );
        $recommended = $this->kitsu->animeList(['sort' => 'ratingRank'], 1, 12);

        $items = collect($popular['items']);

        // Hero: anime populer pertama yang punya cover
        $hero   = $items->first(fn ($a) => $a['cover']);
        $heroId = $hero['id'] ?? null;

        // Featured: 4 anime berikutnya yang punya cover
        $featured = $items
            ->filter(fn ($a) => $a['cover'] && $a['id'] !== $heroId)
            ->take(4)
            ->values();

        // Popular: sisanya (di luar hero dan featured), maksimal 12
        $usedIds    = $featured->pluck('id')->push($heroId)->all();
        $popularRow = $items->reject(fn ($a) => in_array($a['id'], $usedIds, true))
            ->take(12)
            ->values();

        return view('dashboard.index', [
            'hero'        => $hero,
            'featured'    => $featured,
            'popularRow'  => $popularRow,
            'latest'      => $latest['items'],
            'recommended' => $recommended['items'],
            'error'       => $popular['error'],
        ]);
    }
}