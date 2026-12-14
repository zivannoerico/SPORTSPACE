@extends('layouts.admin')

@section('title', 'Semua Booking')
@section('page_title', 'Semua Pemesanan Platform')
@section('page_subtitle', 'Pantau seluruh transaksi pemesanan lapangan dan akses gym lintas mitra.')

@section('content')
    @php
        $f = $filters ?? ['status' => 'semua', 'q' => ''];
    @endphp

    <div class="space-y-5">
        <form method="GET" action="{{ route('admin.bookings') }}" class="flex flex-col gap-3 rounded-panel border border-line bg-white p-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-1 flex-wrap gap-3">
                <div class="relative flex-1 min-w-[14rem] max-w-sm">
                    <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                    <input type="search" name="q" value="{{ $f['q'] }}" placeholder="Cari kode booking, pelanggan, atau venue..."
                           class="h-10 w-full rounded-control border border-line bg-paper pr-3 pl-9 text-sm">
                </div>

                <select name="status" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
                    @foreach ([
                        'semua' => 'Semua Status',
                        'confirmed' => 'Terkonfirmasi',
                        'waiting_verification' => 'Menunggu Verifikasi',
                        'waiting_payment' => 'Menunggu Bayar',
                        'rejected' => 'Ditolak',
                        'expired' => 'Kedaluwarsa',
                        'cancelled' => 'Dibatalkan',
                    ] as $st => $label)
                        <option value="{{ $st }}" @selected($f['status'] === $st)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <x-ui.button type="submit" variant="primary" size="sm">Filter</x-ui.button>
                <a href="{{ route('admin.bookings') }}" class="text-xs font-medium text-forest hover:underline">Reset</a>
            </div>
        </form>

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
                    @forelse ($bookings ?? [] as $b)
                        @php
                            $sp = $sports[$b['sport']] ?? ['name' => ucfirst($b['sport'])];
                            $tone = match($b['status']) {
                                'confirmed' => 'success',
                                'waiting_verification' => 'warning',
                                'waiting_payment' => 'info',
                                'rejected', 'cancelled' => 'danger',
                                default => 'neutral',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-deep">{{ $b['code'] }}</td>
                            <td class="px-5 py-4 font-medium text-ink">{{ $b['customer'] }}</td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-deep">{{ $b['venue'] }}</p>
                                <p class="text-xs text-muted">{{ $sp['name'] }} · {{ $b['court'] }}</p>
                            </td>
                            <td class="px-5 py-4 text-muted">{{ $b['date'] }}</td>
                            <td class="px-5 py-4 font-display font-semibold text-deep">Rp{{ number_format($b['total'], 0, ',', '.') }}</td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$tone">{{ $b['status_label'] }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-muted">Tidak ada booking yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($paginator))
            <x-ui.pagination :paginator="$paginator" />
        @endif
    </div>
@endsection
