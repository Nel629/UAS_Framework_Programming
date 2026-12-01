@props(['anime'])

<a href="{{ route('anime.show', $anime['id']) }}" class="group block">
    <div class="relative aspect-[2/3] overflow-hidden rounded-xl border border-line bg-card transition duration-300 group-hover:-translate-y-1 group-hover:border-primary/60 group-hover:shadow-lg group-hover:shadow-primary/20">

        {{-- Cadangan jika poster tidak ada atau gagal dimuat --}}
        <div class="absolute inset-0 flex items-center justify-center bg-linear-to-br from-card to-surface px-3 text-center text-xs text-muted">
            Poster tidak tersedia
        </div>

        @if ($anime['poster'])
            <img src="{{ $anime['poster'] }}" alt="Poster {{ $anime['title'] }}"
                 loading="lazy" onerror="this.remove()"
                 class="absolute inset-0 h-full w-full object-cover">
        @endif

        @if ($anime['rating'])
            <span class="absolute right-2 top-2 flex items-center gap-1 rounded-lg bg-black/70 px-2 py-1 text-xs font-semibold backdrop-blur">
                <span class="text-yellow-400">★</span>{{ number_format($anime['rating'], 1) }}
            </span>
        @endif
    </div>

    <h3 class="mt-2 line-clamp-2 text-sm font-semibold leading-snug transition group-hover:text-primary">
        {{ $anime['title'] }}
    </h3>
    <p class="mt-0.5 text-xs text-muted">
        {{ $anime['subtype'] ?? 'Anime' }} · {{ $anime['episodes'] ? $anime['episodes'] . ' eps' : '? eps' }}
    </p>
</a>