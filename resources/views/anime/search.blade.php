@extends('layouts.app')

@section('title', $keyword !== '' ? 'Hasil pencarian: ' . $keyword : 'Search Anime')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-bold sm:text-3xl">Search Anime</h1>

        @if ($keyword !== '')
            <p class="mt-1 text-sm text-muted">
                @if ($paginator && $paginator->count())
                    Ditemukan {{ number_format($total, 0, ',', '.') }} hasil untuk
                    "<span class="text-ink">{{ $keyword }}</span>".
                @else
                    Hasil untuk "<span class="text-ink">{{ $keyword }}</span>".
                @endif
            </p>
        @else
            <p class="mt-1 text-sm text-muted">Cari anime berdasarkan judul.</p>
        @endif
    </div>

    {{-- Form pencarian besar di halaman ini --}}
    <form action="{{ route('anime.search') }}" method="GET" class="mb-8 flex gap-2">
        <input type="search" name="q" value="{{ $keyword }}" maxlength="100"
               placeholder="Contoh: naruto, one piece, frieren..."
               class="min-w-0 flex-1 rounded-xl border border-line bg-card px-4 py-3 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
        <button type="submit"
                class="rounded-xl bg-linear-to-r from-primary to-secondary px-6 py-3 text-sm font-semibold transition hover:brightness-110">
            Cari
        </button>
    </form>

    {{-- ERROR STATE --}}
    @if ($error)
        <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            {{ $error }}
        </div>
    @endif

    @if ($keyword === '')
        {{-- KEADAAN AWAL --}}
        <div class="rounded-xl border border-dashed border-line px-4 py-16 text-center text-muted">
            Ketik judul anime di kolom di atas, lalu tekan <span class="text-ink">Cari</span>.
        </div>

    @elseif ($paginator && $paginator->count())
        {{-- HASIL --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
            @foreach ($paginator as $anime)
                <x-anime-card :anime="$anime" />
            @endforeach
        </div>

        <div class="mt-10">
            {{ $paginator->links('pagination.aniworld') }}
        </div>

    @elseif (! $error)
        {{-- EMPTY STATE: tidak ditemukan --}}
        <div class="rounded-xl border border-dashed border-line px-4 py-16 text-center">
            <p class="text-lg font-semibold">Anime tidak ditemukan</p>
            <p class="mt-1 text-sm text-muted">
                Tidak ada hasil untuk "{{ $keyword }}". Periksa ejaan, atau coba kata kunci lain.
            </p>
            <a href="{{ route('anime.index') }}" class="mt-4 inline-block text-sm text-accent hover:underline">
                Atau jelajahi semua anime →
            </a>
        </div>
    @endif

@endsection