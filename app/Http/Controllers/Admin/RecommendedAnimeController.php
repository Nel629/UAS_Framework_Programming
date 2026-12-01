<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RecommendedAnimeRequest;
use App\Models\Category;
use App\Models\RecommendedAnime;
use App\Services\KitsuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecommendedAnimeController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $items = RecommendedAnime::with('category')
            ->when($keyword !== '', fn ($query) => $query->where('title', 'like', '%' . $keyword . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.recommended.index', compact('items', 'keyword'));
    }

    public function create()
    {
        return view('admin.recommended.create', [
            'item'       => new RecommendedAnime(['is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(RecommendedAnimeRequest $request)
    {
        RecommendedAnime::create($request->validated());

        return redirect()->route('admin.recommended.index')
            ->with('success', 'Anime rekomendasi berhasil ditambahkan.');
    }

    public function edit(RecommendedAnime $recommended)
    {
        return view('admin.recommended.edit', [
            'item'       => $recommended,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(RecommendedAnimeRequest $request, RecommendedAnime $recommended)
    {
        $recommended->update($request->validated());

        return redirect()->route('admin.recommended.index')
            ->with('success', 'Anime rekomendasi berhasil diperbarui.');
    }

    public function destroy(RecommendedAnime $recommended)
    {
        $title = $recommended->title;
        $recommended->delete();

        return redirect()->route('admin.recommended.index')
            ->with('success', "\"{$title}\" dihapus dari daftar rekomendasi.");
    }

    /**
     * Pencarian anime di Kitsu untuk membantu admin mengisi form.
     * Data Kitsu hanya DIBACA; yang disimpan ke database lokal hanya ID, judul, dan poster.
     */
    public function searchKitsu(Request $request, KitsuService $kitsu): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));

        if (mb_strlen($keyword) < 2) {
            return response()->json(['ok' => false, 'message' => 'Ketik minimal 2 karakter.', 'items' => []], 422);
        }

        $result = $kitsu->search($keyword, 1, 6);

        if (! $result['ok']) {
            return response()->json([
                'ok'      => false,
                'message' => $result['error'] ?? 'Kitsu API tidak dapat diakses.',
                'items'   => [],
            ], 502);
        }

        $items = collect($result['items'])->map(fn (array $anime) => [
            'id'      => (int) $anime['id'],
            'title'   => $anime['title'],
            'poster'  => $anime['poster'],
            'subtype' => $anime['subtype'],
            'rating'  => $anime['rating'],
        ])->values();

        return response()->json(['ok' => true, 'items' => $items]);
    }
}
