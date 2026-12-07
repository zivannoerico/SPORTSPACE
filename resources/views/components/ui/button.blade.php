@props([
    'href' => null,
    'variant' => 'primary', // primary | accent | outline | ghost
    'size' => 'md',         // sm | md | lg
    'type' => 'button',
    'loading' => false,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-control font-semibold whitespace-nowrap transition-all duration-200 ease-out active:scale-[0.985] focus-visible:outline-2 focus-visible:outline-offset-2 disabled:pointer-events-none disabled:opacity-50';

    $variants = [
        'primary' => 'bg-deep text-paper hover:bg-forest focus-visible:outline-forest',
        'accent'  => 'bg-sport text-deep hover:bg-sport-strong focus-visible:outline-deep',
        'outline' => 'border border-deep/25 bg-transparent text-deep hover:border-deep hover:bg-deep/5 focus-visible:outline-forest',
        'ghost'   => 'text-deep hover:bg-deep/5 focus-visible:outline-forest',
    ];

    $sizes = [
        'sm' => 'h-9 px-3.5 text-sm',
        'md' => 'h-11 px-5 text-sm',
        'lg' => 'h-12 px-6 text-base',
    ];

    $classes = "{$base} {$variants[$variant]} {$sizes[$size]}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @if($loading) disabled aria-busy="true" @endif {{ $attributes->merge(['class' => $classes]) }}>
        @if ($loading)
            <span class="size-4 animate-spin rounded-full border-2 border-current border-t-transparent" aria-hidden="true"></span>
        @endif
        {{ $slot }}
    </button>
@endif
