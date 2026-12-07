@props(['label', 'value', 'meta' => null, 'accent' => false])

<div {{ $attributes->class(['rounded-panel border p-5', $accent ? 'border-deep bg-deep text-paper' : 'border-line bg-white text-ink']) }}>
    <p class="text-xs font-semibold tracking-wider uppercase {{ $accent ? 'text-sport' : 'text-muted' }}">{{ $label }}</p>
    <p class="font-display mt-2 text-2xl font-semibold tabular-nums sm:text-3xl {{ $accent ? 'text-paper' : 'text-deep' }}">{{ $value }}</p>
    @if ($meta)
        <p class="mt-1.5 text-xs {{ $accent ? 'text-paper/70' : 'text-muted' }}">{{ $meta }}</p>
    @endif
</div>
