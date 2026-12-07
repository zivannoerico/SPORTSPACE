@extends('layouts.public')

@php
    $sp = $sports[$venue['sport']];
    $isGym = $venue['sport'] === 'gym';
@endphp

@section('title', $venue['name'])
@section('description', $venue['description'])

@section('content')
    <div class="border-b border-line bg-paper">
        <div class="page-container py-4">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-muted">
                <a href="{{ url('/') }}" class="hover:text-deep">Beranda</a>
                <span>/</span>
                <a href="{{ url('/venues') }}" class="hover:text-deep">Jelajahi Lapangan</a>
                <span>/</span>
                <span class="font-medium text-deep">{{ $venue['name'] }}</span>
            </nav>
        </div>
    </div>

    <section class="py-8 sm:py-12">
        <div class="page-container">
            {{-- Top Header --}}
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($venue['sports'] as $sk)
                            <x-ui.badge tone="accent">
                                <x-ui.icon :name="$sports[$sk]['icon']" size="size-3.5" /> {{ $sports[$sk]['name'] }}
                            </x-ui.badge>
                        @endforeach
                        <span class="inline-flex items-center gap-1 text-sm font-semibold text-deep">
                            <x-ui.icon name="star" size="size-4" class="text-forest" /> {{ number_format($venue['rating'], 1) }}
                            <span class="font-normal text-muted">(contoh ulasan)</span>
                        </span>
                    </div>
                    <h1 class="t-title mt-3">{{ $venue['name'] }}</h1>
                    <p class="t-meta mt-2 flex items-center gap-1.5">
                        <x-ui.icon name="pin" size="size-4" /> {{ $venue['address'] }}
                    </p>
                </div>

                <div class="flex items-center gap-2 text-sm text-muted">
                    <x-ui.icon name="clock" size="size-4" class="text-forest" />
                    <span>Buka {{ $venue['hours'] }}</span>
                </div>
            </div>

            {{-- Gallery --}}
            <div class="mt-6 grid gap-3 lg:grid-cols-[1.6fr_0.8fr]">
                <div class="relative aspect-[16/10] overflow-hidden rounded-panel bg-forest">
                    <img data-gallery-main src="{{ asset($venue['gallery'][0]) }}" alt="{{ $venue['alt'] }}" class="size-full object-cover">
                </div>
                <div class="grid grid-cols-3 gap-3 lg:grid-cols-1 lg:grid-rows-3">
                    @foreach ($venue['gallery'] as $idx => $img)
                        <button type="button" data-gallery-thumb="{{ asset($img) }}"
                                class="relative aspect-[16/10] overflow-hidden rounded-control bg-forest text-left lg:aspect-auto {{ $idx === 0 ? 'ring-2 ring-deep' : 'opacity-80 hover:opacity-100' }}">
                            <img src="{{ asset($img) }}" alt="{{ $venue['name'] }} foto {{ $idx + 1 }}" class="size-full object-cover">
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Main Content + Sticky Booking Summary --}}
            <div class="mt-10 grid gap-10 lg:grid-cols-[1.4fr_0.85fr] lg:items-start">
                <div class="space-y-10">
                    {{-- Description --}}
                    <div>
                        <h2 class="t-heading">Tentang Venue</h2>
                        <p class="t-body mt-3 text-muted">{{ $venue['description'] }}</p>
                    </div>

                    {{-- Facilities --}}
                    <div class="border-t border-line pt-8">
                        <h2 class="t-heading">Fasilitas Tersedia</h2>
                        <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($venue['facilities'] as $fac)
                                <li class="flex items-center gap-2.5 text-sm text-ink">
                                    <span class="grid size-6 shrink-0 place-items-center rounded-full bg-mist text-forest">
                                        <x-ui.icon name="check" size="size-3.5" />
                                    </span>
                                    {{ $fac }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Courts OR Gym Access/Membership Packages --}}
                    <div class="border-t border-line pt-8" data-booking-panel>
                        @if ($isGym)
                            <div class="flex flex-wrap items-end justify-between gap-2">
                                <div>
                                    <p class="t-eyebrow">Model Akses Gym</p>
                                    <h2 class="t-heading mt-1">Pilihan Akses &amp; Paket Membership</h2>
                                </div>
                                <x-ui.badge tone="brand">Fleksibel — tanpa slot per jam</x-ui.badge>
                            </div>
                            <p class="t-meta mt-2">Pilih akses harian, paket kunjungan, atau membership bulanan sesuai rutinitas latihanmu.</p>

                            <div class="mt-5 space-y-4">
                                @foreach ($venue['gym_packages'] as $i => $pkg)
                                    <div class="rounded-panel border border-line bg-white p-5 transition-colors hover:border-forest/40">
                                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                                            <div>
                                                <x-ui.badge tone="neutral">{{ $pkg['type'] }}</x-ui.badge>
                                                <h3 class="t-heading mt-2">{{ $pkg['name'] }}</h3>
                                                <p class="t-meta mt-1">{{ $pkg['duration'] }}</p>
                                                <ul class="mt-3 space-y-1.5 text-sm text-ink/85">
                                                    @foreach ($pkg['perks'] as $perk)
                                                        <li class="flex items-center gap-2"><x-ui.icon name="check" size="size-4" class="text-forest" /> {{ $perk }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="sm:text-right">
                                                <p class="font-display text-xl font-semibold text-deep">Rp{{ number_format($pkg['price'], 0, ',', '.') }}</p>
                                                <button type="button" data-booking-option
                                                        data-option-label="{{ $pkg['name'] }}"
                                                        data-option-price="Rp{{ number_format($pkg['price'], 0, ',', '.') }}"
                                                        data-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                                        aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                                        class="mt-3 inline-flex h-9 items-center rounded-control border border-deep/25 px-4 text-sm font-semibold text-deep transition-colors hover:border-deep data-[selected=true]:border-deep data-[selected=true]:bg-deep data-[selected=true]:text-paper">
                                                    Pilih paket
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <h2 class="t-heading">Lapangan Tersedia</h2>
                            <p class="t-meta mt-1">Pilih lapangan untuk melihat estimasi tarif per jam (data contoh).</p>

                            <div class="mt-5 space-y-4">
                                @foreach ($venue['courts'] as $i => $court)
                                    <div class="flex flex-col justify-between gap-4 rounded-panel border border-line bg-white p-5 sm:flex-row sm:items-center">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="t-heading">{{ $court['name'] }}</h3>
                                                <x-ui.badge tone="success">{{ $court['status'] }}</x-ui.badge>
                                            </div>
                                            <p class="t-meta mt-1">{{ $court['spec'] }}</p>
                                        </div>
                                        <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end sm:gap-2">
                                            <p class="font-display text-lg font-semibold text-deep">
                                                Rp{{ number_format($court['price'], 0, ',', '.') }}<span class="text-sm font-normal text-muted"> / jam</span>
                                            </p>
                                            <button type="button" data-booking-option
                                                    data-option-label="{{ $court['name'] }}"
                                                    data-option-price="Rp{{ number_format($court['price'], 0, ',', '.') }} / jam"
                                                    data-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                                    aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                                    class="inline-flex h-9 items-center rounded-control border border-deep/25 px-4 text-sm font-semibold text-deep transition-colors hover:border-deep data-[selected=true]:border-deep data-[selected=true]:bg-deep data-[selected=true]:text-paper">
                                                Pilih lapangan
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Sample schedule slots --}}
                            <div class="mt-6 rounded-panel border border-line bg-white p-5">
                                <p class="text-sm font-semibold text-deep">Contoh Slot Jam Hari Ini</p>
                                <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                    @foreach ([
                                        ['08.00 - 09.00', true],
                                        ['10.00 - 11.00', true],
                                        ['16.00 - 17.00', false],
                                        ['18.00 - 19.00', false],
                                        ['19.00 - 20.00', true],
                                        ['20.00 - 21.00', true],
                                        ['21.00 - 22.00', true],
                                        ['22.00 - 23.00', false],
                                    ] as [$slot, $avail])
                                        <div class="rounded-control border px-3 py-2 text-center text-xs font-medium {{ $avail ? 'border-forest/25 bg-paper text-deep' : 'border-line bg-mist text-muted line-through' }}">
                                            {{ $slot }}
                                        </div>
                                    @endforeach
                                </div>
                                <p class="t-meta mt-3 text-xs">Slot di atas hanya contoh visual, belum terhubung ke jadwal langsung.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Sticky Booking Sidebar --}}
                <aside class="rounded-panel border border-line bg-white p-6 lg:sticky lg:top-24" data-booking-panel>
                    <p class="t-eyebrow">{{ $isGym ? 'Ringkasan Akses Gym' : 'Ringkasan Pemesanan' }}</p>
                    <p class="font-display mt-2 text-2xl font-semibold text-deep">
                        Rp{{ number_format($venue['price'], 0, ',', '.') }}<span class="text-sm font-normal text-muted"> / {{ $venue['price_unit'] }}</span>
                    </p>
                    <p class="t-meta mt-1">Jam operasional: {{ $venue['hours'] }}</p>

                    <form data-demo-form class="mt-6 space-y-4">
                        <x-ui.field name="booking_date" label="{{ $isGym ? 'Tanggal mulai aktif' : 'Tanggal bermain' }}" type="date" required />

                        @if ($isGym)
                            <div>
                                <label for="gym_plan" class="mb-1.5 block text-sm font-medium text-ink">Pilih paket</label>
                                <select id="gym_plan" class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink focus:border-forest">
                                    @foreach ($venue['gym_packages'] as $pkg)
                                        <option>{{ $pkg['name'] }} — Rp{{ number_format($pkg['price'], 0, ',', '.') }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div>
                                <label for="court_select" class="mb-1.5 block text-sm font-medium text-ink">Lapangan</label>
                                <select id="court_select" class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink focus:border-forest">
                                    @foreach ($venue['courts'] as $court)
                                        <option>{{ $court['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="slot_select" class="mb-1.5 block text-sm font-medium text-ink">Jam main (contoh)</label>
                                <select id="slot_select" class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink focus:border-forest">
                                    <option>19.00 - 20.00 WIB (1 jam)</option>
                                    <option>19.00 - 21.00 WIB (2 jam)</option>
                                    <option>20.00 - 21.00 WIB (1 jam)</option>
                                </select>
                            </div>
                        @endif

                        <div data-demo-error hidden>
                            <x-ui.alert tone="danger">Pilih tanggal terlebih dahulu sebelum melanjutkan.</x-ui.alert>
                        </div>
                        <div data-demo-feedback hidden>
                            <x-ui.alert tone="success" title="Pratinjau pemesanan">
                                Alur checkout &amp; pembayaran manual akan aktif pada tahap backend. Lihat <a href="{{ url('/customer/bookings/SS-20261212-0603') }}" class="font-semibold underline">contoh detail booking</a>.
                            </x-ui.alert>
                        </div>

                        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
                            {{ $isGym ? 'Lanjutkan Pilih Paket' : 'Pesan Lapangan Sekarang' }}
                        </x-ui.button>
                        <x-ui.button href="{{ url('/cara-kerja') }}" variant="ghost" size="sm" class="w-full">
                            Pelajari cara pembayaran manual
                        </x-ui.button>
                    </form>
                </aside>
            </div>

            {{-- Related Venues --}}
            @if (count($related))
                <div class="mt-16 border-t border-line pt-12">
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="t-title">Venue Lainnya yang Mungkin Cocok</h2>
                        <a href="{{ url('/venues') }}" class="text-sm font-semibold text-forest hover:text-deep">Lihat semua &rarr;</a>
                    </div>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($related as $rel)
                            <x-home.venue-card :venue="$rel" :sports="$sports" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
