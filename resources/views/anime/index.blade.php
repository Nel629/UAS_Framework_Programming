@extends('layouts.app')

@section('title', 'Explore Anime')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-bold sm:text-3xl">Explore Anime</h1>
        <p class="mt-1 text-sm text-muted">
            Jelajahi {{ number_format($total, 0, ',', '.') }} anime dari Kitsu.
        </p>
    </div>

    {{-- FILTER --}}
    @php
        $selectClass = 'w-full rounded-xl border border-line bg-card px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30';
        $hasFilter = collect($filters)->except('page')->filter()->isNotEmpty();
    @endphp

    <form method="GET" action="{{ route('anime.index') }}"
          class="mb-8 grid gap-3 rounded-2xl border border-line bg-surface p-4 sm:grid-cols-2 lg:grid-cols-5">

        <select name="sort" class="{{ $selectClass }}" aria-label="Urutkan">
            @foreach (['popularityRank' => 'Terpopuler', '-averageRating' => 'Rating tertinggi', '-startDate' => 'Terbaru', '-userCount' => 'Paling banyak dilacak'] as $value => $label)
                <option value="{{ $value }}" @selected(($filters['sort'] ?? 'popularityRank') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="category" class="{{ $selectClass }}" aria-label="Genre">
            <option value="">Semua genre</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat['slug'] }}" @selected(($filters['category'] ?? '') === $cat['slug'])>{{ $cat['title'] }}</option>
            @endforeach
        </select>

        <select name="status" class="{{ $selectClass }}" aria-label="Status">
            <option value="">Semua status</option>
            @foreach (['current' => 'Sedang tayang', 'finished' => 'Selesai', 'upcoming' => 'Akan tayang'] as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="subtype" class="{{ $selectClass }}" aria-label="Tipe">
            <option value="">Semua tipe</option>
            @foreach (['TV' => 'TV', 'movie' => 'Film', 'OVA' => 'OVA', 'ONA' => 'ONA', 'special' => 'Special', 'music' => 'Music'] as $value => $label)
                <option value="{{ $value }}" @selected(($filters['subtype'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <input type="number" name="year" value="{{ $filters['year'] ?? '' }}" placeholder="Tahun, mis. 2023"
               min="1960" max="{{ date('Y') + 1 }}" class="{{ $selectClass }}" aria-label="Tahun">

        <div class="flex gap-2 sm:col-span-2 lg:col-span-5">
            <button type="submit"
                    class="rounded-xl bg-linear-to-r from-primary to-secondary px-6 py-2.5 text-sm font-semibold transition hover:brightness-110">
                Terapkan
            </button>
            @if ($hasFilter)
                <a href="{{ route('anime.index') }}"
                   class="rounded-xl border border-line px-6 py-2.5 text-sm text-muted transition hover:text-ink">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- ERROR STATE --}}
    @if ($error)
        <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            {{ $error }}
        </div>
    @endif

    {{-- GRID / EMPTY STATE --}}
    @if ($paginator->count())
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
            @foreach ($paginator as $anime)
                <x-anime-card :anime="$anime" />
            @endforeach
        </div>

        <div class="mt-10">
            {{ $paginator->links('pagination.aniworld') }}
        </div>
    @elseif (! $error)
        <div class="rounded-xl border border-dashed border-line px-4 py-16 text-center text-muted">
            Tidak ada anime yang cocok dengan filter ini. Coba ubah atau
            <a href="{{ route('anime.index') }}" class="text-accent hover:underline">reset filter</a>.
        </div>
    @endif

@endsection