@props(['id', 'title', 'size' => 'md'])

@php
    $widths = ['sm' => 'max-w-md', 'md' => 'max-w-lg', 'lg' => 'max-w-2xl'];
@endphp

<div id="{{ $id }}" data-modal hidden class="fixed inset-0 z-50 flex items-center justify-center bg-deep/60 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <div class="w-full {{ $widths[$size] ?? $widths['md'] }} max-h-[90vh] overflow-y-auto rounded-panel border border-line bg-paper p-6 shadow-xl">
        <div class="flex items-start justify-between gap-4 border-b border-line pb-4">
            <h2 id="{{ $id }}-title" class="t-heading">{{ $title }}</h2>
            <button type="button" data-modal-close aria-label="Tutup dialog" class="grid size-8 place-items-center rounded-control text-muted hover:bg-mist hover:text-deep">
                <x-ui.icon name="close" size="size-5" />
            </button>
        </div>
        <div class="mt-5">
            {{ $slot }}
        </div>
    </div>
</div>
