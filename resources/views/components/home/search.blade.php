{{-- Search bar overlaps the hero edge to tie the two sections together. Frontend-only: filters the sample venues below. --}}
<section aria-labelledby="judul-pencarian" class="relative z-10 -mt-14 sm:-mt-16">
    <div class="page-container">
        <form data-search-form action="#lapangan" novalidate
              class="grid gap-4 rounded-panel border border-line bg-white p-4 shadow-[0_10px_30px_-18px_rgba(20,37,31,0.45)] sm:grid-cols-2 sm:p-5 md:grid-cols-3 lg:grid-cols-[1.2fr_1fr_1fr_auto] lg:items-end">
            <h2 id="judul-pencarian" class="sr-only">Cari lapangan</h2>

            <div>
                <label for="cari-lokasi" class="mb-1.5 flex items-center gap-1.5 text-xs font-semibold tracking-wide text-muted uppercase">
                    <x-ui.icon name="pin" size="size-4" /> Wilayah Banyuwangi
                </label>
                <select id="cari-lokasi" name="lokasi" class="h-12 w-full rounded-control border border-line bg-paper px-3.5 text-base text-ink focus:border-forest">
                    <option value="semua">Semua Wilayah Banyuwangi</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="cari-olahraga" class="mb-1.5 flex items-center gap-1.5 text-xs font-semibold tracking-wide text-muted uppercase">
                    <x-ui.icon name="futsal" size="size-4" /> Jenis olahraga
                </label>
                <select id="cari-olahraga" name="olahraga" class="h-12 w-full rounded-control border border-line bg-paper px-3.5 text-base text-ink focus:border-forest">
                    <option value="semua">Semua olahraga</option>
                    @foreach ($sports as $key => $sport)
                        <option value="{{ $key }}">{{ $sport['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2 md:col-span-1">
                <label for="cari-tanggal" class="mb-1.5 flex items-center gap-1.5 text-xs font-semibold tracking-wide text-muted uppercase">
                    <x-ui.icon name="calendar" size="size-4" /> Tanggal bermain
                </label>
                <input id="cari-tanggal" name="tanggal" type="date" class="h-12 w-full rounded-control border border-line bg-paper px-3.5 text-base text-ink focus:border-forest">
            </div>

            <x-ui.button type="submit" variant="primary" size="lg" class="w-full sm:col-span-2 md:col-span-3 lg:col-span-1 lg:w-auto">
                <x-ui.icon name="search" /> Cari Lapangan
            </x-ui.button>
        </form>
        <p class="t-meta mt-3 px-1">Pencarian ini memfilter daftar venue contoh di bawah. Ketersediaan jadwal belum aktif.</p>
    </div>
</section>
