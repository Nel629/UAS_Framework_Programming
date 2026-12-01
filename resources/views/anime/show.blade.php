@extends('layouts.app')

@section('title', $anime['title'] ?? 'Detail Anime')

@section('content')

    {{-- Tombol kembali --}}
    <a href="{{ $back }}"
       class="mb-6 inline-flex items-center gap-2 rounded-xl border border-line bg-card px-4 py-2 text-sm text-muted transition hover:border-primary/60 hover:text-ink">
        ← Kembali
    </a>

    {{-- ERROR STATE --}}
    @if (! $anime)
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-6 text-center text-sm text-red-300">
            {{ $error }}
        </div>
    @else

        {{-- COVER --}}
        <section class="relative overflow-hidden rounded-3xl border border-line bg-card">
            @if ($anime['cover'])
                <img src="{{ $anime['cover'] }}" alt="" fetchpriority="high"
                     class="absolute inset-0 h-full w-full object-cover opacity-50">
            @endif
            <div class="absolute inset-0 bg-linear-to-t from-base via-base/80 to-base/30"></div>

            <div class="relative flex flex-col gap-6 p-6 pt-40 sm:flex-row sm:p-10 sm:pt-56">

                {{-- Poster --}}
                <div class="w-40 shrink-0 sm:w-56">
                    <div class="aspect-[2/3] overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl shadow-black/50">
                        @if ($anime['poster_large'])
                            <img src="{{ $anime['poster_large'] }}" alt="Poster {{ $anime['title'] }}"
                                 class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center px-3 text-center text-xs text-muted">
                                Poster tidak tersedia
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Judul + ringkasan --}}
                <div class="flex flex-col justify-end gap-3">
                    <h1 class="text-3xl font-extrabold leading-tight sm:text-4xl">{{ $anime['title'] }}</h1>

                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        @if ($anime['rating'])
                            <span class="rounded-lg bg-black/60 px-3 py-1 font-semibold text-yellow-400">
                                ★ {{ number_format($anime['rating'], 1) }}
                            </span>
                        @endif
                        <span class="rounded-lg bg-primary/20 px-3 py-1 text-primary ring-1 ring-primary/40">
                            {{ $anime['status_label'] }}
                        </span>
                        @if ($anime['age_rating'])
                            <span class="rounded-lg border border-line px-3 py-1 text-muted">{{ $anime['age_rating'] }}</span>
                        @endif
                    </div>
                    
                                        <div>
                        @auth
                            @if ($isFavorite)
                                <form method="POST" action="{{ route('favorites.destroy', $anime['id']) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-xl border border-primary/60 bg-primary/20 px-5 py-2.5 text-sm font-semibold transition hover:bg-primary/30">
                                        ♥ Hapus dari Favorit
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('favorites.store', $anime['id']) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-primary to-secondary px-5 py-2.5 text-sm font-semibold shadow-lg shadow-primary/30 transition hover:brightness-110">
                                        ♡ Tambah ke Favorit
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-line px-5 py-2.5 text-sm text-muted transition hover:border-primary/60 hover:text-ink">
                                ♡ Masuk untuk menyimpan favorit
                            </a>
                        @endauth
                    </div>
                    
                </div>
            </div>
        </section>

        <div class="mt-8 grid gap-8 lg:grid-cols-3">

            {{-- Kolom kiri: sinopsis, judul alternatif, trailer --}}
            <div class="space-y-8 lg:col-span-2">

                <section>
                    <h2 class="mb-3 text-xl font-bold">Sinopsis</h2>
                    <p class="whitespace-pre-line leading-relaxed text-slate-300">{{ $anime['synopsis'] ?? 'Sinopsis belum tersedia.' }}</p>
                </section>

                @if (count($anime['alt_titles']))
                    <section>
                        <h2 class="mb-3 text-xl font-bold">Judul Alternatif</h2>
                        <ul class="space-y-1 text-sm text-slate-300">
                            @foreach ($anime['alt_titles'] as $lang => $name)
                                <li>
                                    <span class="inline-block w-16 text-xs uppercase text-muted">{{ str_replace('_', ' ', $lang) }}</span>
                                    {{ $name }}
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($anime['youtube_id'])
                    <section>
                        <h2 class="mb-3 text-xl font-bold">Trailer</h2>
                        <div class="aspect-video overflow-hidden rounded-2xl border border-line bg-black">
                            <iframe src="https://www.youtube-nocookie.com/embed/{{ $anime['youtube_id'] }}"
                                    title="Trailer {{ $anime['title'] }}"
                                    loading="lazy" allowfullscreen
                                    allow="accelerometer; encrypted-media; picture-in-picture"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    class="h-full w-full"></iframe>
                        </div>
                    </section>
                @endif
            </div>

            {{-- Kolom kanan: informasi --}}
            <aside>
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <h2 class="mb-4 text-xl font-bold">Informasi</h2>

                    @php
                        $fmt = fn ($d) => $d ? \Carbon\Carbon::parse($d)->translatedFormat('d F Y') : '-';
                        $info = [
                            'Tipe'            => $anime['subtype'] ?? '-',
                            'Episode'         => $anime['episodes'] ?? '?',
                            'Durasi episode'  => $anime['episode_length'] ? $anime['episode_length'] . ' menit' : '-',
                            'Status'          => $anime['status_label'],
                            'Mulai tayang'    => $fmt($anime['start_date']),
                            'Selesai tayang'  => $fmt($anime['end_date']),
                            'Klasifikasi usia'=> $anime['age_rating']
                                ? $anime['age_rating'] . ($anime['age_guide'] ? ' (' . $anime['age_guide'] . ')' : '')
                                : '-',
                        ];
                    @endphp

                    <dl class="divide-y divide-line text-sm">
                        @foreach ($info as $label => $value)
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-muted">{{ $label }}</dt>
                                <dd class="text-right font-medium">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </aside>
        </div>

    @endif

@endsection