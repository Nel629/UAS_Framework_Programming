<!DOCTYPE html>
<html lang="id" data-theme="aniworld">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — AniWorld</title>
    <meta name="description" content="AniWorld: dashboard eksplorasi dan pencarian informasi anime menggunakan Kitsu Open API.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base font-sans text-ink antialiased" x-data="{ sidebarOpen: false }">

    <x-sidebar />

    <div class="lg:pl-64">
        <x-navbar />

        <main class="px-4 py-6 sm:px-6 lg:px-8">
            {{-- Pesan flash ditaruh di ATAS konten agar langsung terlihat --}}
            @foreach (['success' => 'green', 'error' => 'red', 'info' => 'sky'] as $type => $color)
                @if (session($type))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="mb-6 flex items-start justify-between gap-4 rounded-xl border border-{{ $color }}-500/30 bg-{{ $color }}-500/10 px-4 py-3 text-sm text-{{ $color }}-300">
                        <span>{{ session($type) }}</span>
                        <button type="button" @click="show = false" aria-label="Tutup"
                                class="text-lg leading-none opacity-70 hover:opacity-100">×</button>
                    </div>
                @endif
            @endforeach

            @yield('content')
        </main>

        <footer class="border-t border-line px-4 py-6 text-center text-xs text-muted sm:px-6 lg:px-8">
            © {{ date('Y') }} AniWorld. Data anime dari
            <a href="https://kitsu.io" target="_blank" rel="noopener" class="text-accent hover:underline">Kitsu</a>.
            Situs ini hanya menyajikan informasi anime.
        </footer>
    </div>

</body>
</html>