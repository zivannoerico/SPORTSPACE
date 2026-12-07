@props(['label', 'name', 'type' => 'text', 'hint' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        {{ $attributes->class('h-11 w-full rounded-control border border-line bg-white px-3.5 text-base text-ink placeholder:text-muted/70 focus:border-forest focus:outline-2 focus:outline-offset-0 focus:outline-forest/30') }}
    >
    @if ($hint)
        <p class="t-meta mt-1.5">{{ $hint }}</p>
    @endif
</div>
