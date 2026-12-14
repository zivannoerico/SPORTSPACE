@extends('layouts.partner')

@section('title', 'Kelola Pemesanan')
@section('page_title', 'Daftar Pemesanan')
@section('page_subtitle', 'Pantau pesanan pelanggan dan status verifikasi pembayaran untuk venue milikmu.')

@section('content')
    @php
        $f = $filters ?? ['venue_id' => '', 'status' => 'semua', 'q' => ''];
    @endphp

    <div class="space-y-5">
        <form method="GET" action="{{ route('partner.bookings') }}" class="rounded-panel border border-line bg-white p-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div class="flex flex-1 flex-wrap gap-3">
                    <div class="relative flex-1 min-w-[14rem] max-w-sm">
                        <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                        <input type="search" name="q" value="{{ $f['q'] }}" placeholder="Cari kode booking atau pelanggan..."
                               class="h-10 w-full rounded-control border border-line bg-paper pr-3 pl-9 text-sm">
                    </div>

                    <select name="venue_id" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
                        <option value="">Semua Venue</option>
                        @foreach ($venues ?? [] as $v)
                            <option value="{{ $v->id }}" @selected((string) $f['venue_id'] === (string) $v->id)>{{ $v->name }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
                        @foreach ([
                            'semua' => 'Semua Status',
                            'confirmed' => 'Terkonfirmasi',
                            'pending_verification' => 'Menunggu Verifikasi',
                            'pending_payment' => 'Menunggu Pembayaran',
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
                    <a href="{{ route('partner.bookings') }}" class="text-xs font-medium text-forest hover:underline">Reset</a>
                </div>
            </div>
        </form>

        <div class="overflow-x-auto rounded-panel border border-line bg-white">
            <table class="w-full min-w-[46rem] text-left text-sm">
                <thead class="border-b border-line bg-mist/50 text-xs text-muted uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kode &amp; Pelanggan</th>
                        <th class="px-5 py-3.5 font-semibold">Venue &amp; Fasilitas</th>
                        <th class="px-5 py-3.5 font-semibold">Jadwal</th>
                        <th class="px-5 py-3.5 font-semibold">Total</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($bookings ?? [] as $b)
                        @php
                            $tone = match($b['status']) {
                                'confirmed' => 'success',
                                'waiting_verification' => 'warning',
                                'waiting_payment' => 'info',
                                'rejected', 'cancelled' => 'danger',
                                default => 'neutral',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-deep">{{ $b['customer'] }}</p>
                                <p class="font-mono text-xs text-muted">{{ $b['code'] }}</p>
                            </td>
                            <td class="px-5 py-4 text-ink">{{ $b['venue'] }} · {{ $b['court'] }}</td>
                            <td class="px-5 py-4 text-muted">{{ $b['date'] }} · {{ $b['time'] }}</td>
                            <td class="px-5 py-4 font-display font-semibold text-deep">Rp{{ number_format($b['total'], 0, ',', '.') }}</td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$tone">{{ $b['status_label'] }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-muted">Belum ada pemesanan yang cocok dengan filter.</td>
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
