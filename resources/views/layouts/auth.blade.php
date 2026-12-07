<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14251F">
    <title>@yield('title', 'Masuk') | SportSpace</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink">
    <div class="grid min-h-screen lg:grid-cols-[0.95fr_1.05fr]">
        {{-- Left Brand Column --}}
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-deep p-10 text-paper lg:flex xl:p-14">
            <x-brand.logo tone="light" />

            <div class="my-10 max-w-md">
                <p class="t-eyebrow !text-sport">@yield('aside_eyebrow', 'SportSpace')</p>
                <h2 class="t-title mt-3 !text-paper">@yield('aside_title', 'Satu akun untuk semua jadwal olahragamu.')</h2>
                <p class="mt-4 text-sm leading-relaxed text-paper/75">
                    @yield('aside_text', 'Temukan lapangan futsal, mini soccer, badminton, basket, hingga akses gym harian dan membership di berbagai kota.')
                </p>

                <div class="mt-8 overflow-hidden rounded-panel ring-1 ring-paper/15">
                    <x-ui.photo src="@yield('aside_image', 'images/venues/hero.jpg')" alt="Fasilitas olahraga SportSpace" ratio="aspect-[16/10]" class="!rounded-none" />
                </div>
            </div>

            <p class="text-xs text-paper/55">&copy; {{ now()->year }} SportSpace. Antarmuka pratinjau — autentikasi backend belum aktif.</p>
        </aside>

        {{-- Right Form Column --}}
        <main class="flex flex-col justify-between px-5 py-8 sm:px-10 lg:px-14 xl:px-20">
            <div class="flex items-center justify-between">
                <div class="lg:hidden"><x-brand.logo /></div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted transition-colors hover:text-deep lg:ml-auto">
                    <x-ui.icon name="arrow-left" size="size-4" /> Kembali ke beranda
                </a>
            </div>

            <div class="mx-auto my-10 w-full max-w-md">
                @yield('content')
            </div>

            <div class="text-center text-xs text-muted lg:text-left">
                Form ini hanya antarmuka frontend (tanpa proses login/registrasi backend).
            </div>
        </main>
    </div>
</body>
</html>
