@extends('layouts.customer')

@section('title', 'Ringkasan Customer')
@section('page_title', 'Ringkasan Akun')
@section('page_subtitle', 'Pantau jadwal bermain dan status pembayaranmu.')

@section('header_actions')
    <x-ui.button href="{{ url('/venues') }}" variant="primary" size="sm">
        <x-ui.icon name="search" size="size-4" /> Jelajahi Lapangan
    </x-ui.button>
@endsection

@section('content')
    {{-- Welcome Banner --}}
    <section class="rounded-panel bg-deep p-6 text-paper sm:p-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div class="max-w-xl">
                <p class="t-eyebrow !text-sport">Selamat datang, {{ auth()->user()->name }}</p>
                <h1 class="t-title mt-2 !text-paper">Siap untuk jadwal main minggu ini?</h1>
                <p class="mt-2 text-sm text-paper/75">
                    Kamu memiliki {{ $stats['upcoming'] ?? 0 }} jadwal terkonfirmasi, {{ $stats['pending_verification'] ?? 0 }} menunggu verifikasi, dan {{ $stats['pending_payment'] ?? 0 }} menunggu pembayaran.
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <x-ui.button href="{{ url('/venues') }}" variant="accent">Cari Venue Baru</x-ui.button>
                <x-ui.button href="{{ url('/customer/bookings') }}" variant="outline" class="!border-paper/30 !text-paper hover:!border-paper hover:!bg-paper/10">Semua Booking</x-ui.button>
            </div>
        </div>
    </section>

    {{-- Summary Stats --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui.stat label="Total Booking" :value="$stats['total_bookings'] ?? count($bookings)" meta="Semua riwayat reservasi" />
        <x-ui.stat label="Jadwal Mendatang" :value="$stats['upcoming'] ?? 0" meta="Sudah terkonfirmasi" />
        <x-ui.stat label="Menunggu Pembayaran" :value="$stats['pending_payment'] ?? 0" meta="Belum unggah bukti transfer" />
        <x-ui.stat label="Menunggu Verifikasi" :value="$stats['pending_verification'] ?? 0" meta="Sedang diperiksa admin" />
    </section>

    {{-- Upcoming + Recent Activity --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-[1.35fr_0.9fr]">
        <section class="rounded-panel border border-line bg-white p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="t-heading">Booking Mendatang</h2>
                <a href="{{ url('/customer/bookings') }}" class="text-sm font-semibold text-forest hover:text-deep">Lihat semua &rarr;</a>
            </div>

            <div class="mt-5 divide-y divide-line">
                @forelse (array_slice($bookings, 0, 5) as $b)
                    @php
                        $tone = match($b['status']) {
                            'confirmed' => 'success',
                            'waiting_verification' => 'warning',
                            'waiting_payment' => 'info',
                            'rejected', 'cancelled' => 'danger',
                            default => 'neutral',
                        };
                    @endphp
                    <div class="flex flex-col justify-between gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                        <div class="flex items-start gap-3.5">
                            <img src="{{ asset($b['image']) }}" alt="{{ $b['venue'] }}" class="size-14 shrink-0 rounded-control object-cover">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-display font-semibold text-deep">{{ $b['venue'] }}</p>
                                    <x-ui.badge :tone="$tone">{{ $b['status_label'] }}</x-ui.badge>
                                </div>
                                <p class="t-meta text-xs mt-1">{{ $b['court'] }} · {{ $b['date'] }}</p>
                                <p class="text-xs font-medium text-ink mt-0.5">{{ $b['time'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-3 sm:flex-col sm:items-end">
                            <p class="font-display font-semibold text-deep">Rp{{ number_format($b['total'], 0, ',', '.') }}</p>
                            <a href="{{ route('customer.bookings.show', $b['code']) }}" class="text-xs font-semibold text-forest hover:text-deep">Detail &rarr;</a>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-sm text-muted">Belum ada booking. Yuk cari lapangan atau gym favoritmu!</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Aktivitas Terbaru</h2>
            <ol class="mt-5 space-y-4 border-l-2 border-line pl-4 text-sm">
                @forelse (array_slice($bookings, 0, 4) as $b)
                    <li>
                        <p class="font-medium text-deep">{{ $b['status_label'] }} — {{ $b['venue'] }}</p>
                        <p class="t-meta text-xs mt-0.5">{{ $b['court'] }} · {{ $b['date'] }}</p>
                    </li>
                @empty
                    <li class="text-muted">Belum ada aktivitas reservasi.</li>
                @endforelse
            </ol>
        </section>
    </div>
@endsection
