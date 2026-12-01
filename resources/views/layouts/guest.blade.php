<!DOCTYPE html>
<html lang="id" data-theme="aniworld">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AniWorld') — AniWorld</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base font-sans text-ink antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        @yield('content')
    </main>
</body>
</html>