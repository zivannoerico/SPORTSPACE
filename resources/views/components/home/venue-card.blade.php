@props(['venue', 'sports'])

@php
    $sport = $sports[$venue['sport']];
    $unit = $venue['price_unit'] ?? ($sport['unit'] ?? 'jam');
    $detailUrl = isset($venue['slug']) ? url('/venues/' . $venue['slug']) : url('/venues');
@endphp

<article data-venue-item data-reveal data-sport="{{ $venue['sport'] }}" data-city="{{ $venue['city'] }}"
         class="group flex flex-col overflow-hidden rounded-panel border border-line bg-white transition-[border-color,box-shadow,transform] duration-300 ease-out hover:-translate-y-1 hover:border-forest/45 hover:shadow-[0_16px_32px_-18px_rgba(20,37,31,0.42)]">
    <a href="{{ $detailUrl }}" class="relative block overflow-hidden">
        <x-ui.photo :src="$venue['image']" :sport="$venue['sport']" :alt="$venue['alt']" class="!rounded-none transition-transform duration-400 ease-out group-hover:scale-[1.04]" ratio="aspect-[16/10]" />
        <x-ui.badge tone="accent" class="absolute top-3 left-3">
            <x-ui.icon :name="$sport['icon']" size="size-3.5" /> {{ $sport['name'] }}
        </x-ui.badge>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="t-heading">
            <a href="{{ $detailUrl }}" class="transition-colors hover:text-forest">{{ $venue['name'] }}</a>
        </h3>
        <p class="t-meta mt-1.5 flex items-center gap-1.5">
            <x-ui.icon name="pin" size="size-4" /> {{ $venue['location'] }}
        </p>

        <ul class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-sm text-ink/80">
            @foreach ($venue['info'] as $info)
                <li class="flex items-center gap-1.5"><x-ui.icon name="check" size="size-4" class="text-forest" /> {{ $info }}</li>
            @endforeach
        </ul>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-line pt-4 mt-5">
            <div>
                <p class="t-meta text-xs">Mulai dari</p>
                <p class="font-display text-lg font-semibold text-deep">Rp{{ number_format($venue['price'], 0, ',', '.') }}<span class="text-sm font-normal text-muted"> / {{ $unit }}</span></p>
            </div>
            <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest transition-colors duration-200 hover:text-deep">
                Lihat detail <x-ui.icon name="arrow-right" size="size-4" class="transition-transform duration-200 group-hover:translate-x-1" />
            </a>
        </div>
    </div>
</article>
