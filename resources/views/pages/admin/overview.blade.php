@extends('layouts.admin')

@section('title', 'Ringkasan Super Admin')
@section('page_title', 'Ringkasan Platform SportSpace')
@section('page_subtitle', 'Statistik operasional menyeluruh, antrean verifikasi, dan aktivitas platform.')

@section('header_actions')
    <x-ui.button href="{{ route('admin.payments') }}" variant="primary" size="sm">
        Antrean Pembayaran ({{ $stats['pending_payments'] ?? 0 }})
    </x-ui.button>
@endsection

@section('content')
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-ui.stat label="Pelanggan" :value="$stats['customers'] ?? 0" meta="Akun role customer" />
        <x-ui.stat label="Mitra Disetujui" :value="$stats['partners'] ?? 0" :meta="($stats['pending_partners'] ?? 0) . ' menunggu review'" />
        <x-ui.stat label="Venue Aktif" :value="$stats['active_venues'] ?? 0" :meta="($stats['pending_venues'] ?? 0) . ' menunggu review'" />
        <x-ui.stat label="Total Booking" :value="$stats['total_bookings'] ?? 0" meta="Seluruh platform" />
        <x-ui.stat label="Pendapatan Terverifikasi" :value="'Rp' . number_format($stats['verified_revenue'] ?? 0, 0, ',', '.')" meta="Pembayaran verified" accent />
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.25fr_0.95fr]">
        {{-- Recent Bookings --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="t-heading">Booking Terbaru</h2>
                    <p class="t-meta text-xs mt-0.5">Transaksi terbaru lintas venue dan kategori olahraga.</p>
                </div>
                <a href="{{ route('admin.bookings') }}" class="text-sm font-semibold text-forest hover:text-deep">Lihat semua &rarr;</a>
            </div>

            <div class="mt-5 divide-y divide-line">
                @forelse ($recentBookings ?? [] as $b)
                    <div class="flex items-center justify-between gap-3 py-3 text-sm first:pt-0 last:pb-0">
                        <div>
                            <p class="font-semibold text-deep">{{ $b['customer'] }} — {{ $b['venue'] }}</p>
                            <p class="font-mono text-xs text-muted">{{ $b['code'] }} · {{ $b['court'] }} · {{ $b['date'] }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-display font-semibold text-deep">Rp{{ number_format($b['total'], 0, ',', '.') }}</p>
                            <p class="text-xs text-muted">{{ $b['status_label'] }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-sm text-muted">Belum ada transaksi booking.</p>
                @endforelse
            </div>
        </section>

        {{-- Pending Payments Queue --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="t-heading">Antrean Verifikasi Pembayaran</h2>
                <a href="{{ route('admin.payments') }}" class="text-sm font-semibold text-forest hover:text-deep">Kelola &rarr;</a>
            </div>

            <ol class="mt-5 space-y-4 border-l-2 border-line pl-4 text-sm">
                @forelse ($pendingPayments ?? [] as $payment)
                    <li>
                        <p class="font-medium text-deep">
                            {{ $payment->booking?->customer?->name ?? '-' }} — Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                        </p>
                        <p class="t-meta text-xs mt-0.5">
                            {{ $payment->booking?->booking_code }} · {{ $payment->booking?->venue?->name ?? '-' }}
                        </p>
                    </li>
                @empty
                    <li class="text-muted">Tidak ada pembayaran yang menunggu verifikasi.</li>
                @endforelse
            </ol>
        </section>
    </div>
@endsection
