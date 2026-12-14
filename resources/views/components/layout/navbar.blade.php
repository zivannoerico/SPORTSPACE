@php
    $links = [
        ['label' => 'Beranda', 'href' => url('/'), 'active' => request()->is('/')],
        ['label' => 'Jelajahi Lapangan', 'href' => url('/venues'), 'active' => request()->is('venues*')],
        ['label' => 'Cara Kerja', 'href' => url('/cara-kerja'), 'active' => request()->is('cara-kerja')],
        ['label' => 'Untuk Mitra', 'href' => url('/mitra'), 'active' => request()->is('mitra')],
    ];

    $dashboardUrl = auth()->check()
        ? match (auth()->user()->role) {
            'super_admin' => route('admin.overview'),
            'partner' => route('partner.overview'),
            default => route('customer.overview'),
        }
        : route('login');
@endphp

<header data-navbar class="sticky top-0 z-40 border-b border-transparent bg-paper/95 backdrop-blur transition-[border-color,box-shadow] duration-200 data-[scrolled]:border-line data-[scrolled]:shadow-[0_6px_24px_-18px_rgba(20,37,31,0.35)]">
    <div class="page-container flex h-16 items-center justify-between gap-6">
        <x-brand.logo />

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}"
                   @if ($link['active']) aria-current="page" @endif
                   class="relative rounded-control px-3 py-2 text-sm font-medium transition-colors after:absolute after:inset-x-3 after:-bottom-0.5 after:h-0.5 after:origin-left after:rounded-full after:bg-forest after:transition-transform {{ $link['active'] ? 'text-deep after:scale-x-100' : 'text-muted after:scale-x-0 hover:text-deep hover:after:scale-x-100' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-2 lg:flex">
            @auth
                <x-ui.button href="{{ $dashboardUrl }}" variant="primary" size="sm">Dashboard</x-ui.button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <x-ui.button type="submit" variant="ghost" size="sm">Keluar</x-ui.button>
                </form>
            @else
                <x-ui.button href="{{ url('/login') }}" variant="ghost" size="sm">Login</x-ui.button>
                <x-ui.button href="{{ url('/register') }}" variant="primary" size="sm">Daftar</x-ui.button>
            @endauth
        </div>

        <button type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu"
                class="grid size-10 place-items-center rounded-control text-deep hover:bg-deep/5 lg:hidden">
            <span data-icon-open><x-ui.icon name="menu" size="size-6" /></span>
            <span data-icon-close class="hidden"><x-ui.icon name="close" size="size-6" /></span>
        </button>
    </div>

    <div id="mobile-nav" data-nav-panel hidden class="border-t border-line bg-paper lg:hidden">
        <nav class="page-container flex flex-col gap-1 py-4" aria-label="Navigasi seluler">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" data-nav-link class="rounded-control px-3 py-3 text-base font-medium {{ $link['active'] ? 'bg-mist text-deep' : 'text-ink hover:bg-mist' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <div class="mt-3 grid grid-cols-2 gap-3">
                @auth
                    <x-ui.button href="{{ $dashboardUrl }}" variant="primary">Dashboard</x-ui.button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-ui.button type="submit" variant="outline" class="w-full">Keluar</x-ui.button>
                    </form>
                @else
                    <x-ui.button href="{{ url('/login') }}" variant="outline">Login</x-ui.button>
                    <x-ui.button href="{{ url('/register') }}" variant="primary">Daftar</x-ui.button>
                @endauth
            </div>
        </nav>
    </div>
</header>
