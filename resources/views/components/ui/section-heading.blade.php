@props(['eyebrow' => null, 'title', 'description' => null, 'align' => 'left'])

<div {{ $attributes->class(['max-w-2xl', 'mx-auto text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <p class="t-eyebrow mb-3">{{ $eyebrow }}</p>
    @endif
    <h2 class="t-title">{{ $title }}</h2>
    @if ($description)
        <p class="t-lead mt-4">{{ $description }}</p>
    @endif
</div>
