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
    <div class="grid min-h-screen lg:grid-cols-[0.92fr_1.08fr]">
        {{-- Left Full-Bleed Photographic Split Panel (Desktop / Large Screens) --}}
        <aside class="relative isolate hidden flex-col justify-between overflow-hidden bg-deep p-10 text-paper lg:flex xl:p-14">
            <img
                src="{{ asset(trim($__env->yieldContent('aside_image', 'images/venues/futsal.jpg'))) }}"
                alt="@yield('aside_alt', 'Fasilitas olahraga SportSpace')"
                class="pointer-events-none absolute inset-0 -z-20 size-full object-cover object-center"
            >
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-t from-deep/95 via-deep/75 to-deep/55"></div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-r from-deep/70 via-transparent to-deep/40"></div>

            <div class="flex items-center justify-between gap-4">
                <x-brand.logo tone="light" />
                @hasSection('aside_badge')
                    <span class="rounded-full border border-paper/20 bg-deep/45 px-3 py-1 text-[11px] font-semibold tracking-wider text-sport uppercase backdrop-blur-[2px]">
                        @yield('aside_badge')
                    </span>
                @endif
            </div>

            <div class="my-auto max-w-md py-12">
                <p class="t-eyebrow !text-sport">@yield('aside_eyebrow', 'SportSpace')</p>
                <h2 class="t-title mt-3 !text-paper">@yield('aside_title', 'Satu akun untuk semua jadwal olahragamu.')</h2>
                <p class="mt-4 text-sm leading-relaxed text-paper/80 sm:text-base">
                    @yield('aside_text', 'Temukan lapangan futsal, mini soccer, badminton, basket, hingga akses gym di wilayah Kabupaten Banyuwangi.')
                </p>

                @hasSection('aside_highlights')
                    <ul class="mt-8 space-y-2.5 border-t border-paper/15 pt-6 text-sm text-paper/85">
                        @yield('aside_highlights')
                    </ul>
                @endif
            </div>

            <div class="flex items-center justify-between gap-4 border-t border-paper/15 pt-5 text-xs text-paper/60">
                <span>&copy; {{ now()->year }} SportSpace</span>
                <span>Platform Pemesanan Fasilitas Olahraga</span>
            </div>
        </aside>

        {{-- Right Form Panel (Full-width & compact on mobile) --}}
        <main data-page-enter class="flex flex-col justify-between px-5 py-6 sm:px-10 sm:py-8 lg:px-14 xl:px-20">
            <div class="flex items-center justify-between gap-4">
                <div class="lg:hidden"><x-brand.logo /></div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded-control px-2.5 py-1.5 text-sm font-medium text-muted transition-colors duration-150 hover:bg-mist hover:text-deep lg:ml-auto">
                    <x-ui.icon name="arrow-left" size="size-4" /> Kembali ke beranda
                </a>
            </div>

            <div class="mx-auto my-8 w-full max-w-[27.5rem] sm:my-10">
                @yield('content')
            </div>

            <div class="border-t border-line pt-4 text-center text-xs text-muted lg:text-left">
                Antarmuka frontend pratinjau — proses autentikasi backend belum aktif.
            </div>
        </main>
    </div>
</body>
</html>
