<section id="lapangan" class="page-section scroll-mt-16 border-t border-line bg-mist/60">
    <div class="page-container">
        <div data-reveal class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <x-ui.section-heading eyebrow="Venue pilihan" title="Lapangan Pilihan untuk Permainanmu"
                description="Beberapa venue contoh dengan informasi harga dan fasilitas yang jelas." />

            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter olahraga">
                @foreach (['semua' => 'Semua', 'futsal' => 'Futsal', 'mini-soccer' => 'Mini Soccer', 'badminton' => 'Badminton', 'basket' => 'Basket', 'gym' => 'Gym'] as $key => $label)
                    <button type="button" data-venue-tab data-filter="{{ $key }}" aria-pressed="{{ $key === 'semua' ? 'true' : 'false' }}"
                            class="h-10 rounded-full border border-deep/20 px-4 text-sm font-medium text-deep transition-colors hover:border-deep data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <p class="t-meta mt-8" data-venue-status aria-live="polite"></p>

        <div data-reveal-stagger class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            @foreach ($venues as $venue)
                <x-home.venue-card :venue="$venue" :sports="$sports" />
            @endforeach
        </div>

        <div data-venue-empty hidden class="mt-4 rounded-panel border border-dashed border-line bg-paper p-10 text-center">
            <p class="t-heading">Belum ada venue contoh yang cocok</p>
            <p class="t-meta mt-2">Coba ubah wilayah Banyuwangi atau jenis olahraga.</p>
            <x-ui.button type="button" variant="outline" size="sm" class="mt-5" data-venue-reset>Tampilkan semua</x-ui.button>
        </div>

        <p class="t-meta mt-8">Data venue, harga, dan lokasi di atas adalah contoh untuk tampilan, bukan listing atau ketersediaan nyata.</p>
    </div>
</section>
