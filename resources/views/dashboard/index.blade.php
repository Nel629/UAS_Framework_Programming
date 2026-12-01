@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- ERROR STATE --}}
    @if ($error)
        <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            {{ $error }}
        </div>
    @endif

    {{-- HERO BANNER --}}
    @if ($hero)
        <section class="relative overflow-hidden rounded-3xl border border-line bg-card">
            <img src="{{ $hero['cover'] }}" alt="" fetchpriority="high"
                 class="absolute inset-0 h-full w-full object-cover opacity-70">
            <div class="absolute inset-0 bg-linear-to-r from-base via-base/70 to-transparent"></div>
            <div class="absolute inset-0 bg-linear-to-t from-base via-transparent to-transparent"></div>

            <div class="relative flex min-h-[360px] max-w-2xl flex-col justify-end gap-4 p-6 sm:p-10 lg:min-h-[440px]">
                <span class="w-fit rounded-full bg-primary/20 px-3 py-1 text-xs font-semibold text-primary ring-1 ring-primary/40">
                    ★ Trending Sekarang
                </span>

                <h1 class="text-3xl font-extrabold leading-tight sm:text-5xl">{{ $hero['title'] }}</h1>

                <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-muted">
                    @if ($hero['rating'])
                        <span class="font-semibold text-yellow-400">★ {{ number_format($hero['rating'], 1) }}</span>
                    @endif
                    <span>{{ $hero['subtype'] ?? 'Anime' }}</span>
                    <span>{{ $hero['episodes'] ? $hero['episodes'] . ' episode' : 'Episode belum diketahui' }}</span>
                    <span>{{ $hero['status_label'] }}</span>
                </p>

                <p class="line-clamp-3 text-sm leading-relaxed text-ink/80 sm:text-[1rem]">
                    {{ \Illuminate\Support\Str::limit($hero['synopsis'] ?? 'Sinopsis belum tersedia.', 220) }}
                </p>

                <div>
                    <a href="{{ route('anime.show', $hero['id']) }}"
                       class="inline-flex items-center rounded-xl bg-linear-to-r from-primary to-secondary px-6 py-3 text-sm font-semibold shadow-lg shadow-primary/30 transition hover:brightness-110">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- FEATURED ANIME --}}
    @if ($featured->isNotEmpty())
        <section class="mt-10">
            <h2 class="mb-4 text-xl font-bold">Featured Anime</h2>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($featured as $anime)
                    <a href="{{ route('anime.show', $anime['id']) }}"
                       class="group relative block overflow-hidden rounded-2xl border border-line bg-card transition hover:border-primary/60">
                        <img src="{{ $anime['cover_small'] }}" alt="Cover {{ $anime['title'] }}" loading="lazy"
                             class="aspect-video w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-linear-to-t from-base via-base/30 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-4">
                            <h3 class="line-clamp-1 font-semibold">{{ $anime['title'] }}</h3>
                            <p class="text-xs text-muted">
                                @if ($anime['rating']) <span class="text-yellow-400">★ {{ number_format($anime['rating'], 1) }}</span> · @endif
                                {{ $anime['status_label'] }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

     <x-editor-picks />

    {{-- TIGA DAFTAR ANIME --}}
    @php
        $sections = [
            ['title' => 'Popular Anime',        'items' => $popularRow],
            ['title' => 'Latest Anime',         'items' => $latest],
            ['title' => 'Anime Recommendation', 'items' => $recommended],
        ];
    @endphp

    @foreach ($sections as $section)
        <section class="mt-10">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-bold">{{ $section['title'] }}</h2>
                <a href="{{ route('anime.index') }}" class="text-sm text-accent hover:underline">Lihat semua →</a>
            </div>

            @if (count($section['items']))
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6">
                    @foreach ($section['items'] as $anime)
                        <x-anime-card :anime="$anime" />
                    @endforeach
                </div>
            @else
                {{-- EMPTY STATE --}}
                <div class="rounded-xl border border-dashed border-line px-4 py-10 text-center text-sm text-muted">
                    Data belum tersedia. Coba muat ulang halaman beberapa saat lagi.
                </div>
            @endif
        </section>
    @endforeach

@endsection