<?php

namespace App\View\Components;

use App\Models\RecommendedAnime;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Throwable;

/**
 * Bagian "Pilihan AniWorld" di beranda: anime rekomendasi aktif dari database lokal.
 * Dipakai di view dengan: <x-editor-picks />
 */
class EditorPicks extends Component
{
    public Collection $picks;

    public function __construct()
    {
        try {
            $this->picks = RecommendedAnime::query()
                ->active()
                ->with('category')
                ->latest()
                ->take(6)
                ->get();
        } catch (Throwable $e) {
            // Jika tabel belum dimigrasi, beranda tetap tampil (tanpa bagian ini).
            $this->picks = collect();
        }
    }

    public function render(): View
    {
        return view('components.editor-picks');
    }
}
