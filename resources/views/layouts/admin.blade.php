<!DOCTYPE html>
<html lang="id" data-theme="aniworld">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Admin AniWorld</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{--
    State Alpine untuk seluruh halaman admin:
    - sidebarOpen : sidebar versi HP terbuka/tertutup
    - confirm     : modal konfirmasi hapus (dipakai semua tombol hapus)
--}}
<body class="min-h-screen bg-base font-sans text-ink antialiased"
      x-data="{ sidebarOpen: false, confirm: { open: false, action: '', name: '' } }">

    <x-admin.sidebar />

    <div class="lg:pl-64">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 flex items-center gap-3 border-b border-line bg-base/80 px-4 py-3 backdrop-blur sm:px-6 lg:px-8">
            <button type="button" @click="sidebarOpen = true" aria-label="Buka menu"
                    class="rounded-lg p-2 text-muted hover:bg-white/5 hover:text-ink lg:hidden">
                <x-heroicon-o-bars-3 class="h-6 w-6" />
            </button>

            <h1 class="flex-1 truncate text-lg font-bold">@yield('heading', 'Dashboard')</h1>

            {{-- Dropdown akun (Alpine) --}}
            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open"
                        class="flex items-center gap-2 rounded-xl border border-line bg-card px-3 py-1.5 text-sm transition hover:border-primary/60">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-linear-to-br from-primary to-secondary text-xs font-bold">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden max-w-32 truncate sm:block">{{ auth()->user()->name }}</span>
                    <x-heroicon-o-chevron-down class="h-4 w-4 text-muted" />
                </button>

                <div x-show="open" x-cloak x-transition
                     class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-line bg-surface py-1 shadow-xl">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-muted transition hover:bg-white/5 hover:text-ink">
                        <x-heroicon-o-arrow-top-right-on-square class="h-4 w-4" /> Lihat situs
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-muted transition hover:bg-white/5 hover:text-ink">
                            <x-heroicon-o-arrow-right-on-rectangle class="h-4 w-4" /> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 lg:px-8">

            {{-- Pesan sukses / gagal --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 flex items-start justify-between gap-4 rounded-xl border border-green-500/30 bg-green-500/10 px-4 py-3 text-sm text-green-300">
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="show = false" aria-label="Tutup" class="text-lg leading-none opacity-70 hover:opacity-100">×</button>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 flex items-start justify-between gap-4 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="show = false" aria-label="Tutup" class="text-lg leading-none opacity-70 hover:opacity-100">×</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- MODAL KONFIRMASI HAPUS (dibuka dari tombol hapus mana pun) --}}
    <div x-show="confirm.open" x-cloak x-transition.opacity
         @keydown.escape.window="confirm.open = false"
         class="fixed inset-0 z-[60] flex items-center justify-center bg-black/70 px-4">
        <div @click.outside="confirm.open = false" class="w-full max-w-sm rounded-2xl border border-line bg-surface p-6 shadow-2xl">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
                <x-heroicon-o-exclamation-triangle class="h-6 w-6" />
            </div>
            <h2 class="mt-4 text-lg font-bold">Hapus data ini?</h2>
            <p class="mt-1 text-sm text-muted">
                <span class="font-semibold text-ink" x-text="confirm.name"></span> akan dihapus permanen dan tidak dapat dikembalikan.
            </p>
            <form method="POST" :action="confirm.action" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" @click="confirm.open = false"
                        class="rounded-xl border border-line px-4 py-2 text-sm text-muted transition hover:text-ink">Batal</button>
                <button type="submit" class="rounded-xl bg-red-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-600">Ya, hapus</button>
            </form>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
