@extends('layouts.partner')

@section('title', 'Laporan Mitra')
@section('page_title', 'Laporan & Statistik')
@section('page_subtitle', 'Ringkasan pemesanan, tren pendapatan, dan fasilitas terpopuler (seluruh angka adalah data contoh).')

@section('content')
    {{-- Date Range Filter --}}
    <div class="flex flex-wrap items-end justify-between gap-4 rounded-panel border border-line bg-white p-4">
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label for="rep_from" class="mb-1 block text-xs font-semibold text-muted uppercase">Dari Tanggal</label>
                <input id="rep_from" type="date" value="2026-11-01" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
            </div>
            <div>
                <label for="rep_to" class="mb-1 block text-xs font-semibold text-muted uppercase">Sampai Tanggal</label>
                <input id="rep_to" type="date" value="2026-12-07" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
            </div>
            <x-ui.button type="button" variant="outline" size="sm">Terapkan Filter</x-ui.button>
        </div>
        <x-ui.badge tone="neutral">Data Contoh Statis</x-ui.badge>
    </div>

    <section class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total Booking (Periode)" value="142" meta="Data contoh" />
        <x-ui.stat label="Estimasi Pendapatan" value="Rp42.600.000" meta="Data contoh" accent />
        <x-ui.stat label="Tingkat Okupansi" value="68%" meta="Rata-rata jam ramai 17.00-22.00" />
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.2fr_0.9fr]">
        {{-- Lightweight Bar Chart --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Tren Pendapatan Bulanan (Contoh)</h2>
            <p class="t-meta mt-1 text-xs">Dalam juta rupiah — visualisasi ringan berbasis CSS.</p>

            <div class="mt-8 grid h-52 grid-cols-6 items-end gap-3 border-b border-line pb-3">
                @foreach ([
                    ['Jul', 58, 'Rp9,2 jt'],
                    ['Agu', 66, 'Rp10,8 jt'],
                    ['Sep', 74, 'Rp12,1 jt'],
                    ['Okt', 82, 'Rp13,4 jt'],
                    ['Nov', 78, 'Rp12,8 jt'],
                    ['Des', 94, 'Rp14,8 jt'],
                ] as [$month, $h, $val])
                    <div class="flex h-full flex-col items-center justify-end gap-2">
                        <span class="text-[11px] font-semibold text-deep">{{ $val }}</span>
                        <div class="w-full max-w-10 rounded-t-md {{ $month === 'Des' ? 'bg-sport border border-deep/15' : 'bg-deep' }}" style="height: {{ $h }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-6 text-center text-xs text-muted">
                <span>Jul</span><span>Agu</span><span>Sep</span><span>Okt</span><span>Nov</span><span>Des</span>
            </div>
        </section>

        {{-- Popular Venues / Facilities --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Fasilitas Terpopuler</h2>
            <ul class="mt-5 divide-y divide-line text-sm">
                @foreach ([
                    ['Lapangan A (Vinyl Pro)', 'Arena Garuda Futsal', '54 booking', 'Rp16,2 jt'],
                    ['Pitch 1 — Utama (7v7)', 'Blambangan Mini Soccer Park', '38 booking', 'Rp13,3 jt'],
                    ['Monthly All-Access', 'Verve Performance Gym', '22 paket', 'Rp10,5 jt'],
                    ['Lapangan B (Vinyl)', 'Arena Garuda Futsal', '28 booking', 'Rp8,4 jt'],
                ] as [$name, $venue, $cnt, $rev])
                    <li class="flex items-center justify-between gap-3 py-3.5 first:pt-0 last:pb-0">
                        <div>
                            <p class="font-semibold text-deep">{{ $name }}</p>
                            <p class="t-meta text-xs">{{ $venue }} · {{ $cnt }}</p>
                        </div>
                        <span class="font-display font-semibold text-forest">{{ $rev }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
