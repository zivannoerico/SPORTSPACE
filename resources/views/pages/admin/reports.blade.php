@extends('layouts.admin')

@section('title', 'Laporan Platform')
@section('page_title', 'Laporan & Performa Platform')
@section('page_subtitle', 'Statistik transaksi keseluruhan berdasarkan pembayaran yang telah diverifikasi.')

@section('content')
    @php
        $f = $filters ?? ['venue_id' => '', 'status' => 'semua', 'start_date' => '', 'end_date' => ''];
    @endphp

    <form method="GET" action="{{ route('admin.reports') }}" class="flex flex-wrap items-end justify-between gap-4 rounded-panel border border-line bg-white p-4">
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label for="adm_venue" class="mb-1 block text-xs font-semibold text-muted uppercase">Venue</label>
                <select id="adm_venue" name="venue_id" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
                    <option value="">Semua Venue</option>
                    @foreach ($venues ?? [] as $v)
                        <option value="{{ $v->id }}" @selected((string) $f['venue_id'] === (string) $v->id)>{{ $v->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="adm_from" class="mb-1 block text-xs font-semibold text-muted uppercase">Dari Tanggal</label>
                <input id="adm_from" name="start_date" type="date" value="{{ $f['start_date'] }}" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
            </div>
            <div>
                <label for="adm_to" class="mb-1 block text-xs font-semibold text-muted uppercase">Sampai Tanggal</label>
                <input id="adm_to" name="end_date" type="date" value="{{ $f['end_date'] }}" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
            </div>
            <div>
                <label for="adm_status" class="mb-1 block text-xs font-semibold text-muted uppercase">Status</label>
                <select id="adm_status" name="status" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
                    @foreach (['semua' => 'Semua Status', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'pending_verification' => 'Menunggu Verifikasi', 'pending_payment' => 'Belum Bayar', 'cancelled' => 'Dibatalkan'] as $st => $label)
                        <option value="{{ $st }}" @selected($f['status'] === $st)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <x-ui.button type="submit" variant="primary" size="sm">Terapkan</x-ui.button>
            <a href="{{ route('admin.reports') }}" class="pb-2 text-xs font-medium text-forest hover:underline">Reset</a>
        </div>
    </form>

    <section class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-ui.stat label="Pendapatan Terverifikasi" :value="'Rp' . number_format($summary['verified_revenue'] ?? 0, 0, ',', '.')" meta="Pembayaran berstatus verified" accent />
        <x-ui.stat label="Booking Terkonfirmasi" :value="$summary['confirmed_bookings'] ?? 0" meta="Status confirmed / completed" />
        <x-ui.stat label="Total Booking (Periode)" :value="$summary['total_bookings'] ?? 0" meta="Sesuai filter aktif" />
    </section>

    <div class="mt-6 overflow-x-auto rounded-panel border border-line bg-white">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead class="border-b border-line bg-mist/50 text-xs text-muted uppercase">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Kode</th>
                    <th class="px-5 py-3.5 font-semibold">Pelanggan</th>
                    <th class="px-5 py-3.5 font-semibold">Venue &amp; Fasilitas</th>
                    <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                    <th class="px-5 py-3.5 font-semibold">Nominal</th>
                    <th class="px-5 py-3.5 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($bookings ?? [] as $b)
                    <tr>
                        <td class="px-5 py-4 font-mono text-xs font-semibold text-deep">{{ $b['code'] }}</td>
                        <td class="px-5 py-4 text-ink">{{ $b['customer'] }}</td>
                        <td class="px-5 py-4 text-ink">{{ $b['venue'] }} · {{ $b['court'] }}</td>
                        <td class="px-5 py-4 text-muted">{{ $b['date'] }}</td>
                        <td class="px-5 py-4 font-display font-semibold text-deep">Rp{{ number_format($b['total'], 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-xs font-medium text-ink">{{ $b['status_label'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-muted">Belum ada data transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($paginator))
        <x-ui.pagination :paginator="$paginator" />
    @endif
@endsection
