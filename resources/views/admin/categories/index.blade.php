@extends('layouts.admin')

@section('title', 'Kategori')
@section('heading', 'Kategori Anime')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">Kelompokkan anime rekomendasi berdasarkan kategori.</p>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-linear-to-r from-primary to-secondary px-4 py-2.5 text-sm font-semibold transition hover:brightness-110">
            <x-heroicon-o-plus class="h-4 w-4" /> Tambah Kategori
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-line bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[34rem] text-left text-sm">
                <thead class="border-b border-line text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Deskripsi</th>
                        <th class="px-5 py-3 text-center font-semibold">Anime</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-white/[0.02]">
                            <td class="px-5 py-3">
                                <p class="font-semibold">{{ $category->name }}</p>
                                <p class="text-xs text-muted">{{ $category->slug }}</p>
                            </td>
                            <td class="max-w-xs px-5 py-3 text-muted">{{ $category->description ?: '—' }}</td>
                            <td class="px-5 py-3 text-center">{{ $category->recommended_animes_count }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" aria-label="Edit {{ $category->name }}"
                                       class="rounded-lg border border-line p-2 text-muted transition hover:border-primary/60 hover:text-ink">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" />
                                    </a>
                                    <button type="button" aria-label="Hapus {{ $category->name }}"
                                            @click="confirm = { open: true, action: @js(route('admin.categories.destroy', $category)), name: @js($category->name) }"
                                            class="rounded-lg border border-line p-2 text-muted transition hover:border-red-500/60 hover:text-red-400">
                                        <x-heroicon-o-trash class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-muted">
                                Belum ada kategori.
                                <a href="{{ route('admin.categories.create') }}" class="text-accent hover:underline">Tambah kategori pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $categories->links('vendor.pagination.admin') }}</div>
@endsection
