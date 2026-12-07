@extends('layouts.partner')

@section('title', 'Kelola Pemesanan')
@section('page_title', 'Daftar Pemesanan')
@section('page_subtitle', 'Pantau pesanan pelanggan dan status verifikasi pembayaran.')

@section('content')
    <div data-filter-root class="space-y-5">
        <div class="rounded-panel border border-line bg-white p-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div class="relative flex-1 max-w-sm">
                    <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                    <input type="search" data-filter-search placeholder="Cari kode booking atau pelanggan..."
                           class="h-10 w-full rounded-control border border-line bg-paper pr-3 pl-9 text-sm">
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach (['semua' => 'Semua', 'confirmed' => 'Terkonfirmasi', 'waiting_verification' => 'Menunggu Verifikasi', 'waiting_payment' => 'Belum Bayar'] as $st => $label)
                        <button type="button" data-filter-chip="{{ $st }}" aria-pressed="{{ $st === 'semua' ? 'true' : 'false' }}"
                                class="h-8 rounded-full border border-line px-3 text-xs font-medium text-ink data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <p class="t-meta text-xs" data-filter-count></p>

        <div class="overflow-x-auto rounded-panel border border-line bg-white">
            <table class="w-full min-w-[46rem] text-left text-sm">
                <thead class="border-b border-line bg-mist/50 text-xs text-muted uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kode &amp; Pelanggan</th>
                        <th class="px-5 py-3.5 font-semibold">Venue &amp; Fasilitas</th>
                        <th class="px-5 py-3.5 font-semibold">Jadwal</th>
                        <th class="px-5 py-3.5 font-semibold">Total</th>
                        <th class="px-5 py-3.5 font-semibold">Verifikasi</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ([
                        ['SS-20261209-0412', 'Raka Pratama', '0812-3456-7890', 'Arena Garuda · Lapangan A', '9 Des · 19.00-21.00', 305000, 'confirmed', 'Terverifikasi', 'success'],
                        ['SS-20261211-0518', 'Bima Saputra', '0813-9988-1122', 'Blambangan Park · Pitch 1', '11 Des · 20.00-21.00', 355000, 'waiting_verification', 'Menunggu Verifikasi', 'warning'],
                        ['SS-20261212-0603', 'Dina Kartika', '0856-7712-3344', 'Verve Gym · Daily Pass', '12 Des · Akses Harian', 87500, 'waiting_payment', 'Belum Bayar', 'info'],
                        ['SS-20261213-0620', 'Agung Nugroho', '0811-2233-4455', 'Arena Garuda · Lapangan B', '13 Des · 17.00-18.00', 170000, 'confirmed', 'Terverifikasi', 'success'],
                    ] as [$code, $cust, $phone, $fac, $sched, $tot, $st, $stLabel, $tone])
                        <tr data-filter-row data-status="{{ $st }}" data-search="{{ $code }} {{ $cust }} {{ $fac }}">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-deep">{{ $cust }}</p>
                                <p class="font-mono text-xs text-muted">{{ $code }} · {{ $phone }}</p>
                            </td>
                            <td class="px-5 py-4 text-ink">{{ $fac }}</td>
                            <td class="px-5 py-4 text-muted">{{ $sched }}</td>
                            <td class="px-5 py-4 font-display font-semibold text-deep">Rp{{ number_format($tot, 0, ',', '.') }}</td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$tone">{{ $stLabel }}</x-ui.badge></td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" data-modal-open="partner-booking-detail" class="text-xs font-semibold text-forest hover:text-deep">Detail</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div data-filter-empty hidden>
            <x-ui.empty-state title="Tidak ada pemesanan yang cocok" description="Ubah filter status atau kata kunci pencarian." />
        </div>
    </div>

    <x-ui.modal id="partner-booking-detail" title="Detail Pemesanan Pelanggan" size="md">
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="t-meta text-xs">Kode Booking</dt><dd class="font-mono font-semibold text-deep">SS-20261211-0518</dd></div>
            <div><dt class="t-meta text-xs">Pelanggan</dt><dd class="font-semibold text-deep">Bima Saputra (0813-9988-1122)</dd></div>
            <div><dt class="t-meta text-xs">Fasilitas</dt><dd class="text-ink">Blambangan Mini Soccer Park · Pitch 1</dd></div>
            <div><dt class="t-meta text-xs">Jadwal</dt><dd class="text-ink">Jumat, 11 Des 2026 · 20.00-21.00</dd></div>
            <div><dt class="t-meta text-xs">Total</dt><dd class="font-display font-semibold text-deep">Rp455.000</dd></div>
            <div><dt class="t-meta text-xs">Status Pembayaran</dt><dd><x-ui.badge tone="warning">Menunggu Verifikasi Admin</x-ui.badge></dd></div>
        </dl>
        <div class="mt-6 flex justify-end">
            <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Tutup</x-ui.button>
        </div>
    </x-ui.modal>
@endsection
