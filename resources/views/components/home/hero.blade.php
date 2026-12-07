@php
    $slides = [
        [
            'label' => 'Mini Soccer',
            'src' => 'images/venues/mini-soccer.jpg',
            'alt' => 'Lapangan mini soccer outdoor dengan rumput sintetis hijau dan lampu sorot malam',
        ],
        [
            'label' => 'Futsal',
            'src' => 'images/venues/futsal.jpg',
            'alt' => 'Lapangan futsal indoor dengan permukaan hijau dan pencahayaan olahraga profesional',
        ],
        [
            'label' => 'Basketball',
            'src' => 'images/venues/basketball.jpg',
            'alt' => 'Lapangan basket indoor berlantai kayu di arena olahraga yang luas',
        ],
        [
            'label' => 'Gym',
            'src' => 'images/venues/gym.jpg',
            'alt' => 'Ruang gym modern dengan peralatan kebugaran lengkap',
        ],
    ];
@endphp

{{-- Hero: full-width automatic background slideshow with stationary foreground copy. --}}
<section data-hero-slideshow aria-label="Sorotan fasilitas olahraga SportSpace"
         class="relative isolate flex min-h-[34rem] items-center overflow-hidden bg-deep text-paper sm:min-h-[38rem] lg:min-h-[42rem]">

    {{-- Full-bleed background slides --}}
    <div class="pointer-events-none absolute inset-0 -z-20">
        @foreach ($slides as $i => $slide)
            <img
                src="{{ asset($slide['src']) }}"
                alt="{{ $slide['alt'] }}"
                data-hero-slide
                data-slide-label="{{ $slide['label'] }}"
                data-active="{{ $i === 0 ? 'true' : 'false' }}"
                aria-hidden="{{ $i === 0 ? 'false' : 'true' }}"
                loading="eager"
                class="absolute inset-0 size-full object-cover object-center transition-[opacity,transform] duration-1000 ease-out will-change-[opacity,transform] {{ $i === 0 ? 'opacity-100 scale-105' : 'opacity-0 scale-100' }}"
            >
        @endforeach
    </div>

    {{-- Controlled dark forest gradient overlay for consistent legibility across all 4 slides --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-r from-deep/92 via-deep/68 to-deep/35"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-t from-deep/80 via-transparent to-deep/30"></div>

    {{-- Stationary foreground content --}}
    <div class="page-container relative z-10 w-full pt-14 pb-28 sm:pt-20 sm:pb-32 lg:pt-24 lg:pb-36">
        <div class="max-w-2xl">
            <p class="t-eyebrow !text-sport">Booking lapangan multi-venue</p>
            <h1 class="t-display mt-5 !text-paper">
                Temukan Lapangan.<br>
                <span class="text-sport">Mulai Permainan.</span>
            </h1>
            <p class="mt-6 max-w-xl text-base leading-relaxed text-paper/85 sm:text-lg">
                Temukan dan pesan lapangan futsal, mini soccer, badminton, dan basket favoritmu dengan lebih mudah melalui SportSpace.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <x-ui.button href="{{ url('/venues') }}" variant="accent" size="lg">
                    Jelajahi Lapangan <x-ui.icon name="arrow-right" />
                </x-ui.button>
                <x-ui.button href="{{ url('/mitra') }}" variant="outline" size="lg" class="!border-paper/35 bg-deep/25 !text-paper backdrop-blur-[2px] hover:!border-paper hover:!bg-paper/15">
                    Daftarkan Venue
                </x-ui.button>
            </div>
        </div>

        {{-- Slide indicators + active sport label --}}
        <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-paper/15 pt-5">
            <div class="flex items-center gap-2.5 text-xs font-semibold tracking-[0.14em] text-paper/80 uppercase">
                <span class="size-2 rounded-full bg-sport"></span>
                <span data-hero-label>{{ $slides[0]['label'] }}</span>
            </div>

            <div class="flex items-center gap-2" role="group" aria-label="Pilih latar olahraga">
                @foreach ($slides as $i => $slide)
                    <button
                        type="button"
                        data-hero-dot="{{ $i }}"
                        data-active="{{ $i === 0 ? 'true' : 'false' }}"
                        aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                        aria-label="Tampilkan slide {{ $i + 1 }}: {{ $slide['label'] }}"
                        class="group flex h-6 items-center px-0.5 focus-visible:outline-sport"
                    >
                        <span class="block h-1.5 w-6 rounded-full bg-paper/35 transition-all duration-300 group-hover:bg-paper/70 group-data-[active=true]:w-11 group-data-[active=true]:bg-sport"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>
