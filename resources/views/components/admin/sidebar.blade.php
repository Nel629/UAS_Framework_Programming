@php
    $menu = [
        ['label' => 'Dashboard',         'url' => route('admin.dashboard'),          'active' => 'admin.dashboard',      'icon' => 'heroicon-o-squares-2x2'],
        ['label' => 'Anime Rekomendasi', 'url' => route('admin.recommended.index'),  'active' => 'admin.recommended.*', 'icon' => 'heroicon-o-star'],
        ['label' => 'Kategori',          'url' => route('admin.categories.index'),   'active' => 'admin.categories.*',  'icon' => 'heroicon-o-tag'],
        ['label' => 'Pengguna',          'url' => route('admin.users.index'),        'active' => 'admin.users.*',       'icon' => 'heroicon-o-users'],
    ];
@endphp

{{-- Latar gelap saat sidebar terbuka di layar kecil --}}
<div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-line bg-surface transition-transform duration-200 lg:translate-x-0">

    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-6">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-primary to-secondary text-lg font-extrabold">A</span>
        <span>
            <span class="block text-xl font-extrabold leading-tight tracking-tight">Ani<span class="text-accent">World</span></span>
            <span class="block text-[11px] font-medium uppercase tracking-wider text-muted">Admin Panel</span>
        </span>
    </a>

    <nav class="flex-1 space-y-1 px-3">
        <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-muted">Kelola</p>

        @foreach ($menu as $item)
            @php $active = request()->routeIs($item['active']); @endphp
            <a href="{{ $item['url'] }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                      {{ $active ? 'bg-primary/15 text-ink ring-1 ring-primary/40' : 'text-muted hover:bg-white/5 hover:text-ink' }}">
                <x-dynamic-component :component="$item['icon']" class="h-5 w-5 {{ $active ? 'text-primary' : '' }}" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="space-y-1 border-t border-line px-3 py-4">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-muted transition hover:bg-white/5 hover:text-ink">
            <x-heroicon-o-arrow-top-right-on-square class="h-5 w-5" /> Lihat situs
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-muted transition hover:bg-white/5 hover:text-ink">
                <x-heroicon-o-arrow-right-on-rectangle class="h-5 w-5" /> Keluar
            </button>
        </form>
    </div>
</aside>
