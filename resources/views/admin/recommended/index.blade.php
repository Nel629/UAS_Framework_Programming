@extends('layouts.admin')

@section('title', 'Anime Rekomendasi')
@section('heading', 'Anime Rekomendasi')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.recommended.index') }}" class="relative w-full sm:max-w-xs">
            <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ $keyword }}" maxlength="100" placeholder="Cari judul..."
                   class="w-full rounded-xl border border-line bg-card py-2.5 pl-10 pr-4 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
        </form>

        <a href="{{ route('admin.recommended.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-primary to-secondary px-4 py-2.5 text-sm font-semibold transition hover:brightness-110">
            <x-heroicon-o-plus class="h-4 w-4" /> Tambah Anime
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-line bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="border-b border-line text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Anime</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($items as $item)
                        <tr class="transition hover:bg-white/[0.02]">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="relative h-16 w-11 shrink-0 overflow-hidden rounded-lg border border-line bg-card">
                                        @if ($item->poster_url)
                                            <img src="{{ $item->poster_url }}" alt="Poster {{ $item->title }}" loading="lazy" onerror="this.remove()"
                                                 class="absolute inset-0 h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="max-w-xs truncate font-semibold">{{ $item->title }}</p>
                                        <p class="text-xs text-muted">ID Kitsu: {{ $item->kitsu_anime_id }}</p>
                                        @if ($item->note)
                                            <p class="mt-0.5 line-clamp-1 max-w-xs text-xs text-muted">{{ $item->note }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-muted">{{ $item->category?->name ?? '—' }}</td>
                            <td class="px-5 py-3">
                                @if ($item->is_active)
                                    <span class="rounded-full bg-green-500/10 px-2.5 py-1 text-xs font-medium text-green-300">Aktif</span>
                                @else
                                    <span class="rounded-full bg-white/5 px-2.5 py-1 text-xs font-medium text-muted">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('anime.show', $item->kitsu_anime_id) }}" target="_blank" rel="noopener" aria-label="Lihat {{ $item->title }} di situs"
                                       class="rounded-lg border border-line p-2 text-muted transition hover:border-primary/60 hover:text-ink">
                                        <x-heroicon-o-eye class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('admin.recommended.edit', $item) }}" aria-label="Edit {{ $item->title }}"
                                       class="rounded-lg border border-line p-2 text-muted transition hover:border-primary/60 hover:text-ink">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" />
                                    </a>
                                    <button type="button" aria-label="Hapus {{ $item->title }}"
                                            @click="confirm = { open: true, action: @js(route('admin.recommended.destroy', $item)), name: @js($item->title) }"
                                            class="rounded-lg border border-line p-2 text-muted transition hover:border-red-500/60 hover:text-red-400">
                                        <x-heroicon-o-trash class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-muted">
                                @if ($keyword !== '')
                                    Tidak ada anime dengan judul "{{ $keyword }}".
                                @else
                                    Belum ada anime rekomendasi.
                                    <a href="{{ route('admin.recommended.create') }}" class="text-accent hover:underline">Tambah anime pertama</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $items->links('vendor.pagination.admin') }}</div>
@endsection
