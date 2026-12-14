@extends('layouts.partner')

@section('title', 'Ringkasan Mitra')
@section('page_title', 'Ringkasan Mitra Venue')
@section('page_subtitle', 'Pantau performa venue, jadwal lapangan, dan status pemesanan secara real-time.')

@section('header_actions')
    <x-ui.button href="{{ url('/partner/venues') }}" variant="primary" size="sm">
        <x-ui.icon name="plus" size="size-4" /> Tambah Venue
    </x-ui.button>
@endsection

@section('content')
    @if (session('status'))
        <div class="mb-6">
            <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert>
        </div>
    @endif

    @if (isset($profile) && $profile->status !== 'approved')
        <div class="mb-6">
            @if ($profile->status === 'pending')
                <x-ui.alert tone="warning" title="Akun Mitra Menunggu Persetujuan">
                    Pengajuan usaha <strong>{{ $profile->business_name }}</strong> ({{ $profile->district }}) sedang ditinjau oleh Super Admin. Fitur manajemen venue akan terbuka setelah akun disetujui.
                </x-ui.alert>
            @elseif ($profile->status === 'rejected')
                <x-ui.alert tone="danger" title="Pengajuan Mitra Ditolak">
                    Alasan penolakan: {{ $profile->rejection_reason ?? 'Data pengajuan belum memenuhi syarat.' }}
                </x-ui.alert>
            @elseif ($profile->status === 'suspended')
                <x-ui.alert tone="danger" title="Akun Mitra Ditangguhkan">
                    Akun mitra Anda sedang ditangguhkan oleh Super Admin.
                </x-ui.alert>
            @endif
        </div>
    @endif

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui.stat label="Total Venue" :value="$stats['venues'] ?? 0" meta="Terdaftar di akun mitra" />
        <x-ui.stat label="Total Lapangan" :value="$stats['courts'] ?? 0" meta="Semua venue milikmu" />
        <x-ui.stat label="Total Booking" :value="$stats['total_bookings'] ?? 0" :meta="($stats['pending_verification'] ?? 0) . ' menunggu verifikasi'" />
        <x-ui.stat label="Pendapatan Terverifikasi" :value="'Rp' . number_format($stats['verified_revenue'] ?? 0, 0, ',', '.')" meta="Pembayaran berstatus verified" accent />
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.45fr_0.85fr]">
        {{-- Recent Bookings --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="t-heading">Pemesanan Terbaru</h2>
                <a href="{{ url('/partner/bookings') }}" class="text-sm font-semibold text-forest hover:text-deep">Kelola semua &rarr;</a>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[34rem] text-left text-sm">
                    <thead class="border-b border-line text-xs text-muted uppercase">
                        <tr>
                            <th class="pb-3 font-semibold">Pelanggan &amp; Kode</th>
                            <th class="pb-3 font-semibold">Fasilitas</th>
                            <th class="pb-3 font-semibold">Jadwal</th>
                            <th class="pb-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recentBookings ?? [] as $b)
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
                                <td class="py-3.5 pr-3">
                                    <p class="font-semibold text-deep">{{ $b['customer'] }}</p>
                                    <p class="font-mono text-xs text-muted">{{ $b['code'] }}</p>
                                </td>
                                <td class="py-3.5 pr-3 text-ink">{{ $b['venue'] }} · {{ $b['court'] }}</td>
                                <td class="py-3.5 pr-3 text-muted">{{ $b['date'] }} · {{ $b['time'] }}</td>
                                <td class="py-3.5"><x-ui.badge :tone="$tone">{{ $b['status_label'] }}</x-ui.badge></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-sm text-muted">Belum ada pemesanan untuk venue milikmu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Booking Status Summary --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Ringkasan Status Booking</h2>
            <p class="t-meta mt-1 text-xs">Distribusi 48 pemesanan contoh bulan ini.</p>

            <div class="mt-6 space-y-4 text-sm">
                @foreach ([
                    ['Terkonfirmasi &amp; Selesai', 34, 71, 'bg-deep'],
                    ['Menunggu Verifikasi', 7, 15, 'bg-forest'],
                    ['Menunggu Pembayaran', 4, 8, 'bg-sport-strong'],
                    ['Dibatalkan', 3, 6, 'bg-line'],
                ] as [$label, $count, $pct, $bar])
                    <div>
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-ink">{!! $label !!}</span>
                            <span class="font-semibold text-deep tabular-nums">{{ $count }} ({{ $pct }}%)</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-mist">
                            <div class="h-full rounded-full {{ $bar }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 rounded-control border border-line bg-paper p-4 text-xs text-muted">
                Tip: Pastikan informasi rekening bank di menu <a href="{{ url('/partner/payment') }}" class="font-semibold text-forest underline">Info Pembayaran</a> selalu sesuai agar verifikasi berjalan lancar.
            </div>
        </section>
    </div>
@endsection
