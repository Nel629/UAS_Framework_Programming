<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendedAnime extends Model
{
    protected $table = 'recommended_animes';

    protected $fillable = [
        'kitsu_anime_id',
        'title',
        'poster_url',
        'note',
        'category_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kitsu_anime_id' => 'integer',
            'is_active'      => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Hanya anime rekomendasi yang berstatus aktif (tampil di beranda). */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
