@if ($picks->isNotEmpty())
    <section class="mt-10">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold">Pilihan AniWorld</h2>
            <span class="text-xs text-muted">Dipilih oleh admin</span>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6">
            @foreach ($picks as $pick)
                <a href="{{ route('anime.show', $pick->kitsu_anime_id) }}" class="group block">
                    <div class="relative aspect-[2/3] overflow-hidden rounded-xl border border-line bg-card transition duration-300 group-hover:-translate-y-1 group-hover:border-primary/60 group-hover:shadow-lg group-hover:shadow-primary/20">
                        <div class="absolute inset-0 flex items-center justify-center bg-linear-to-br from-card to-surface px-3 text-center text-xs text-muted">
                            Poster tidak tersedia
                        </div>

                        @if ($pick->poster_url)
                            <img src="{{ $pick->poster_url }}" alt="Poster {{ $pick->title }}" loading="lazy" onerror="this.remove()"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @endif

                        @if ($pick->category)
                            <span class="absolute left-2 top-2 rounded-lg bg-primary/80 px-2 py-1 text-xs font-semibold backdrop-blur">
                                {{ $pick->category->name }}
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-2 line-clamp-2 text-sm font-semibold leading-snug transition group-hover:text-primary">{{ $pick->title }}</h3>
                    @if ($pick->note)
                        <p class="mt-0.5 line-clamp-2 text-xs text-muted">{{ $pick->note }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    </section>
@endif
