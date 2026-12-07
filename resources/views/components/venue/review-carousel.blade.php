@props([
    'reviews' => [],
    'rating' => 4.8,
    'sportName' => 'Olahraga',
])

@php($count = count($reviews))

@if ($count > 0)
    <section data-reveal data-review-carousel aria-label="Ulasan dan testimoni pemain" class="min-w-0 max-w-full border-t border-line pt-9">
        {{-- Header + Compact Rating Summary + Controls --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="t-heading">Ulasan &amp; Testimoni Pemain</h2>
                    <span class="inline-flex items-center gap-1 rounded-full bg-mist px-2.5 py-0.5 text-xs font-semibold text-deep">
                        <x-ui.icon name="star" size="size-3.5" class="text-forest" />
                        {{ number_format($rating, 1) }}
                        <span class="font-normal text-muted">· {{ $count }} ulasan contoh</span>
                    </span>
                </div>
                <p class="t-meta mt-1">Ringkasan pengalaman bermain untuk kategori {{ $sportName }} (data contoh simulasi).</p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto">
                <button type="button" data-review-prev aria-label="Ulasan sebelumnya"
                        class="grid size-9 place-items-center rounded-control border border-line bg-white text-deep transition-all duration-150 hover:border-forest hover:bg-mist active:scale-95 focus-visible:outline-forest">
                    <x-ui.icon name="chevron-left" size="size-4" />
                </button>
                <button type="button" data-review-next aria-label="Ulasan berikutnya"
                        class="grid size-9 place-items-center rounded-control border border-line bg-white text-deep transition-all duration-150 hover:border-forest hover:bg-mist active:scale-95 focus-visible:outline-forest">
                    <x-ui.icon name="chevron-right" size="size-4" />
                </button>
            </div>
        </div>

        {{-- Horizontal Sliding Viewport --}}
        <div class="mt-5 overflow-hidden rounded-panel" aria-roledescription="carousel">
            <div data-review-track class="flex items-stretch transition-transform duration-500 ease-out will-change-transform">
                @foreach ($reviews as $i => $review)
                    <article data-review-slide
                             aria-hidden="{{ $i === 0 ? 'false' : 'true' }}"
                             class="w-full shrink-0 px-0.5">
                        <div class="flex h-full min-h-[11.5rem] flex-col justify-between rounded-panel border border-line bg-white p-5 sm:p-6">
                            <div>
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-deep font-display text-sm font-semibold text-sport">
                                            {{ $review['initials'] }}
                                        </span>
                                        <div>
                                            <p class="font-display text-base font-semibold text-deep leading-tight">{{ $review['name'] }}</p>
                                            <p class="mt-0.5 text-xs text-muted">{{ $review['date'] }} · <span class="font-medium text-forest">{{ $review['category'] }}</span></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-0.5" aria-label="Rating {{ $review['rating'] }} dari 5">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <x-ui.icon name="star" size="size-4" class="{{ $s <= $review['rating'] ? 'text-forest fill-sport' : 'text-line' }}" />
                                        @endfor
                                    </div>
                                </div>

                                <p class="mt-4 text-sm leading-relaxed text-ink/90 sm:text-[15px]">
                                    “{{ $review['text'] }}”
                                </p>
                            </div>

                            <p class="mt-4 text-[11px] text-muted">Testimoni contoh untuk pratinjau tampilan — bukan ulasan pelanggan terverifikasi.</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Pagination Indicators --}}
        <div class="mt-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-1.5" role="group" aria-label="Indikator ulasan">
                @foreach ($reviews as $i => $review)
                    <button type="button"
                            data-review-dot="{{ $i }}"
                            data-active="{{ $i === 0 ? 'true' : 'false' }}"
                            aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                            aria-label="Tampilkan ulasan {{ $i + 1 }} oleh {{ $review['name'] }}"
                            class="group flex h-5 items-center px-0.5 focus-visible:outline-forest">
                        <span class="block h-1.5 w-4 rounded-full bg-line transition-all duration-300 group-hover:bg-forest/50 group-data-[active=true]:w-8 group-data-[active=true]:bg-deep"></span>
                    </button>
                @endforeach
            </div>

            <span data-review-counter class="text-xs font-medium text-muted tabular-nums">1 / {{ $count }}</span>
        </div>
    </section>
@endif
