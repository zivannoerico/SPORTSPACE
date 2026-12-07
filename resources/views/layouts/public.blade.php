<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'SportSpace: pesan lapangan futsal, badminton, dan basket dari berbagai venue.')">
    <meta name="theme-color" content="#14251F">

    <title>@hasSection('title')@yield('title') | SportSpace @else SportSpace: Pemesanan Lapangan Olahraga @endif</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only rounded-control bg-sport px-4 py-2 font-semibold text-deep focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50">
        Lewati ke konten
    </a>

    <x-layout.navbar />

    <main id="konten" data-page-enter class="flex-1">
        @yield('content')
    </main>

    <x-layout.footer />

    @stack('scripts')
</body>
</html>
