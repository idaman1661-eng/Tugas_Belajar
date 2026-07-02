<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'BeritaKu' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-gray-100">

    @unless (Request::is('login'))
        <div class="sticky top-0 z-50">
            <x-navbar />
        </div>
    @endunless

    <main>
        <div class="{{ Request::is('login') ? '' : 'mx-auto max-w-5xl px-4 py-8 sm:px-6' }}">
            {{ $slot }}
        </div>
    </main>

    @unless (Request::is('login'))
        <footer class="bg-red-700 text-red-100 text-center text-sm py-4 mt-10">
            © {{ date('Y') }} BeritaKu — Dibuat untuk belajar Laravel 13
        </footer>
    @endunless

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
