@extends('layouts.public')

@php
    $sp = $sports[$venue['sport']];
    $isGym = $venue['sport'] === 'gym';
    $gallery = $venue['gallery'] ?? [$venue['image']];
    $galleryCount = count($gallery);
    $slots = $initialAvailability['slots'] ?? [];
    $firstAvailableSlot = collect($slots)->firstWhere('available', true);
    $defaultSlot = $firstAvailableSlot['label'] ?? '';
    $defaultStartTime = $firstAvailableSlot['start_time'] ?? '';
    $defaultEndTime = $firstAvailableSlot['end_time'] ?? '';
@endphp

@section('title', $venue['name'])
@section('description', $venue['description'])

@section('content')
    {{-- 1. Breadcrumb --}}
    <div class="border-b border-line bg-paper">
        <div class="page-container py-3.5">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-muted">
                <a href="{{ url('/') }}" class="transition-colors hover:text-deep">Beranda</a>
                <span aria-hidden="true" class="text-line">/</span>
                <a href="{{ url('/venues') }}" class="transition-colors hover:text-deep">Jelajahi Lapangan</a>
                <span aria-hidden="true" class="text-line">/</span>
                <span class="font-medium text-deep">{{ $venue['name'] }}</span>
            </nav>
        </div>
    </div>

    <article class="py-8 sm:py-12">
        <div class="page-container">
            {{-- 2. Venue Header --}}
            <header class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div class="max-w-3xl">
                    <div class="flex flex-wrap items-center gap-2.5">
                        @foreach ($venue['sports'] as $sk)
                            <x-ui.badge tone="accent">
                                <x-ui.icon :name="$sports[$sk]['icon']" size="size-3.5" /> {{ $sports[$sk]['name'] }}
                            </x-ui.badge>
                        @endforeach
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-white px-3 py-1 text-xs font-semibold text-deep">
                            <x-ui.icon name="star" size="size-3.5" class="text-forest" />
                            <span>{{ number_format($venue['rating'], 1) }}</span>
                            <span class="font-normal text-muted">(contoh ulasan)</span>
                        </span>
                    </div>

                    <h1 class="font-display mt-3.5 text-3xl leading-tight font-semibold text-deep sm:text-4xl">
                        {{ $venue['name'] }}
                    </h1>

                    <p class="mt-3 flex items-start gap-2 text-sm text-muted sm:text-base">
                        <x-ui.icon name="pin" size="size-5" class="mt-0.5 shrink-0 text-forest" />
                        <span>{{ $venue['address'] }}</span>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 lg:shrink-0">
                    <div class="inline-flex items-center gap-2 rounded-control border border-line bg-white px-3.5 py-2 text-sm text-ink">
                        <x-ui.icon name="clock" size="size-4" class="text-forest" />
                        <span>Buka <strong class="font-semibold text-deep">{{ $venue['hours'] }}</strong></span>
                    </div>
                </div>
            </header>

            {{-- 3. Balanced Photo Gallery --}}
            <section aria-label="Galeri foto venue" class="mt-7">
                @if ($galleryCount >= 3)
                    {{-- Desktop: balanced 2-column fixed height; Mobile: main 16:10 + supporting thumbs --}}
                    <div class="grid gap-3 lg:h-[27rem] lg:grid-cols-[1.65fr_1fr] xl:h-[30rem]">
                        <button type="button" data-modal-open="venue-gallery-modal"
                                class="group relative min-h-0 aspect-[16/10] w-full overflow-hidden rounded-panel bg-forest text-left lg:aspect-auto lg:h-full">
                            <img data-gallery-main src="{{ asset($gallery[0]) }}" alt="{{ $venue['alt'] }}"
                                 class="absolute inset-0 size-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                            <span class="pointer-events-none absolute inset-0 bg-gradient-to-t from-deep/35 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></span>
                        </button>

                        <div class="grid min-h-0 grid-cols-2 gap-3 lg:grid-cols-1 lg:grid-rows-2 lg:h-full">
                            @foreach (array_slice($gallery, 1, 2) as $idx => $img)
                                <div class="group relative min-h-0 aspect-[16/10] overflow-hidden rounded-panel bg-forest lg:aspect-auto lg:h-full">
                                    <button type="button" data-gallery-thumb="{{ asset($img) }}" aria-label="Tampilkan foto {{ $idx + 2 }}"
                                            class="block size-full text-left">
                                        <img src="{{ asset($img) }}" alt="{{ $venue['name'] }} foto {{ $idx + 2 }}"
                                             class="absolute inset-0 size-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                                    </button>
                                    @if ($idx === 1)
                                        <button type="button" data-modal-open="venue-gallery-modal"
                                                class="absolute right-3 bottom-3 z-10 inline-flex items-center gap-1.5 rounded-control border border-paper/25 bg-deep/85 px-3 py-1.5 text-xs font-semibold text-paper backdrop-blur-xs transition-colors hover:bg-deep">
                                            <x-ui.icon name="grid" size="size-3.5" class="text-sport" />
                                            Lihat Semua Foto ({{ $galleryCount }})
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif ($galleryCount === 2)
                    <div class="grid gap-3 sm:grid-cols-2 lg:h-[26rem] lg:grid-cols-[1.5fr_1fr]">
                        @foreach ($gallery as $idx => $img)
                            <div class="group relative min-h-0 aspect-[16/10] overflow-hidden rounded-panel bg-forest lg:aspect-auto lg:h-full">
                                <button type="button" data-modal-open="venue-gallery-modal" class="block size-full text-left">
                                    <img src="{{ asset($img) }}" alt="{{ $venue['name'] }} foto {{ $idx + 1 }}"
                                         class="absolute inset-0 size-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                                </button>
                                @if ($idx === 1)
                                    <button type="button" data-modal-open="venue-gallery-modal"
                                            class="absolute right-3 bottom-3 z-10 inline-flex items-center gap-1.5 rounded-control border border-paper/25 bg-deep/85 px-3 py-1.5 text-xs font-semibold text-paper backdrop-blur-xs transition-colors hover:bg-deep">
                                        <x-ui.icon name="grid" size="size-3.5" class="text-sport" />
                                        Lihat Semua Foto ({{ $galleryCount }})
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="group relative aspect-[16/9] max-h-[28rem] w-full overflow-hidden rounded-panel bg-forest">
                        <img src="{{ asset($gallery[0]) }}" alt="{{ $venue['alt'] }}"
                             class="size-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.02]">
                    </div>
                @endif
            </section>

            {{-- 4. Main Content (Left) + Sticky Booking Summary (Right) --}}
            <div class="mt-10 grid grid-cols-1 gap-10 lg:mt-12 lg:grid-cols-[minmax(0,1.45fr)_23rem] lg:items-start xl:grid-cols-[minmax(0,1.5fr)_25rem] xl:gap-12">
                {{-- LEFT COLUMN --}}
                <div class="min-w-0 space-y-10">
                    {{-- About Venue --}}
                    <section data-reveal aria-labelledby="tentang-venue">
                        <h2 id="tentang-venue" class="t-heading">Tentang Venue</h2>
                        <p class="mt-3 max-w-2xl text-base leading-relaxed text-muted">
                            {{ $venue['description'] }}
                        </p>
                    </section>

                    {{-- Facilities --}}
                    <section data-reveal aria-labelledby="fasilitas-venue" class="border-t border-line pt-9">
                        <h2 id="fasilitas-venue" class="t-heading">Fasilitas Tersedia</h2>
                        <p class="t-meta mt-1">Fasilitas pendukung yang dapat digunakan oleh pemain di lokasi venue.</p>
                        <ul class="mt-5 grid gap-x-6 gap-y-3.5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($venue['facilities'] as $fac)
                                <li class="flex items-center gap-2.5 text-sm font-medium text-ink">
                                    <span class="grid size-7 shrink-0 place-items-center rounded-control bg-mist text-forest">
                                        <x-ui.icon name="check" size="size-4" />
                                    </span>
                                    <span>{{ $fac }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    {{-- Courts OR Gym Access/Membership Packages --}}
                    @if ($isGym)
                        <section data-reveal aria-labelledby="pilihan-gym" class="border-t border-line pt-9">
                            <div class="flex flex-wrap items-end justify-between gap-2">
                                <div>
                                    <p class="t-eyebrow">Model Akses Gym</p>
                                    <h2 id="pilihan-gym" class="t-heading mt-1">Pilihan Akses &amp; Paket Membership</h2>
                                </div>
                                <x-ui.badge tone="brand">Fleksibel — tanpa slot per jam</x-ui.badge>
                            </div>
                            <p class="t-meta mt-2">Pilih akses harian, paket kunjungan, atau membership bulanan sesuai rutinitas latihanmu.</p>

                            <div class="mt-5 space-y-3.5">
                                @foreach ($venue['gym_packages'] as $i => $pkg)
                                    <div data-court-card data-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                         class="rounded-panel border p-5 transition-all duration-200 {{ $i === 0 ? 'border-forest bg-sport/12 ring-1 ring-forest/20' : 'border-line bg-white hover:border-forest/45' }}">
                                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                                            <div>
                                                <x-ui.badge tone="neutral">{{ $pkg['type'] }}</x-ui.badge>
                                                <h3 class="t-heading mt-2">{{ $pkg['name'] }}</h3>
                                                <p class="t-meta mt-1">{{ $pkg['duration'] }}</p>
                                                <ul class="mt-3 space-y-1.5 text-sm text-ink/85">
                                                    @foreach ($pkg['perks'] as $perk)
                                                        <li class="flex items-center gap-2">
                                                            <x-ui.icon name="check" size="size-4" class="text-forest" /> {{ $perk }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="flex items-center justify-between gap-4 border-t border-line pt-4 sm:flex-col sm:items-end sm:border-t-0 sm:pt-0">
                                                <p class="font-display text-xl font-semibold text-deep">Rp{{ number_format($pkg['price'], 0, ',', '.') }}</p>
                                                <button type="button"
                                                        data-booking-option
                                                        data-option-index="{{ $i }}"
                                                        data-option-label="{{ $pkg['name'] }}"
                                                        data-option-price="Rp{{ number_format($pkg['price'], 0, ',', '.') }}"
                                                        data-option-unit="{{ strtolower($pkg['type']) }}"
                                                        data-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                                        aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                                        class="inline-flex h-9 items-center gap-1.5 rounded-control border border-deep/25 bg-white px-4 text-sm font-semibold text-deep transition-all duration-200 hover:border-deep data-[selected=true]:border-deep data-[selected=true]:bg-deep data-[selected=true]:text-paper">
                                                    <span data-option-btn-text>{{ $i === 0 ? 'Paket Dipilih' : 'Pilih Paket' }}</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @else
                        {{-- Available Courts --}}
                        <section data-reveal aria-labelledby="daftar-lapangan" class="border-t border-line pt-9">
                            <div class="flex flex-wrap items-end justify-between gap-2">
                                <div>
                                    <h2 id="daftar-lapangan" class="t-heading">Lapangan Tersedia</h2>
                                    <p class="t-meta mt-1">Pilih lapangan untuk menyinkronkan estimasi tarif di ringkasan pemesanan.</p>
                                </div>
                                <span class="text-xs font-medium text-muted">{{ count($venue['courts']) }} pilihan lapangan</span>
                            </div>

                            <div class="mt-5 space-y-3.5">
                                @foreach ($venue['courts'] as $i => $court)
                                    <div data-court-card data-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                         class="flex flex-col justify-between gap-4 rounded-panel border p-5 transition-all duration-200 sm:flex-row sm:items-center {{ $i === 0 ? 'border-forest bg-sport/12 ring-1 ring-forest/20' : 'border-line bg-white hover:border-forest/45' }}">
                                        <div class="space-y-1.5">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="t-heading">{{ $court['name'] }}</h3>
                                                <x-ui.badge tone="success">{{ $court['status'] }}</x-ui.badge>
                                            </div>
                                            <p class="text-sm text-muted">{{ $court['spec'] }}</p>
                                        </div>

                                        <div class="flex items-center justify-between gap-4 border-t border-line pt-4 sm:flex-col sm:items-end sm:gap-2 sm:border-t-0 sm:pt-0">
                                            <p class="font-display text-lg font-semibold text-deep whitespace-nowrap">
                                                Rp{{ number_format($court['price'], 0, ',', '.') }}<span class="text-sm font-normal text-muted"> / jam</span>
                                            </p>
                                            <button type="button"
                                                    data-booking-option
                                                    data-option-index="{{ $i }}"
                                                    data-option-label="{{ $court['name'] }}"
                                                    data-option-price="Rp{{ number_format($court['price'], 0, ',', '.') }}"
                                                    data-option-unit="jam"
                                                    data-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                                    aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                                    class="inline-flex h-9 items-center gap-1.5 rounded-control border border-deep/25 bg-white px-4 text-sm font-semibold text-deep transition-all duration-200 hover:border-deep data-[selected=true]:border-deep data-[selected=true]:bg-deep data-[selected=true]:text-paper">
                                                <span data-option-btn-text>{{ $i === 0 ? 'Dipilih' : 'Pilih Lapangan' }}</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        {{-- Schedule & Time Slots --}}
                        <section data-reveal aria-labelledby="jadwal-slot" class="border-t border-line pt-9"
                                 data-availability-root
                                 data-availability-url="{{ route('venues.availability', $venue['slug']) }}">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                                <div>
                                    <h2 id="jadwal-slot" class="t-heading">Jadwal &amp; Slot Jam</h2>
                                    <p class="t-meta mt-1">Klik slot yang tersedia untuk memilih jam bermain.</p>
                                </div>
                                <div class="w-full sm:w-48">
                                    <label for="schedule_date_picker" class="sr-only">Pilih tanggal jadwal</label>
                                    <input id="schedule_date_picker" data-schedule-date type="date"
                                           value="{{ $defaultDate ?? now('Asia/Jakarta')->toDateString() }}"
                                           min="{{ now('Asia/Jakarta')->toDateString() }}"
                                           class="h-10 w-full rounded-control border border-line bg-white px-3 text-sm text-ink transition-[border-color,box-shadow] duration-150 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">
                                </div>
                            </div>

                            {{-- Legend --}}
                            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-muted">
                                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded-xs border border-forest/35 bg-white"></span> Tersedia</span>
                                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded-xs bg-deep ring-1 ring-sport"></span> Dipilih</span>
                                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded-xs border border-line bg-mist"></span> Tidak tersedia / Terisi</span>
                            </div>

                            <div data-slot-grid class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                                @forelse ($slots as $slot)
                                    @php($isSelected = $slot['available'] && $slot['label'] === $defaultSlot)
                                    @if ($slot['available'])
                                        <button type="button"
                                                data-time-slot="{{ $slot['label'] }}"
                                                data-start-time="{{ $slot['start_time'] }}"
                                                data-end-time="{{ $slot['end_time'] }}"
                                                data-selected="{{ $isSelected ? 'true' : 'false' }}"
                                                aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                                                class="group flex flex-col items-center justify-center rounded-control border px-3 py-3 text-center transition-all duration-150 focus-visible:outline-forest border-line bg-white text-deep hover:border-forest hover:bg-sport/15 data-[selected=true]:border-deep data-[selected=true]:bg-deep data-[selected=true]:text-paper">
                                            <span class="text-sm font-semibold tabular-nums">{{ $slot['label'] }}</span>
                                            <span class="mt-0.5 text-[11px] font-medium text-forest group-data-[selected=true]:text-sport">
                                                {{ $isSelected ? 'Dipilih' : 'Tersedia' }}
                                            </span>
                                        </button>
                                    @else
                                        <div aria-disabled="true"
                                             class="flex cursor-not-allowed flex-col items-center justify-center rounded-control border border-line/80 bg-mist/80 px-3 py-3 text-center text-muted">
                                            <span class="text-sm font-medium tabular-nums opacity-75">{{ $slot['label'] }}</span>
                                            <span class="mt-0.5 text-[11px] font-medium opacity-80">
                                                {{ match($slot['reason'] ?? 'booked') { 'blocked' => 'Diblokir', 'past' => 'Lewat', default => 'Terisi' } }}
                                            </span>
                                        </div>
                                    @endif
                                @empty
                                    <p class="col-span-full text-sm text-muted">Venue tutup atau belum memiliki jadwal operasional pada tanggal ini.</p>
                                @endforelse
                            </div>
                        </section>
                    @endif

                    {{-- Horizontal Auto-Playing Review Carousel --}}
                    <x-venue.review-carousel :reviews="$reviews ?? []" :rating="$venue['rating']" :sport-name="$sp['name']" />
                </div>

                {{-- RIGHT COLUMN: Sticky Booking Summary Panel --}}
                <aside aria-label="Ringkasan pemesanan"
                       class="rounded-panel border border-line bg-white p-6 shadow-[0_12px_32px_-24px_rgba(20,37,31,0.45)] lg:sticky lg:top-24">
                    <div class="border-b border-line pb-4">
                        <p class="t-eyebrow">{{ $isGym ? 'Ringkasan Akses Gym' : 'Ringkasan Pemesanan' }}</p>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span data-booking-price class="font-display text-2xl font-semibold text-deep sm:text-3xl">
                                Rp{{ number_format($venue['price'], 0, ',', '.') }}
                            </span>
                            <span data-booking-unit class="text-sm text-muted">/ {{ $venue['price_unit'] }}</span>
                        </div>
                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-muted">
                            <x-ui.icon name="clock" size="size-3.5" class="text-forest" /> Jam operasional {{ $venue['hours'] }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('customer.bookings.store') }}" data-booking-form class="mt-5 space-y-4">
                        @csrf
                        <input type="hidden" name="venue_id" value="{{ $venue['id'] }}">
                        <input type="hidden" name="booking_type" value="{{ $isGym ? 'gym_package' : 'court_hourly' }}">

                        @if ($errors->any())
                            <x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert>
                        @endif

                        <x-ui.field name="booking_date" label="{{ $isGym ? 'Tanggal mulai aktif' : 'Tanggal bermain' }}" type="date"
                                    :value="old('booking_date', $defaultDate ?? now('Asia/Jakarta')->toDateString())"
                                    min="{{ now('Asia/Jakarta')->toDateString() }}" required />

                        @if ($isGym)
                            <div>
                                <label for="gym_plan" class="mb-1.5 block text-sm font-medium text-ink">Pilih paket</label>
                                <select id="gym_plan" name="gym_package_id" required
                                        class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">
                                    @foreach ($venue['gym_packages'] as $pkg)
                                        <option value="{{ $pkg['id'] }}" data-price="Rp{{ number_format($pkg['price'], 0, ',', '.') }}" data-unit="{{ strtolower($pkg['type']) }}">
                                            {{ $pkg['name'] }} — Rp{{ number_format($pkg['price'], 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="start_time" value="{{ old('start_time', $defaultStartTime) }}" data-start-time-input>
                            <input type="hidden" name="end_time" value="{{ old('end_time', $defaultEndTime) }}" data-end-time-input>

                            <div>
                                <label for="court_select" class="mb-1.5 block text-sm font-medium text-ink">Lapangan</label>
                                <select id="court_select" name="court_id" required
                                        class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">
                                    @foreach ($venue['courts'] as $court)
                                        <option value="{{ $court['id'] }}" data-price="Rp{{ number_format($court['price'], 0, ',', '.') }}" data-unit="jam">
                                            {{ $court['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="slot_select" class="mb-1.5 block text-sm font-medium text-ink">Jam main</label>
                                <select id="slot_select"
                                        class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">
                                    @foreach ($slots as $slot)
                                        @if ($slot['available'])
                                            <option value="{{ $slot['label'] }}"
                                                    data-start-time="{{ $slot['start_time'] }}"
                                                    data-end-time="{{ $slot['end_time'] }}"
                                                    @selected($slot['label'] === $defaultSlot)>
                                                {{ $slot['label'] }} WIB (1 jam)
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="pt-1 space-y-2.5">
                            @auth
                                @if (auth()->user()->isCustomer())
                                    <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
                                        {{ $isGym ? 'Pesan Paket Sekarang' : 'Pesan Lapangan Sekarang' }}
                                        <x-ui.icon name="arrow-right" size="size-4" />
                                    </x-ui.button>
                                @else
                                    <x-ui.alert tone="info">Masuk dengan akun customer untuk melakukan reservasi.</x-ui.alert>
                                @endif
                            @else
                                <x-ui.button href="{{ route('login') }}" variant="primary" size="lg" class="w-full">
                                    Masuk untuk Memesan
                                    <x-ui.icon name="arrow-right" size="size-4" />
                                </x-ui.button>
                            @endauth
                            <x-ui.button href="{{ url('/cara-kerja') }}" variant="ghost" size="sm" class="w-full">
                                Pelajari cara pembayaran manual
                            </x-ui.button>
                        </div>
                    </form>
                </aside>
            </div>

            {{-- 5. Related Venues --}}
            @if (count($related))
                <section aria-labelledby="venue-lainnya" class="mt-16 border-t border-line pt-12">
                    <div data-reveal class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                        <div>
                            <p class="t-eyebrow">Rekomendasi lain</p>
                            <h2 id="venue-lainnya" class="t-title mt-1.5">Venue Lainnya yang Mungkin Cocok</h2>
                        </div>
                        <a href="{{ url('/venues') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-forest transition-colors hover:text-deep">
                            Lihat semua venue <x-ui.icon name="arrow-right" size="size-4" class="transition-transform duration-200 group-hover:translate-x-1" />
                        </a>
                    </div>
                    <div data-reveal-stagger class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                        @foreach ($related as $rel)
                            <x-home.venue-card :venue="$rel" :sports="$sports" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>

    {{-- Gallery Lightbox Modal --}}
    @if ($galleryCount > 1)
        <x-ui.modal id="venue-gallery-modal" title="Galeri Foto — {{ $venue['name'] }}" size="lg">
            <div class="space-y-4">
                @foreach ($gallery as $idx => $img)
                    <figure class="overflow-hidden rounded-control border border-line bg-forest">
                        <img src="{{ asset($img) }}" alt="{{ $venue['name'] }} foto {{ $idx + 1 }}" class="aspect-[16/10] w-full object-cover">
                    </figure>
                @endforeach
            </div>
        </x-ui.modal>
    @endif
@endsection
