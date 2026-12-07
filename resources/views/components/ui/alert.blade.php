@props(['tone' => 'info', 'title' => null]) {{-- info | success | warning | danger --}}

@php
    $styles = [
        'info'    => 'border-forest/20 bg-mist text-ink',
        'success' => 'border-forest/30 bg-sport/30 text-deep',
        'warning' => 'border-amber-300 bg-amber-50 text-amber-950',
        'danger'  => 'border-red-300 bg-red-50 text-red-950',
    ];
    $icons = [
        'info' => 'alert',
        'success' => 'check-circle',
        'warning' => 'alert',
        'danger' => 'x-circle',
    ];
@endphp

<div {{ $attributes->class(['flex items-start gap-3 rounded-panel border p-4 text-sm', $styles[$tone] ?? $styles['info']]) }} role="{{ in_array($tone, ['danger', 'warning']) ? 'alert' : 'status' }}">
    <x-ui.icon :name="$icons[$tone] ?? 'alert'" size="size-5" class="mt-0.5 shrink-0" />
    <div class="flex-1">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div class="{{ $title ? 'mt-0.5 opacity-90' : '' }}">{{ $slot }}</div>
    </div>
</div>
