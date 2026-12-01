@php
    $menu = [
        ['label' => 'Dashboard',    'url' => route('dashboard'),       'active' => ['dashboard'],                 'icon' => 'heroicon-o-home'],
        ['label' => 'Explore',      'url' => route('anime.index'),     'active' => ['anime.index', 'anime.show'], 'icon' => 'heroicon-o-squares-2x2'],
        ['label' => 'Search',       'url' => route('anime.search'),    'active' => ['anime.search'],              'icon' => 'heroicon-o-magnifying-glass'],
        ['label' => 'My Favorites', 'url' => route('favorites.index'), 'active' => ['favorites.*'],               'icon' => 'heroicon-o-heart'],
    ];
@endphp

{{-- Latar gelap saat sidebar terbuka di layar kecil --}}
<div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-line bg-surface transition-transform duration-200 lg:translate-x-0">

    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-6">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-primary to-secondary text-lg font-extrabold">A</span>
        <span class="text-xl font-extrabold tracking-tight">Ani<span class="text-accent">World</span></span>
    </a>

    <nav class="flex-1 space-y-1 px-3">
        <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-muted">Menu</p>

        @foreach ($menu as $item)
            @php $active = request()->routeIs(...$item['active']); @endphp
            <a href="{{ $item['url'] }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                      {{ $active ? 'bg-primary/15 text-ink ring-1 ring-primary/40' : 'text-muted hover:bg-white/5 hover:text-ink' }}">
                <x-dynamic-component :component="$item['icon']" class="h-5 w-5 {{ $active ? 'text-primary' : '' }}" />
                {{ $item['label'] }}
            </a>
        @endforeach

        @role('admin')
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-accent transition hover:bg-white/5">
                <x-heroicon-o-shield-check class="h-5 w-5" />
                Dashboard Admin
            </a>
        @endrole
    </nav>

    <div class="border-t border-line px-4 py-4">
        @auth
            <p class="truncate px-2 text-sm font-medium">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="px-2 text-xs text-muted transition hover:text-ink">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block rounded-xl px-2 py-1 text-sm text-accent hover:underline">Masuk / Daftar</a>
        @endauth
        <p class="mt-3 px-2 text-xs text-muted">Powered by Kitsu API</p>
    </div>
</aside>