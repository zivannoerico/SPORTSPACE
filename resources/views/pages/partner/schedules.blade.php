@extends('layouts.partner')

@section('title', 'Manajemen Jadwal')
@section('page_title', 'Jadwal & Jam Operasional')
@section('page_subtitle', 'Atur jam buka mingguan, blokir slot perawatan, dan pantau ketersediaan visual.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1fr_1.1fr]">
        {{-- Weekly Operating Hours --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Jam Operasional Mingguan</h2>
            <p class="t-meta mt-1 text-xs">Arena Garuda Futsal (contoh konfigurasi jam buka).</p>

            <form data-demo-form class="mt-5 space-y-3">
                <div data-demo-feedback hidden><x-ui.alert tone="success">Jam operasional disimpan (pratinjau UI).</x-ui.alert></div>
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-control border border-line bg-paper/60 px-3.5 py-2.5 text-sm">
                        <label class="flex items-center gap-2 font-medium text-deep">
                            <input type="checkbox" checked class="size-4 accent-deep"> {{ $day }}
                        </label>
                        <div class="flex items-center gap-2 text-xs">
                            <input type="time" value="07:00" class="rounded-control border border-line bg-white px-2 py-1">
                            <span class="text-muted">s/d</span>
                            <input type="time" value="23:00" class="rounded-control border border-line bg-white px-2 py-1">
                        </div>
                    </div>
                @endforeach
                <div class="pt-2">
                    <x-ui.button type="submit" variant="primary" size="sm">Simpan Jam Operasional</x-ui.button>
                </div>
            </form>
        </section>

        {{-- Blocked Dates & Times --}}
        <section class="space-y-6">
            <div class="rounded-panel border border-line bg-white p-6">
                <h2 class="t-heading">Blokir Tanggal / Jam Khusus</h2>
                <p class="t-meta mt-1 text-xs">Gunakan untuk jadwal perawatan lapangan atau turnamen internal.</p>

                <form data-demo-form novalidate class="mt-4 grid gap-3 sm:grid-cols-2">
                    <x-ui.field name="block_date" label="Tanggal" type="date" required />
                    <x-ui.field name="block_time" label="Rentang Jam" placeholder="14.00 - 17.00" required />
                    <div class="sm:col-span-2">
                        <x-ui.field name="block_note" label="Alasan" placeholder="Contoh: Perawatan lantai vinyl" required />
                    </div>
                    <div data-demo-error hidden class="sm:col-span-2"><x-ui.alert tone="danger">Lengkapi tanggal, jam, dan alasan blokir.</x-ui.alert></div>
                    <div data-demo-feedback hidden class="sm:col-span-2"><x-ui.alert tone="success">Blokir jadwal ditambahkan (pratinjau UI).</x-ui.alert></div>
                    <div class="sm:col-span-2">
                        <x-ui.button type="submit" variant="outline" size="sm">Tambah Blokir Jadwal</x-ui.button>
                    </div>
                </form>

                <ul class="mt-5 divide-y divide-line border-t border-line text-sm">
                    <li class="flex items-center justify-between py-3">
                        <div>
                            <p class="font-medium text-deep">14 Des 2026 · 08.00 - 11.00 WIB</p>
                            <p class="t-meta text-xs">Lapangan A — Pembersihan rutin &amp; cek lampu</p>
                        </div>
                        <x-ui.badge tone="warning">Diblokir</x-ui.badge>
                    </li>
                    <li class="flex items-center justify-between py-3">
                        <div>
                            <p class="font-medium text-deep">20 Des 2026 · Seharian</p>
                            <p class="t-meta text-xs">Semua lapangan — Turnamen Komunitas</p>
                        </div>
                        <x-ui.badge tone="warning">Diblokir</x-ui.badge>
                    </li>
                </ul>
            </div>

            {{-- Visual Weekly Overview --}}
            <div class="rounded-panel border border-line bg-white p-6">
                <h2 class="t-heading">Pratinjau Jadwal Minggu Ini</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[26rem] text-center text-xs">
                        <thead class="text-muted">
                            <tr>
                                <th class="pb-2 text-left">Jam</th>
                                <th class="pb-2">Sen</th>
                                <th class="pb-2">Sel</th>
                                <th class="pb-2">Rab</th>
                                <th class="pb-2">Kam</th>
                                <th class="pb-2">Jum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ([
                                ['17.00', ['Kosong', 'Terisi', 'Kosong', 'Terisi', 'Terisi']],
                                ['18.00', ['Terisi', 'Terisi', 'Kosong', 'Terisi', 'Terisi']],
                                ['19.00', ['Terisi', 'Kosong', 'Terisi', 'Terisi', 'Blokir']],
                                ['20.00', ['Terisi', 'Terisi', 'Terisi', 'Kosong', 'Terisi']],
                            ] as [$hour, $cols])
                                <tr>
                                    <td class="py-2 text-left font-medium text-deep">{{ $hour }}</td>
                                    @foreach ($cols as $cell)
                                        <td class="p-1">
                                            <span class="block rounded py-1 font-medium {{ $cell === 'Terisi' ? 'bg-deep text-paper' : ($cell === 'Blokir' ? 'bg-amber-100 text-amber-900' : 'bg-mist text-muted') }}">
                                                {{ $cell }}
                                            </span>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
