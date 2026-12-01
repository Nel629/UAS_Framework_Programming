@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <p class="mb-6 text-sm text-muted">Selamat datang kembali, <span class="font-semibold text-ink">{{ auth()->user()->name }}</span>. Berikut ringkasan AniWorld.</p>

    {{-- KARTU STATISTIK --}}
    @php
        $stats = [
            ['label' => 'Pengguna Terdaftar', 'value' => $totalUsers,       'note' => $totalAdmins . ' admin',        'icon' => 'heroicon-o-users', 'url' => route('admin.users.index')],
            ['label' => 'Anime Rekomendasi',  'value' => $totalRecommended, 'note' => $activeRecommended . ' aktif',  'icon' => 'heroicon-o-star',  'url' => route('admin.recommended.index')],
            ['label' => 'Kategori Anime',     'value' => $totalCategories,  'note' => 'Kelompok rekomendasi',         'icon' => 'heroicon-o-tag',   'url' => route('admin.categories.index')],
            ['label' => 'Favorit Tersimpan',  'value' => $totalFavorites,   'note' => 'Dari seluruh pengguna',        'icon' => 'heroicon-o-heart', 'url' => null],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-2xl border border-line bg-surface p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-muted">{{ $stat['label'] }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary/15 text-primary">
                        <x-dynamic-component :component="$stat['icon']" class="h-5 w-5" />
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold tracking-tight">{{ number_format($stat['value']) }}</p>
                <div class="mt-1 flex items-center justify-between text-xs">
                    <span class="text-muted">{{ $stat['note'] }}</span>
                    @if ($stat['url'])
                        <a href="{{ $stat['url'] }}" class="text-accent hover:underline">Kelola →</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">

        {{-- PENGGUNA TERBARU --}}
        <section class="rounded-2xl border border-line bg-surface">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-bold">Pengguna Terbaru</h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-accent hover:underline">Lihat semua →</a>
            </div>
            <ul class="divide-y divide-line">
                @forelse ($latestUsers as $user)
                    <li class="flex items-center gap-3 px-5 py-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-primary to-secondary text-sm font-bold">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                            <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                        </div>
                        <div class="text-right">
                            @if ($user->hasRole('admin'))
                                <span class="rounded-full bg-accent/15 px-2 py-0.5 text-xs font-medium text-accent">admin</span>
                            @else
                                <span class="rounded-full bg-white/5 px-2 py-0.5 text-xs font-medium text-muted">user</span>
                            @endif
                            <p class="mt-1 text-xs text-muted">{{ $user->created_at?->diffForHumans() }}</p>
                        </div>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-muted">Belum ada pengguna.</li>
                @endforelse
            </ul>
        </section>

        {{-- REKOMENDASI TERBARU --}}
        <section class="rounded-2xl border border-line bg-surface">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-bold">Rekomendasi Terbaru</h2>
                <a href="{{ route('admin.recommended.create') }}" class="text-sm text-accent hover:underline">+ Tambah</a>
            </div>
            <ul class="divide-y divide-line">
                @forelse ($latestPicks as $pick)
                    <li class="flex items-center gap-3 px-5 py-3">
                        <div class="relative h-14 w-10 shrink-0 overflow-hidden rounded-lg border border-line bg-card">
                            @if ($pick->poster_url)
                                <img src="{{ $pick->poster_url }}" alt="" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $pick->title }}</p>
                            <p class="truncate text-xs text-muted">{{ $pick->category?->name ?? 'Tanpa kategori' }}</p>
                        </div>
                        <a href="{{ route('admin.recommended.edit', $pick) }}" class="text-xs text-accent hover:underline">Edit</a>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-muted">
                        Belum ada anime rekomendasi.
                        <a href="{{ route('admin.recommended.create') }}" class="text-accent hover:underline">Tambah yang pertama</a>
                    </li>
                @endforelse
            </ul>
        </section>
    </div>

    <p class="mt-8 text-xs text-muted">
        Catatan: data anime berasal dari Kitsu API dan tidak dapat diubah dari sini. Daftar rekomendasi adalah pilihan admin yang disimpan di database AniWorld.
    </p>
@endsection
