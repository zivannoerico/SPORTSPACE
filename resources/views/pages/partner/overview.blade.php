@extends('layouts.partner')

@section('title', 'Ringkasan Mitra')
@section('page_title', 'Ringkasan Mitra Venue')
@section('page_subtitle', 'Pantau performa venue, jadwal lapangan, dan status pemesanan (data contoh).')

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
        <x-ui.stat label="Total Venue" value="3" meta="2 disetujui · 1 menunggu review" />
        <x-ui.stat label="Lapangan &amp; Paket" value="11" meta="8 lapangan + 3 paket gym" />
        <x-ui.stat label="Booking Bulan Ini" value="48" meta="+12% dibanding bulan lalu (contoh)" />
        <x-ui.stat label="Estimasi Pendapatan" value="Rp14.850.000" meta="Data contoh — bukan transaksi nyata" accent />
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
                        @foreach ([
                            ['Raka Pratama', 'SS-20261209-0412', 'Lapangan A (Futsal)', '9 Des · 19.00-21.00', 'Terkonfirmasi', 'success'],
                            ['Dina Kartika', 'SS-20261210-0488', 'Daily Pass (Gym)', '10 Des · Akses Harian', 'Menunggu Verifikasi', 'warning'],
                            ['Bima Saputra', 'SS-20261211-0518', 'Pitch 1 (Mini Soccer)', '11 Des · 20.00-21.00', 'Menunggu Verifikasi', 'warning'],
                            ['Taufik Hidayat', 'SS-20261212-0601', 'Lapangan B (Futsal)', '12 Des · 16.00-17.00', 'Menunggu Bayar', 'info'],
                        ] as [$cust, $code, $fac, $sched, $st, $tone])
                            <tr>
                                <td class="py-3.5 pr-3">
                                    <p class="font-semibold text-deep">{{ $cust }}</p>
                                    <p class="font-mono text-xs text-muted">{{ $code }}</p>
                                </td>
                                <td class="py-3.5 pr-3 text-ink">{{ $fac }}</td>
                                <td class="py-3.5 pr-3 text-muted">{{ $sched }}</td>
                                <td class="py-3.5"><x-ui.badge :tone="$tone">{{ $st }}</x-ui.badge></td>
                            </tr>
                        @endforeach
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
