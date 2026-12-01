@extends('layouts.app')

@section('title', 'My Favorites')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-bold sm:text-3xl">My Favorites</h1>
        <p class="mt-1 text-sm text-muted">Anime yang Anda simpan, {{ auth()->user()->name }}.</p>
    </div>

    @if ($favorites->count())
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
            @foreach ($favorites as $fav)
                <div>
                    <a href="{{ route('anime.show', $fav->kitsu_anime_id) }}" class="group block">
                        <div class="relative aspect-[2/3] overflow-hidden rounded-xl border border-line bg-card transition duration-300 group-hover:-translate-y-1 group-hover:border-primary/60">
                            <div class="absolute inset-0 flex items-center justify-center px-3 text-center text-xs text-muted">
                                Poster tidak tersedia
                            </div>
                            @if ($fav->anime_poster)
                                <img src="{{ $fav->anime_poster }}" alt="Poster {{ $fav->anime_title }}"
                                     loading="lazy" onerror="this.remove()"
                                     class="absolute inset-0 h-full w-full object-cover">
                            @endif
                        </div>
                        <h3 class="mt-2 line-clamp-2 text-sm font-semibold leading-snug transition group-hover:text-primary">
                            {{ $fav->anime_title }}
                        </h3>
                    </a>

                    <form method="POST" action="{{ route('favorites.destroy', $fav->kitsu_anime_id) }}" class="mt-2">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-muted transition hover:text-red-400">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $favorites->links('pagination.aniworld') }}
        </div>
    @else
        {{-- EMPTY STATE --}}
        <div class="rounded-xl border border-dashed border-line px-4 py-16 text-center">
            <p class="text-lg font-semibold">Belum ada favorit</p>
            <p class="mt-1 text-sm text-muted">Buka detail anime lalu tekan "Tambah ke Favorit".</p>
            <a href="{{ route('anime.index') }}" class="mt-4 inline-block text-sm text-accent hover:underline">Jelajahi anime →</a>
        </div>
    @endif

@endsection