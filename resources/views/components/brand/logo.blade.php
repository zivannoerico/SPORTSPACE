@props(['tone' => 'dark']) {{-- dark: for light backgrounds | light: for dark backgrounds --}}

<a href="{{ url('/') }}" {{ $attributes->class(['inline-flex items-center gap-2.5', 'text-deep' => $tone === 'dark', 'text-paper' => $tone === 'light']) }} aria-label="SportSpace, ke beranda">
    <span class="grid size-8 place-items-center rounded-[0.55rem] bg-deep">
        <svg class="size-5 text-sport" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <rect x="3.5" y="5.5" width="17" height="13" rx="1.5" />
            <path d="M12 5.5v13" />
            <circle cx="12" cy="12" r="2.6" />
        </svg>
    </span>
    <span class="font-display text-xl font-bold tracking-tight">Sport<span class="{{ $tone === 'light' ? 'text-sport' : 'text-forest' }}">Space</span></span>
</a>
