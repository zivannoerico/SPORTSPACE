@extends('layouts.admin')

@section('title', 'Ringkasan Super Admin')
@section('page_title', 'Ringkasan Platform SportSpace')
@section('page_subtitle', 'Statistik operasional menyeluruh, tren booking, dan antrean verifikasi (data contoh).')

@section('header_actions')
    <x-ui.button href="{{ url('/admin/payments') }}" variant="primary" size="sm">Antrean Pembayaran (4)</x-ui.button>
@endsection

@section('content')
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-ui.stat label="Pelanggan" value="1.240" meta="+64 bulan ini" />
        <x-ui.stat label="Mitra Aktif" value="38" meta="3 pengajuan baru" />
        <x-ui.stat label="Total Venue" value="64" meta="2 menunggu review" />
        <x-ui.stat label="Total Booking" value="892" meta="Data contoh" />
        <x-ui.stat label="Nilai Transaksi" value="Rp184,5 jt" meta="Estimasi data contoh" accent />
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.25fr_0.95fr]">
        {{-- Booking Trends --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="t-heading">Tren Booking Mingguan (Contoh)</h2>
                    <p class="t-meta text-xs mt-0.5">Jumlah pesanan terkonfirmasi di semua kategori olahraga.</p>
                </div>
                <x-ui.badge tone="neutral">6 Minggu Terakhir</x-ui.badge>
            </div>

            <div class="mt-8 grid h-52 grid-cols-6 items-end gap-3 border-b border-line pb-3">
                @foreach ([
                    ['M1', 52, '112'],
                    ['M2', 64, '136'],
                    ['M3', 60, '128'],
                    ['M4', 78, '164'],
                    ['M5', 86, '180'],
                    ['M6', 96, '204'],
                ] as [$wk, $h, $cnt])
                    <div class="flex h-full flex-col items-center justify-end gap-2">
                        <span class="text-xs font-semibold text-deep tabular-nums">{{ $cnt }}</span>
                        <div class="w-full max-w-11 rounded-t-md {{ $wk === 'M6' ? 'bg-sport border border-deep/15' : 'bg-forest' }}" style="height: {{ $h }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-6 text-center text-xs text-muted">
                <span>M1</span><span>M2</span><span>M3</span><span>M4</span><span>M5</span><span>M6</span>
            </div>
        </section>

        {{-- Recent Platform Activities --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Aktivitas Terbaru</h2>
            <ol class="mt-5 space-y-4 border-l-2 border-line pl-4 text-sm">
                <li>
                    <p class="font-medium text-deep">Bukti pembayaran baru diunggah — SS-20261211-0518</p>
                    <p class="t-meta text-xs mt-0.5">Blambangan Mini Soccer Park · 10 menit lalu · <a href="{{ url('/admin/payments') }}" class="font-semibold text-forest underline">Tinjau</a></p>
                </li>
                <li>
                    <p class="font-medium text-deep">Pengajuan venue baru — Verve Performance Gym</p>
                    <p class="t-meta text-xs mt-0.5">Kategori Gym · Kalipuro · 1 jam lalu · <a href="{{ url('/admin/venues') }}" class="font-semibold text-forest underline">Tinjau</a></p>
                </li>
                <li>
                    <p class="font-medium text-deep">Pendaftaran mitra baru — Griya Sport Genteng</p>
                    <p class="t-meta text-xs mt-0.5">Menunggu verifikasi · 3 jam lalu · <a href="{{ url('/admin/partners') }}" class="font-semibold text-forest underline">Tinjau</a></p>
                </li>
                <li>
                    <p class="font-medium text-deep">Pembayaran disetujui — SS-20261209-0412</p>
                    <p class="t-meta text-xs mt-0.5">Arena Garuda Futsal · Kemarin</p>
                </li>
            </ol>
        </section>
    </div>
@endsection
