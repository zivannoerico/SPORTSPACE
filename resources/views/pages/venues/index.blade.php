@extends('layouts.public')

@section('title', 'Jelajahi Lapangan & Gym Banyuwangi')
@section('description', 'Temukan dan bandingkan venue futsal, mini soccer, badminton, basket, dan gym di seluruh wilayah Kabupaten Banyuwangi melalui SportSpace.')

@section('content')
    <section class="border-b border-line bg-deep text-paper">
        <div class="page-container py-12 sm:py-16">
            <p class="t-eyebrow !text-sport">Direktori venue · Kabupaten Banyuwangi</p>
            <h1 class="t-display mt-3 max-w-3xl !text-paper">Jelajahi Lapangan &amp; Fasilitas Olahraga di Banyuwangi</h1>
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-paper/75 sm:text-lg">
                Bandingkan venue futsal, mini soccer, badminton, basket, hingga pusat kebugaran di berbagai kecamatan Kabupaten Banyuwangi.
            </p>
        </div>
    </section>

    <section class="page-section pt-8 sm:pt-12" data-catalog>
        <div class="page-container">
            {{-- Filter & Search Bar --}}
            <div class="rounded-panel border border-line bg-white p-4 sm:p-5">
                <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
                    <div>
                        <label for="cat-search" class="mb-1.5 block text-xs font-semibold tracking-wide text-muted uppercase">Cari venue atau area</label>
                        <div class="relative">
                            <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-muted" />
                            <input id="cat-search" data-cat-search type="search" placeholder="Nama venue atau kecamatan di Banyuwangi..."
                                   class="h-11 w-full rounded-control border border-line bg-paper pr-3.5 pl-10 text-sm text-ink placeholder:text-muted/70 focus:border-forest">
                        </div>
                    </div>

                    <div>
                        <label for="cat-city" class="mb-1.5 block text-xs font-semibold tracking-wide text-muted uppercase">Wilayah Banyuwangi</label>
                        <select id="cat-city" data-cat-city class="h-11 w-full rounded-control border border-line bg-paper px-3 text-sm text-ink focus:border-forest">
                            <option value="semua">Semua Wilayah Banyuwangi</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="cat-price" class="mb-1.5 block text-xs font-semibold tracking-wide text-muted uppercase">Rentang harga</label>
                        <select id="cat-price" data-cat-price class="h-11 w-full rounded-control border border-line bg-paper px-3 text-sm text-ink focus:border-forest">
                            <option value="semua">Semua harga</option>
                            <option value="under100">Di bawah Rp100.000</option>
                            <option value="100to200">Rp100.000 - Rp200.000</option>
                            <option value="over200">Di atas Rp200.000</option>
                        </select>
                    </div>

                    <div>
                        <label for="cat-sort" class="mb-1.5 block text-xs font-semibold tracking-wide text-muted uppercase">Urutkan</label>
                        <select id="cat-sort" data-cat-sort class="h-11 w-full rounded-control border border-line bg-paper px-3 text-sm text-ink focus:border-forest">
                            <option value="rekomendasi">Rekomendasi</option>
                            <option value="termurah">Harga terendah</option>
                            <option value="termahal">Harga tertinggi</option>
                            <option value="rating">Rating tertinggi</option>
                        </select>
                    </div>
                </div>

                {{-- 5 Sport Category Chips --}}
                <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4" role="group" aria-label="Filter kategori olahraga">
                    <button type="button" data-cat-sport="semua" aria-pressed="true"
                            class="inline-flex h-9 items-center gap-1.5 rounded-full border border-deep/20 px-4 text-sm font-medium text-deep transition-colors hover:border-deep data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                        Semua Olahraga
                    </button>
                    @foreach ($sports as $key => $sport)
                        <button type="button" data-cat-sport="{{ $key }}" aria-pressed="false"
                                class="inline-flex h-9 items-center gap-1.5 rounded-full border border-deep/20 px-4 text-sm font-medium text-deep transition-colors hover:border-deep data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                            <x-ui.icon :name="$sport['icon']" size="size-4" /> {{ $sport['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <p class="t-meta" data-cat-status aria-live="polite"></p>
                <p class="t-meta text-xs">Data contoh untuk pratinjau katalog — gym menggunakan skema akses harian/membership.</p>
            </div>

            {{-- Listing Grid --}}
            <div data-cat-grid class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                @foreach ($venues as $venue)
                    @php
                        $sp = $sports[$venue['sport']];
                        $isGym = $venue['sport'] === 'gym';
                    @endphp
                    <article data-cat-item
                             data-name="{{ $venue['name'] }}"
                             data-location="{{ $venue['location'] }}"
                             data-sport="{{ $venue['sport'] }}"
                             data-city="{{ $venue['city'] }}"
                             data-price="{{ $venue['price'] }}"
                             data-rating="{{ $venue['rating'] }}"
                             class="group flex flex-col overflow-hidden rounded-panel border border-line bg-white transition-[border-color,box-shadow,transform] duration-200 hover:-translate-y-0.5 hover:border-forest/40 hover:shadow-[0_12px_28px_-16px_rgba(20,37,31,0.4)]">
                        <a href="{{ url('/venues/' . $venue['slug']) }}" class="relative block overflow-hidden">
                            <x-ui.photo :src="$venue['image']" :sport="$venue['sport']" :alt="$venue['alt']" class="!rounded-none transition-transform duration-500 group-hover:scale-[1.03]" ratio="aspect-[16/10]" />
                            <x-ui.badge tone="accent" class="absolute top-3 left-3">
                                <x-ui.icon :name="$sp['icon']" size="size-3.5" /> {{ $sp['name'] }}
                            </x-ui.badge>
                            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-deep/85 px-2.5 py-1 text-xs font-semibold text-paper">
                                <x-ui.icon name="star" size="size-3.5" class="text-sport" /> {{ number_format($venue['rating'], 1) }}
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="t-heading">
                                    <a href="{{ url('/venues/' . $venue['slug']) }}" class="transition-colors hover:text-forest">{{ $venue['name'] }}</a>
                                </h2>
                            </div>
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
                                    <p class="t-meta text-xs">{{ $isGym ? 'Akses mulai dari' : 'Mulai dari' }}</p>
                                    <p class="font-display text-lg font-semibold text-deep">
                                        Rp{{ number_format($venue['price'], 0, ',', '.') }}<span class="text-sm font-normal text-muted"> / {{ $venue['price_unit'] }}</span>
                                    </p>
                                </div>
                                <a href="{{ url('/venues/' . $venue['slug']) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest transition-colors hover:text-deep">
                                    Lihat detail <x-ui.icon name="arrow-right" size="size-4" class="transition-transform group-hover:translate-x-0.5" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Empty State --}}
            <div data-cat-empty hidden class="mt-6">
                <x-ui.empty-state title="Tidak ada venue yang cocok" description="Coba ubah kata kunci pencarian, wilayah Banyuwangi, atau rentang harga yang dipilih.">
                    <x-ui.button type="button" variant="outline" size="sm" data-cat-reset>Reset semua filter</x-ui.button>
                </x-ui.empty-state>
            </div>

            {{-- Pagination UI --}}
            <x-ui.pagination :current="1" :total="3" />
        </div>
    </section>
@endsection
