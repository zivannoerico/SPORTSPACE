@extends('layouts.customer')

@section('title', 'Booking Saya')
@section('page_title', 'Booking Saya')
@section('page_subtitle', 'Riwayat dan status seluruh pemesanan lapangan maupun akses gym.')

@section('header_actions')
    <x-ui.button href="{{ url('/venues') }}" variant="primary" size="sm">Booking Baru</x-ui.button>
@endsection

@section('content')
    <div data-filter-root class="space-y-5">
        {{-- Controls --}}
        <div class="rounded-panel border border-line bg-white p-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div class="relative flex-1 max-w-sm">
                    <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                    <input type="search" data-filter-search placeholder="Cari kode booking atau nama venue..."
                           class="h-10 w-full rounded-control border border-line bg-paper pr-3 pl-9 text-sm text-ink focus:border-forest">
                </div>

                <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter status booking">
                    @foreach ([
                        'semua' => 'Semua',
                        'confirmed' => 'Terkonfirmasi',
                        'waiting_verification' => 'Menunggu Verifikasi',
                        'waiting_payment' => 'Menunggu Pembayaran',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ] as $st => $label)
                        <button type="button" data-filter-chip="{{ $st }}" aria-pressed="{{ $st === 'semua' ? 'true' : 'false' }}"
                                class="h-8 rounded-full border border-line px-3 text-xs font-medium text-ink transition-colors hover:border-deep data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <p class="t-meta text-xs" data-filter-count></p>

        {{-- Booking List --}}
        <div class="space-y-3">
            @foreach ($bookings as $b)
                @php
                    $sp = $sports[$b['sport']];
                    $tone = match($b['status']) {
                        'confirmed' => 'success',
                        'waiting_verification' => 'warning',
                        'waiting_payment' => 'info',
                        'cancelled' => 'danger',
                        default => 'neutral',
                    };
                @endphp
                <article data-filter-row data-status="{{ $b['status'] }}" data-search="{{ $b['code'] }} {{ $b['venue'] }} {{ $b['court'] }} {{ $sp['name'] }}"
                         class="flex flex-col justify-between gap-4 rounded-panel border border-line bg-white p-5 transition-colors hover:border-forest/40 md:flex-row md:items-center">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset($b['image']) }}" alt="{{ $b['venue'] }}" class="size-16 shrink-0 rounded-control object-cover">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-muted">{{ $b['code'] }}</span>
                                <x-ui.badge tone="neutral"><x-ui.icon :name="$sp['icon']" size="size-3.5" /> {{ $sp['name'] }}</x-ui.badge>
                                <x-ui.badge :tone="$tone">{{ $b['status_label'] }}</x-ui.badge>
                            </div>
                            <h2 class="t-heading mt-1.5">{{ $b['venue'] }}</h2>
                            <p class="t-meta text-xs mt-1">{{ $b['court'] }} · {{ $b['location'] }}</p>
                            <p class="mt-1.5 flex items-center gap-3 text-xs font-medium text-ink">
                                <span class="inline-flex items-center gap-1"><x-ui.icon name="calendar" size="size-3.5" class="text-forest" /> {{ $b['date'] }}</span>
                                <span class="inline-flex items-center gap-1"><x-ui.icon name="clock" size="size-3.5" class="text-forest" /> {{ $b['time'] }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 border-t border-line pt-4 md:flex-col md:items-end md:border-t-0 md:pt-0">
                        <div class="md:text-right">
                            <p class="text-xs text-muted">Total pembayaran</p>
                            <p class="font-display text-lg font-semibold text-deep">Rp{{ number_format($b['total'], 0, ',', '.') }}</p>
                        </div>
                        <x-ui.button href="{{ url('/customer/bookings/' . $b['code']) }}" variant="outline" size="sm">
                            Lihat Detail
                        </x-ui.button>
                    </div>
                </article>
            @endforeach
        </div>

        <div data-filter-empty @if(count($bookings) > 0) hidden @endif>
            <x-ui.empty-state title="Tidak ada booking pada status ini" description="Coba pilih tab status lain atau buat reservasi baru." />
        </div>

        @if (isset($paginator))
            <x-ui.pagination :paginator="$paginator" />
        @endif
    </div>
@endsection
