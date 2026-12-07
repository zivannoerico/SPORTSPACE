{{-- Partner CTA: forest surface with photography, visually distinct from the light sections. --}}
<section id="mitra" class="scroll-mt-16 bg-forest text-paper">
    <div data-reveal class="page-container grid items-center gap-10 py-16 sm:py-20 lg:grid-cols-2 lg:gap-16">
        <x-ui.photo src="images/venues/basketball.jpg" sport="basket" alt="Lapangan basket indoor dengan lantai kayu"
            class="order-last !rounded-[0.5rem] lg:order-first" ratio="aspect-[4/3]" />

        <div class="max-w-xl">
            <p class="t-eyebrow !text-sport">Untuk mitra</p>
            <h2 class="t-title mt-3 !text-paper">Kelola Venue Olahragamu Bersama SportSpace.</h2>
            <p class="mt-5 text-base leading-relaxed text-paper/80 sm:text-lg">
                Perkenalkan fasilitasmu kepada lebih banyak pemain dan kelola venue lewat satu platform.
            </p>

            <ul class="mt-7 space-y-3 text-sm sm:text-base">
                @foreach (['Tampilkan lapangan, fasilitas, dan harga venue', 'Jangkau pemain dari seluruh wilayah Kabupaten Banyuwangi', 'Kelola informasi venue dari satu tempat'] as $point)
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-sport text-deep"><x-ui.icon name="check" size="size-3.5" /></span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-9">
                <x-ui.button href="{{ url('/mitra') }}" variant="accent" size="lg">Gabung Sebagai Mitra <x-ui.icon name="arrow-up-right" /></x-ui.button>
            </div>
        </div>
    </div>
</section>
