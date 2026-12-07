@props(['title', 'description' => null])

<div {{ $attributes->class('rounded-panel border border-dashed border-line bg-paper p-10 text-center') }}>
    <p class="t-heading">{{ $title }}</p>
    @if ($description)
        <p class="t-meta mx-auto mt-2 max-w-md">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
