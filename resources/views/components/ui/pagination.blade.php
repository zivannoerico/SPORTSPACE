@props(['current' => 1, 'total' => 3, 'paginator' => null])

@if ($paginator)
    @if ($paginator->hasPages())
        <nav aria-label="Navigasi halaman" class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-line pt-6 sm:flex-row">
            <p class="t-meta" data-pagination-info>
                Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }} ({{ $paginator->total() }} venue)
            </p>
            <div class="flex items-center gap-1.5">
                @if ($paginator->onFirstPage())
                    <span class="inline-flex h-9 items-center gap-1 rounded-control border border-line bg-white px-3 text-sm font-medium text-ink opacity-40">
                        <x-ui.icon name="chevron-left" size="size-4" /> Sebelumnya
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex h-9 items-center gap-1 rounded-control border border-line bg-white px-3 text-sm font-medium text-ink transition-colors hover:border-deep">
                        <x-ui.icon name="chevron-left" size="size-4" /> Sebelumnya
                    </a>
                @endif

                @for ($p = 1; $p <= $paginator->lastPage(); $p++)
                    <a href="{{ $paginator->url($p) }}"
                       class="grid size-9 place-items-center rounded-control text-sm font-semibold transition-colors {{ $p === $paginator->currentPage() ? 'bg-deep text-paper' : 'border border-line bg-white text-ink hover:border-deep' }}">
                        {{ $p }}
                    </a>
                @endfor

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex h-9 items-center gap-1 rounded-control border border-line bg-white px-3 text-sm font-medium text-ink transition-colors hover:border-deep">
                        Berikutnya <x-ui.icon name="chevron-right" size="size-4" />
                    </a>
                @else
                    <span class="inline-flex h-9 items-center gap-1 rounded-control border border-line bg-white px-3 text-sm font-medium text-ink opacity-40">
                        Berikutnya <x-ui.icon name="chevron-right" size="size-4" />
                    </span>
                @endif
            </div>
        </nav>
    @endif
@else
    <nav aria-label="Navigasi halaman" class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-line pt-6 sm:flex-row">
        <p class="t-meta" data-pagination-info>Halaman {{ $current }} dari {{ $total }} (contoh navigasi)</p>
        <div class="flex items-center gap-1.5">
            <button type="button" data-page-prev class="inline-flex h-9 items-center gap-1 rounded-control border border-line bg-white px-3 text-sm font-medium text-ink transition-colors hover:border-deep disabled:opacity-40" @if($current <= 1) disabled @endif>
                <x-ui.icon name="chevron-left" size="size-4" /> Sebelumnya
            </button>
            @for ($p = 1; $p <= $total; $p++)
                <button type="button" data-page-num="{{ $p }}"
                        class="grid size-9 place-items-center rounded-control text-sm font-semibold transition-colors {{ $p === $current ? 'bg-deep text-paper' : 'border border-line bg-white text-ink hover:border-deep' }}">
                    {{ $p }}
                </button>
            @endfor
            <button type="button" data-page-next class="inline-flex h-9 items-center gap-1 rounded-control border border-line bg-white px-3 text-sm font-medium text-ink transition-colors hover:border-deep disabled:opacity-40" @if($current >= $total) disabled @endif>
                Berikutnya <x-ui.icon name="chevron-right" size="size-4" />
            </button>
        </div>
    </nav>
@endif
