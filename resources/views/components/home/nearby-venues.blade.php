@props(['venues', 'sports', 'cities', 'areaCoords'])

<section id="lapangan"
         data-nearby-section
         data-area-coords='@json($areaCoords)'
         class="page-section scroll-mt-16 border-t border-line bg-mist/60">
    <div class="page-container">
        {{-- Top Section Heading --}}
        <div data-reveal class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <x-ui.section-heading
                eyebrow="Rekomendasi terdekat"
                title="Lapangan Terdekat dari Lokasimu"
                description="Temukan venue olahraga terbaik di sekitar lokasimu dan mulai permainan tanpa harus bepergian jauh." />

            <a href="{{ url('/venues') }}" class="group inline-flex items-center gap-1.5 self-start text-sm font-semibold text-forest transition-colors hover:text-deep lg:self-auto">
                Lihat Semua Venue <x-ui.icon name="arrow-right" size="size-4" class="transition-transform duration-200 group-hover:translate-x-1" />
            </a>
        </div>

        {{-- Location Detection & Manual Selection Bar --}}
        <div data-reveal class="mt-7 rounded-panel border border-line bg-white p-4 sm:p-5">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="flex items-start gap-3.5">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-deep text-sport">
                        <x-ui.icon name="pin" size="size-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-xs font-semibold tracking-wider text-muted uppercase">Lokasi Acuan (Banyuwangi)</p>
                            <span data-geo-badge class="inline-flex items-center rounded-full bg-mist px-2.5 py-0.5 text-[11px] font-semibold text-forest">
                                Lokasi default
                            </span>
                        </div>
                        <p data-geo-current class="font-display mt-0.5 text-lg font-semibold text-deep">
                            Banyuwangi Kota, Kabupaten Banyuwangi
                        </p>
                        <p data-geo-message class="mt-0.5 text-xs text-muted" aria-live="polite">
                            Aktifkan lokasi browser atau pilih kecamatan di Banyuwangi untuk mengurutkan jarak terdekat.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center lg:shrink-0">
                    <button type="button"
                            data-geo-detect
                            class="inline-flex h-10 items-center justify-center gap-2 rounded-control bg-deep px-4 text-sm font-semibold text-paper transition-all duration-200 hover:bg-forest active:scale-[0.985] focus-visible:outline-forest disabled:opacity-60">
                        <span data-geo-spinner hidden class="size-4 animate-spin rounded-full border-2 border-sport border-t-transparent" aria-hidden="true"></span>
                        <x-ui.icon name="pin" size="size-4" class="text-sport" data-geo-icon />
                        <span data-geo-btn-label>Gunakan Lokasiku</span>
                    </button>

                    <div class="flex items-center gap-2">
                        <label for="nearby-area-select" class="sr-only">Pilih wilayah Banyuwangi secara manual</label>
                        <select id="nearby-area-select"
                                data-geo-area
                                class="h-10 w-full rounded-control border border-line bg-paper px-3 text-sm font-medium text-ink transition-[border-color,box-shadow] duration-150 hover:border-forest/50 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none sm:w-52">
                            @foreach ($cities as $area)
                                <option value="{{ $area }}" @selected($area === 'Banyuwangi Kota')>{{ $area }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Sport Filter Pills --}}
            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4" role="group" aria-label="Filter olahraga terdekat">
                @foreach (['semua' => 'Semua', 'futsal' => 'Futsal', 'mini-soccer' => 'Mini Soccer', 'badminton' => 'Badminton', 'basket' => 'Basket', 'gym' => 'Gym'] as $key => $label)
                    <button type="button" data-venue-tab data-filter="{{ $key }}" aria-pressed="{{ $key === 'semua' ? 'true' : 'false' }}"
                            class="h-9 rounded-full border border-deep/20 px-4 text-sm font-medium text-deep transition-colors hover:border-deep data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <p class="t-meta mt-6" data-venue-status aria-live="polite"></p>

        {{-- Nearby Venue Cards Grid (Sorted Nearest to Farthest by JS) --}}
        <div data-nearby-grid data-reveal-stagger class="mt-4 grid gap-5 transition-opacity duration-200 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            @foreach ($venues as $venue)
                <x-home.venue-card :venue="$venue" :sports="$sports" :show-distance="true" />
            @endforeach
        </div>

        <div data-venue-empty hidden class="mt-4 rounded-panel border border-dashed border-line bg-paper p-10 text-center">
            <p class="t-heading">Belum ada venue contoh pada filter ini</p>
            <p class="t-meta mt-2">Coba pilih kategori olahraga lain atau tampilkan semua venue terdekat di Banyuwangi.</p>
            <x-ui.button type="button" variant="outline" size="sm" class="mt-5" data-venue-reset>Tampilkan semua</x-ui.button>
        </div>

        <p class="t-meta mt-8 text-xs">
            Perkiraan jarak dihitung di browser menggunakan koordinat contoh wilayah Kabupaten Banyuwangi (data simulasi frontend, bukan verifikasi lokasi usaha nyata).
        </p>
    </div>
</section>
