@extends('layouts.admin')

@section('title', 'Semua Booking')
@section('page_title', 'Semua Pemesanan Platform')
@section('page_subtitle', 'Pantau seluruh transaksi pemesanan lapangan dan akses gym lintas mitra.')

@section('content')
    <div data-filter-root class="space-y-5">
        <div class="flex flex-col gap-3 rounded-panel border border-line bg-white p-4 md:flex-row md:items-center md:justify-between">
            <div class="relative flex-1 max-w-sm">
                <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                <input type="search" data-filter-search placeholder="Cari kode booking, pelanggan, atau venue..."
                       class="h-10 w-full rounded-control border border-line bg-paper pr-3 pl-9 text-sm">
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach (['semua' => 'Semua', 'confirmed' => 'Terkonfirmasi', 'waiting_verification' => 'Menunggu Verifikasi', 'waiting_payment' => 'Menunggu Bayar', 'cancelled' => 'Dibatalkan'] as $st => $label)
                    <button type="button" data-filter-chip="{{ $st }}" aria-pressed="{{ $st === 'semua' ? 'true' : 'false' }}"
                            class="h-8 rounded-full border border-line px-3 text-xs font-medium text-ink data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <p class="t-meta text-xs" data-filter-count></p>

        <div class="overflow-x-auto rounded-panel border border-line bg-white">
            <table class="w-full min-w-[48rem] text-left text-sm">
                <thead class="border-b border-line bg-mist/50 text-xs text-muted uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kode Booking</th>
                        <th class="px-5 py-3.5 font-semibold">Pelanggan</th>
                        <th class="px-5 py-3.5 font-semibold">Venue &amp; Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-5 py-3.5 font-semibold">Nominal</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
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
                        <tr data-filter-row data-status="{{ $b['status'] }}" data-search="{{ $b['code'] }} {{ $b['venue'] }} {{ $sp['name'] }}">
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-deep">{{ $b['code'] }}</td>
                            <td class="px-5 py-4 font-medium text-ink">Raka Pratama</td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-deep">{{ $b['venue'] }}</p>
                                <p class="text-xs text-muted">{{ $sp['name'] }} · {{ $b['court'] }}</p>
                            </td>
                            <td class="px-5 py-4 text-muted">{{ $b['date'] }}</td>
                            <td class="px-5 py-4 font-display font-semibold text-deep">Rp{{ number_format($b['total'], 0, ',', '.') }}</td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$tone">{{ $b['status_label'] }}</x-ui.badge></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div data-filter-empty hidden>
            <x-ui.empty-state title="Tidak ada booking yang cocok" description="Ubah filter status atau kata kunci." />
        </div>
    </div>
@endsection
