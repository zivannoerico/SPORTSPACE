@extends('layouts.admin')

@section('title', 'Laporan Platform')
@section('page_title', 'Laporan & Performa Platform')
@section('page_subtitle', 'Statistik transaksi keseluruhan, tren pendapatan, dan performa mitra (seluruh angka adalah data contoh).')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4 rounded-panel border border-line bg-white p-4">
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label for="adm_from" class="mb-1 block text-xs font-semibold text-muted uppercase">Dari Tanggal</label>
                <input id="adm_from" type="date" value="2026-10-01" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
            </div>
            <div>
                <label for="adm_to" class="mb-1 block text-xs font-semibold text-muted uppercase">Sampai Tanggal</label>
                <input id="adm_to" type="date" value="2026-12-07" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
            </div>
            <x-ui.button type="button" variant="outline" size="sm">Terapkan</x-ui.button>
        </div>
        <x-ui.badge tone="neutral">Data Contoh Statis</x-ui.badge>
    </div>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui.stat label="Nilai Transaksi" value="Rp184.500.000" meta="Data contoh" accent />
        <x-ui.stat label="Booking Terkonfirmasi" value="812" meta="91% tingkat penyelesaian" />
        <x-ui.stat label="Kategori Teraktif" value="Futsal (38%)" meta="Diikuti Mini Soccer &amp; Gym" />
        <x-ui.stat label="Mitra Aktif Transaksi" value="34 / 38" meta="Periode berjalan" />
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.1fr_1fr]">
        {{-- Revenue Trend --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Tren Nilai Transaksi Platform (Contoh)</h2>
            <p class="t-meta mt-1 text-xs">Dalam juta rupiah — 6 bulan terakhir.</p>
            <div class="mt-8 grid h-52 grid-cols-6 items-end gap-3 border-b border-line pb-3">
                @foreach ([
                    ['Jul', 48, 'Rp22 jt'],
                    ['Agu', 56, 'Rp26 jt'],
                    ['Sep', 64, 'Rp29 jt'],
                    ['Okt', 75, 'Rp34 jt'],
                    ['Nov', 84, 'Rp38 jt'],
                    ['Des', 96, 'Rp44 jt'],
                ] as [$m, $h, $v])
                    <div class="flex h-full flex-col items-center justify-end gap-2">
                        <span class="text-[11px] font-semibold text-deep">{{ $v }}</span>
                        <div class="w-full max-w-10 rounded-t-md {{ $m === 'Des' ? 'bg-sport border border-deep/15' : 'bg-deep' }}" style="height: {{ $h }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-6 text-center text-xs text-muted">
                <span>Jul</span><span>Agu</span><span>Sep</span><span>Okt</span><span>Nov</span><span>Des</span>
            </div>
        </section>

        {{-- Partner Performance --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Performa Mitra Teratas (Contoh)</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line text-xs text-muted uppercase">
                        <tr>
                            <th class="pb-3 font-semibold">Mitra</th>
                            <th class="pb-3 font-semibold">Booking</th>
                            <th class="pb-3 font-semibold text-right">Nilai Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ([
                            ['Arena Garuda Group', '142 booking', 'Rp34.200.000'],
                            ['Blambangan Sport Park', '96 booking', 'Rp31.800.000'],
                            ['Verve Wellness Banyuwangi', '118 akses/paket', 'Rp22.400.000'],
                            ['Smash Point Genteng', '164 booking', 'Rp16.400.000'],
                        ] as [$partner, $bk, $val])
                            <tr>
                                <td class="py-3.5 font-semibold text-deep">{{ $partner }}</td>
                                <td class="py-3.5 text-muted">{{ $bk }}</td>
                                <td class="py-3.5 text-right font-display font-semibold text-forest">{{ $val }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
