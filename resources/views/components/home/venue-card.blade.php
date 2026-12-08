@props(['venue', 'sports', 'showDistance' => false])

@php
    $sport = $sports[$venue['sport']];
    $unit = $venue['price_unit'] ?? ($sport['unit'] ?? 'jam');
    $detailUrl = isset($venue['slug']) ? url('/venues/' . $venue['slug']) : url('/venues');
@endphp

<article data-venue-item
         data-reveal
         data-sport="{{ $venue['sport'] }}"
         data-city="{{ $venue['city'] }}"
         @if (isset($venue['lat'], $venue['lng']))
             data-lat="{{ $venue['lat'] }}"
             data-lng="{{ $venue['lng'] }}"
         @endif
         class="group flex flex-col overflow-hidden rounded-panel border border-line bg-white transition-[border-color,box-shadow,transform,opacity] duration-300 ease-out hover:-translate-y-1 hover:border-forest/45 hover:shadow-[0_16px_32px_-18px_rgba(20,37,31,0.42)]">
    <a href="{{ $detailUrl }}" class="relative block overflow-hidden">
        <x-ui.photo :src="$venue['image']" :sport="$venue['sport']" :alt="$venue['alt']" class="!rounded-none transition-transform duration-400 ease-out group-hover:scale-[1.04]" ratio="aspect-[16/10]" />
        <x-ui.badge tone="accent" class="absolute top-3 left-3">
            <x-ui.icon :name="$sport['icon']" size="size-3.5" /> {{ $sport['name'] }}
        </x-ui.badge>
        @if (!empty($venue['rating']))
            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-deep/85 px-2.5 py-1 text-xs font-semibold text-paper backdrop-blur-xs">
                <x-ui.icon name="star" size="size-3.5" class="text-sport" /> {{ number_format($venue['rating'], 1) }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-2.5">
            <h3 class="t-heading">
                <a href="{{ $detailUrl }}" class="transition-colors hover:text-forest">{{ $venue['name'] }}</a>
            </h3>
            @if ($showDistance)
                <span data-venue-distance
                      class="inline-flex shrink-0 items-center gap-1 rounded-full border border-forest/20 bg-sport/30 px-2.5 py-0.5 text-xs font-semibold text-deep tabular-nums transition-all duration-200">
                    -- km
                </span>
            @endif
        </div>

        <p class="t-meta mt-1.5 flex items-center gap-1.5">
            <x-ui.icon name="pin" size="size-4" class="shrink-0 text-forest" /> {{ $venue['location'] }}
        </p>

        <ul class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-sm text-ink/80">
            @foreach ($venue['info'] as $info)
                <li class="flex items-center gap-1.5"><x-ui.icon name="check" size="size-4" class="text-forest" /> {{ $info }}</li>
            @endforeach
        </ul>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-line pt-4 mt-5">
            <div>
                <p class="t-meta text-xs">{{ $venue['sport'] === 'gym' ? 'Akses mulai dari' : 'Mulai dari' }}</p>
                <p class="font-display text-lg font-semibold text-deep">Rp{{ number_format($venue['price'], 0, ',', '.') }}<span class="text-sm font-normal text-muted"> / {{ $unit }}</span></p>
            </div>
            <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest transition-colors duration-200 hover:text-deep">
                Lihat detail <x-ui.icon name="arrow-right" size="size-4" class="transition-transform duration-200 group-hover:translate-x-1" />
            </a>
        </div>
    </div>
</article>
