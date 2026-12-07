@props(['tone' => 'neutral']) {{-- neutral | brand | accent | success | warning | danger | info --}}

@php
    $tones = [
        'neutral' => 'bg-mist text-ink',
        'brand'   => 'bg-forest text-paper',
        'accent'  => 'bg-sport text-deep',
        'success' => 'bg-forest/12 text-forest',
        'warning' => 'bg-amber-100 text-amber-900',
        'danger'  => 'bg-red-100 text-red-900',
        'info'    => 'bg-slate-200/80 text-slate-800',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap', $tones[$tone] ?? $tones['neutral']]) }}>
    {{ $slot }}
</span>
