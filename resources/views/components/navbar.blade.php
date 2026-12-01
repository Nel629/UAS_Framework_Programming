<header class="sticky top-0 z-30 flex items-center gap-3 border-b border-line bg-base/80 px-4 py-3 backdrop-blur sm:px-6 lg:px-8">

    {{-- Tombol menu (hanya tampil di layar kecil) --}}
    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu"
            class="rounded-lg p-2 text-muted hover:bg-white/5 hover:text-ink lg:hidden">
        <x-heroicon-o-bars-3 class="h-6 w-6" />
    </button>

    {{-- Form pencarian (GET, mengirim ?q=kata) --}}
    <form action="{{ route('anime.search') }}" method="GET" class="relative flex-1 sm:max-w-md">
        <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" />
        <input type="search" name="q" value="{{ request('q') }}" maxlength="100"
               placeholder="Cari anime..."
               class="w-full rounded-xl border border-line bg-card py-2.5 pl-10 pr-4 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
    </form>
</header>