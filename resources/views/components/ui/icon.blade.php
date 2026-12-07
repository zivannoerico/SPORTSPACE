@props(['name', 'size' => 'size-5'])

<svg {{ $attributes->class([$size, 'shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('arrow-right')
            <path d="M5 12h14M13 6l6 6-6 6" />
            @break
        @case('arrow-left')
            <path d="M19 12H5M11 6l-6 6 6 6" />
            @break
        @case('arrow-up-right')
            <path d="M7 17 17 7M8 7h9v9" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('chevron-left')
            <path d="m15 18-6-6 6-6" />
            @break
        @case('chevron-right')
            <path d="m9 18 6-6-6-6" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('close')
            <path d="M6 6l12 12M18 6 6 18" />
            @break
        @case('pin')
            <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z" />
            <circle cx="12" cy="9.5" r="2.5" />
            @break
        @case('calendar')
            <rect x="4" y="5" width="16" height="15" rx="2" />
            <path d="M4 10h16M8 3v4M16 3v4" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="8.5" />
            <path d="M12 7.5V12l3 2" />
            @break
        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7.5" />
            @break
        @case('check-circle')
            <circle cx="12" cy="12" r="8.5" />
            <path d="m8.5 12.5 2.3 2.3 4.7-5" />
            @break
        @case('x-circle')
            <circle cx="12" cy="12" r="8.5" />
            <path d="m9.5 9.5 5 5M14.5 9.5l-5 5" />
            @break
        @case('alert')
            <circle cx="12" cy="12" r="8.5" />
            <path d="M12 8v4.5M12 16h.01" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="6.5" />
            <path d="m20 20-4.2-4.2" />
            @break
        @case('sliders')
            <path d="M4 7h16M4 12h16M4 17h16" />
            <circle cx="9" cy="7" r="2" fill="currentColor" />
            <circle cx="15" cy="12" r="2" fill="currentColor" />
            <circle cx="10" cy="17" r="2" fill="currentColor" />
            @break
        @case('eye')
            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
            <circle cx="12" cy="12" r="2.5" />
            @break
        @case('eye-off')
            <path d="M3 3l18 18M10.6 10.6a2.5 2.5 0 0 0 2.8 2.8M9.9 5.3A9.5 9.5 0 0 1 12 5c6 0 9.5 7 9.5 7a16.8 16.8 0 0 1-3.3 4.1M6.3 6.3A16.5 16.5 0 0 0 2.5 12s3.5 7 9.5 7c1.6 0 3-.4 4.2-1" />
            @break
        @case('upload')
            <path d="M12 16V5M7.5 9.5 12 5l4.5 4.5M4 17.5v1A1.5 1.5 0 0 0 5.5 20h13a1.5 1.5 0 0 0 1.5-1.5v-1" />
            @break
        @case('home')
            <path d="M4 10.5 12 4l8 6.5V19a1 1 0 0 1-1 1h-5v-5.5h-4V20H5a1 1 0 0 1-1-1v-8.5Z" />
            @break
        @case('building')
            <path d="M4 20h16M6 20V5.5A1.5 1.5 0 0 1 7.5 4h9A1.5 1.5 0 0 1 18 5.5V20M9.5 8.5h1M13.5 8.5h1M9.5 12.5h1M13.5 12.5h1M10.5 20v-3.5h3V20" />
            @break
        @case('grid')
            <rect x="4" y="4" width="6.5" height="6.5" rx="1.2" />
            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.2" />
            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.2" />
            <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.2" />
            @break
        @case('clipboard')
            <rect x="5" y="4.5" width="14" height="16" rx="1.8" />
            <path d="M9 4.5V3.5h6v1M8.5 10.5h7M8.5 14.5h5" />
            @break
        @case('wallet')
            <rect x="3.5" y="6" width="17" height="12.5" rx="2" />
            <path d="M15 12.25h5.5M6.5 6l9-2.5v2.5" />
            @break
        @case('chart')
            <path d="M4 19.5h16M7 16v-4.5M12 16V7.5M17 16v-6.5" />
            @break
        @case('users')
            <circle cx="9.5" cy="8.5" r="3" />
            <path d="M4 19c0-2.8 2.5-4.5 5.5-4.5S15 16.2 15 19" />
            <circle cx="16.5" cy="9.5" r="2.2" />
            <path d="M16.5 14.5c2 0 3.5 1.2 3.5 3.5" />
            @break
        @case('user')
            <circle cx="12" cy="8.5" r="3.5" />
            <path d="M5.5 19.5c0-3 2.9-5 6.5-5s6.5 2 6.5 5" />
            @break
        @case('shield')
            <path d="M12 3.5 5 6.5v5.2c0 4.2 3 7.5 7 8.8 4-1.3 7-4.6 7-8.8V6.5l-7-3Z" />
            <path d="m9.5 12 1.8 1.8 3.5-3.8" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('edit')
            <path d="M14.5 5.5 18.5 9.5M5 19l1.2-4.2L15.8 5.2a1.5 1.5 0 0 1 2.1 0l.9.9a1.5 1.5 0 0 1 0 2.1L9.2 17.8 5 19Z" />
            @break
        @case('trash')
            <path d="M5 7h14M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M7 7l.8 11.5A1.5 1.5 0 0 0 9.3 20h5.4a1.5 1.5 0 0 0 1.5-1.5L17 7" />
            @break
        @case('logout')
            <path d="M10 17l5-5-5-5M15 12H4M14 4.5h4.5A1.5 1.5 0 0 1 20 6v12a1.5 1.5 0 0 1-1.5 1.5H14" />
            @break
        @case('star')
            <path d="m12 4 2.4 4.8 5.3.8-3.8 3.7.9 5.3L12 16l-4.8 2.6.9-5.3-3.8-3.7 5.3-.8L12 4Z" />
            @break
        @case('futsal')
            <circle cx="12" cy="12" r="8.5" />
            <path d="m12 8 3.5 2.5-1.3 4.1H9.8L8.5 10.5 12 8ZM12 8V3.6M15.5 10.5l4.4-1.2M14.2 14.6l2.7 3.6M9.8 14.6l-2.7 3.6M8.5 10.5 4.1 9.3" />
            @break
        @case('mini-soccer')
            <rect x="3.5" y="6" width="17" height="12" rx="1.5" />
            <path d="M12 6v12M3.5 9.5h3v5h-3M20.5 9.5h-3v5h3" />
            <circle cx="12" cy="12" r="2.2" />
            @break
        @case('badminton')
            <circle cx="12" cy="18" r="2.5" />
            <path d="M10 15.8 6 5M14 15.8 18 5M12 15.5V4M6 5c3.5-1.6 8.5-1.6 12 0" />
            @break
        @case('basketball')
            <circle cx="12" cy="12" r="8.5" />
            <path d="M3.5 12h17M12 3.5v17M5.6 6.2c3 2.4 3 9.2 0 11.6M18.4 6.2c-3 2.4-3 9.2 0 11.6" />
            @break
        @case('gym')
            <path d="M6.5 9v6M17.5 9v6M4 10.5v3M20 10.5v3M6.5 12h11" />
            @break
    @endswitch
</svg>
