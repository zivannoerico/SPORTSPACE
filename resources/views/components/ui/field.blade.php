@props([
    'label',
    'name',
    'type' => 'text',
    'hint' => null,
    'error' => null,
])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-ink">
        {{ $label }}
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($error) aria-invalid="true" @endif
        {{ $attributes->class([
            'h-11 w-full rounded-control border bg-white px-3.5 text-base text-ink placeholder:text-muted/65 transition-[border-color,box-shadow,background-color] duration-150 focus:outline-none focus:ring-3',
            'border-danger focus:border-danger focus:ring-danger/15' => $error,
            'border-line hover:border-forest/45 focus:border-forest focus:ring-forest/15' => ! $error,
        ]) }}
    >
    @if ($error)
        <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>
