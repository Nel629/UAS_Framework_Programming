<?php

namespace App\Http\Controllers;

use App\Services\KitsuService;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct(private KitsuService $kitsu)
    {
    }

    /** Daftar favorit milik pengguna (dari MySQL, tanpa memanggil Kitsu). */
    public function index(Request $request)
    {
        $favorites = $request->user()
            ->favorites()
            ->latest()
            ->paginate(20);

        return view('favorites.index', ['favorites' => $favorites]);
    }

    /** Tambah favorit. Data judul dan poster diambil dari Kitsu, bukan dari input pengguna. */
    public function store(Request $request, string $id)
    {
        $result = $this->kitsu->find($id);

        if (! $result['ok']) {
            return back()->with('error', 'Anime tidak dapat ditambahkan: ' . $result['error']);
        }

        $anime = $result['anime'];

        $favorite = $request->user()->favorites()->firstOrCreate(
            ['kitsu_anime_id' => (int) $anime['id']],
            ['anime_title' => $anime['title'], 'anime_poster' => $anime['poster']]
        );

        return back()->with(
            $favorite->wasRecentlyCreated ? 'success' : 'info',
            $favorite->wasRecentlyCreated
                ? '"' . $anime['title'] . '" ditambahkan ke favorit.'
                : '"' . $anime['title'] . '" sudah ada di favorit Anda.'
        );
    }

    /** Hapus favorit. */
    public function destroy(Request $request, string $id)
    {
        $request->user()->favorites()->where('kitsu_anime_id', (int) $id)->delete();

        return back()->with('success', 'Anime dihapus dari favorit.');
    }
}