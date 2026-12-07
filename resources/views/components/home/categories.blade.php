{{-- Sports categories: 5 sports in an asymmetric bento-free editorial grid (featured first + 4 clean tiles). --}}
<section id="olahraga" class="page-section scroll-mt-16">
    <div class="page-container">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <x-ui.section-heading
                eyebrow="Kategori olahraga"
                title="Pilih olahraga yang ingin kamu mainkan"
                description="Dari lapangan per jam hingga akses gym harian dan membership." />
            <a href="{{ url('/venues') }}" class="text-sm font-semibold text-forest hover:text-deep">Lihat semua venue &rarr;</a>
        </div>

        <div class="mt-10 grid gap-4 md:grid-cols-6 lg:gap-5">
            @foreach ($sports as $key => $sport)
                <a href="{{ url('/venues?sport=' . $key) }}"
                   class="group relative isolate flex min-h-60 flex-col justify-end overflow-hidden rounded-panel bg-deep p-6 text-paper focus-visible:outline-forest {{ $loop->index < 2 ? 'md:col-span-3 md:min-h-72' : 'md:col-span-2 md:min-h-64' }}">
                    <x-ui.photo :src="$sport['image']" :sport="$key" :alt="$sport['alt']"
                        class="!absolute inset-0 -z-10 !rounded-none transition-transform duration-500 ease-out group-hover:scale-105" ratio="" />
                    <span class="absolute inset-0 -z-10 bg-gradient-to-t from-deep/90 via-deep/35 to-transparent"></span>

                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <x-ui.icon :name="$sport['icon']" size="size-6" class="mb-3 text-sport" />
                            <h3 class="font-display text-2xl font-semibold !text-paper">{{ $sport['name'] }}</h3>
                            <p class="mt-1.5 max-w-xs text-sm leading-relaxed text-paper/80">{{ $sport['description'] }}</p>
                        </div>
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-paper/15 text-paper transition-colors group-hover:bg-sport group-hover:text-deep">
                            <x-ui.icon name="arrow-up-right" size="size-4" />
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
