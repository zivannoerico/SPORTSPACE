@props([
    'roleLabel',
    'userName',
    'userMeta',
    'navItems' => [],
    'portalTitle' => 'Dashboard',
    'sidebarTone' => 'deep', // deep | forest
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14251F">
    <title>@yield('title', $portalTitle) | SportSpace</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-paper text-ink">
    <div class="flex min-h-screen">
        {{-- Mobile backdrop --}}
        <div data-sidebar-backdrop hidden class="fixed inset-0 z-40 bg-deep/55 backdrop-blur-[1px] lg:hidden"></div>

        {{-- Sidebar --}}
        <aside data-sidebar class="fixed inset-y-0 left-0 z-50 hidden w-64 flex-col {{ $sidebarTone === 'forest' ? 'bg-forest' : 'bg-deep' }} text-paper lg:static lg:flex">
            <div class="flex h-16 items-center justify-between border-b border-paper/10 px-5">
                <x-brand.logo tone="light" />
                <button type="button" data-sidebar-close aria-label="Tutup sidebar" class="grid size-8 place-items-center rounded-control text-paper/70 hover:bg-paper/10 hover:text-paper lg:hidden">
                    <x-ui.icon name="close" size="size-5" />
                </button>
            </div>

            <div class="border-b border-paper/10 px-5 py-3.5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-sport/15 px-2.5 py-1 text-[11px] font-semibold tracking-wider text-sport uppercase">
                    {{ $roleLabel }}
                </span>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Menu {{ $roleLabel }}">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}"
                       @if ($item['active']) aria-current="page" @endif
                       class="flex items-center gap-3 rounded-control px-3 py-2.5 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-sport text-deep font-semibold' : 'text-paper/80 hover:bg-paper/10 hover:text-paper' }}">
                        <x-ui.icon :name="$item['icon']" size="size-4" />
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if (!empty($item['badge']))
                            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $item['active'] ? 'bg-deep/15 text-deep' : 'bg-paper/15 text-sport' }}">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-paper/10 p-4 text-xs">
                <div class="mb-3 rounded-control bg-paper/8 px-3 py-2.5">
                    <p class="font-semibold text-paper">{{ $userName }}</p>
                    <p class="mt-0.5 text-paper/65">{{ $userMeta }}</p>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-paper/75 hover:text-sport">
                        <x-ui.icon name="arrow-left" size="size-3.5" /> Website publik
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1 text-paper/65 hover:text-paper">
                            <x-ui.icon name="logout" size="size-3.5" /> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Workspace --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-line bg-paper/95 px-4 backdrop-blur sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-sidebar-toggle aria-label="Buka navigasi" class="grid size-10 shrink-0 place-items-center rounded-control border border-line bg-white text-deep hover:border-forest lg:hidden">
                        <x-ui.icon name="menu" size="size-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="font-display truncate text-base font-semibold text-deep leading-tight sm:text-lg">@yield('page_title', $portalTitle)</p>
                        @hasSection('page_subtitle')
                            <p class="hidden truncate text-xs text-muted sm:block">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    @yield('header_actions')
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-8 sm:py-8">
                <div class="mx-auto max-w-6xl">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
