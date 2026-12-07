@extends('layouts.partner')

@section('title', 'Kelola Lapangan & Fasilitas Gym')
@section('page_title', 'Lapangan & Fasilitas')
@section('page_subtitle', 'Atur tarif per jam untuk lapangan dan paket akses/membership khusus untuk gym.')

@section('header_actions')
    <x-ui.button type="button" variant="primary" size="sm" data-modal-open="add-court-modal">
        <x-ui.icon name="plus" size="size-4" /> <span class="hidden sm:inline">Tambah Lapangan / Paket</span><span class="sm:hidden">Tambah</span>
    </x-ui.button>
@endsection

@section('content')
    <div data-tab-group class="space-y-6">
        <div class="flex flex-wrap gap-2" role="tablist">
            <button type="button" role="tab" data-tab-btn="courts" data-active="true" aria-selected="true"
                    class="h-10 rounded-control border border-line bg-white px-4 text-sm font-semibold text-ink data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                Lapangan Per Jam (Futsal, Mini Soccer, Badminton, Basket)
            </button>
            <button type="button" role="tab" data-tab-btn="gym" data-active="false" aria-selected="false"
                    class="h-10 rounded-control border border-line bg-white px-4 text-sm font-semibold text-ink data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                Paket &amp; Membership Gym
            </button>
        </div>

        {{-- Tab 1: Hourly Courts --}}
        <section data-tab-panel="courts" class="rounded-panel border border-line bg-white overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="border-b border-line bg-mist/50 text-xs text-muted uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Lapangan</th>
                        <th class="px-5 py-3.5 font-semibold">Venue</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Tarif / Jam</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ([
                        ['Lapangan A (Vinyl Pro)', 'Arena Garuda Futsal', 'Futsal', 150000, 'Aktif', 'success'],
                        ['Lapangan B (Vinyl Standard)', 'Arena Garuda Futsal', 'Futsal', 165000, 'Aktif', 'success'],
                        ['Pitch 1 — Utama (7v7)', 'Blambangan Mini Soccer Park', 'Mini Soccer', 350000, 'Aktif', 'success'],
                        ['Pitch 2 — Selatan (7v7)', 'Blambangan Mini Soccer Park', 'Mini Soccer', 320000, 'Perawatan', 'warning'],
                    ] as [$name, $venue, $cat, $price, $status, $tone])
                        <tr>
                            <td class="px-5 py-4 font-semibold text-deep">{{ $name }}</td>
                            <td class="px-5 py-4 text-muted">{{ $venue }}</td>
                            <td class="px-5 py-4"><x-ui.badge tone="neutral">{{ $cat }}</x-ui.badge></td>
                            <td class="px-5 py-4 font-display font-semibold text-deep">Rp{{ number_format($price, 0, ',', '.') }}</td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$tone">{{ $status }}</x-ui.badge></td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" data-modal-open="add-court-modal" class="text-xs font-semibold text-forest hover:text-deep">Edit</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        {{-- Tab 2: Gym Packages & Access Models --}}
        <section data-tab-panel="gym" hidden class="space-y-4">
            <x-ui.alert tone="info" title="Model khusus fasilitas Gym">
                Gym menggunakan skema akses harian, paket sesi, atau membership bulanan agar lebih sesuai dengan operasional pusat kebugaran.
            </x-ui.alert>

            <div class="grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['Daily Pass (Akses Harian)', 'Akses Harian', 'Verve Performance Gym', 'Rp85.000 / kunjungan', '1 hari penuh (06.00 - 22.00)', 'Aktif'],
                    ['Monthly All-Access', 'Membership', 'Verve Performance Gym', 'Rp480.000 / bulan', '30 hari akses tanpa batas + loker & sauna', 'Aktif'],
                    ['Personal Training (4 Sesi)', 'Paket Sesi', 'Verve Performance Gym', 'Rp950.000 / paket', '4 x 60 menit bersama coach bersertifikat', 'Aktif'],
                ] as [$name, $model, $venue, $price, $desc, $st])
                    <article class="flex flex-col rounded-panel border border-line bg-white p-5">
                        <div class="flex items-center justify-between gap-2">
                            <x-ui.badge tone="brand">{{ $model }}</x-ui.badge>
                            <x-ui.badge tone="success">{{ $st }}</x-ui.badge>
                        </div>
                        <h3 class="t-heading mt-3">{{ $name }}</h3>
                        <p class="t-meta mt-1 text-xs">{{ $venue }}</p>
                        <p class="mt-3 text-sm text-muted">{{ $desc }}</p>
                        <div class="mt-auto flex items-center justify-between border-t border-line pt-4 mt-5">
                            <p class="font-display font-semibold text-deep">{{ $price }}</p>
                            <button type="button" data-modal-open="add-court-modal" class="text-xs font-semibold text-forest hover:text-deep">Edit paket</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>

    <x-ui.modal id="add-court-modal" title="Tambah / Edit Lapangan atau Paket Gym" size="md">
        <form data-demo-form novalidate class="space-y-4">
            <div data-demo-error hidden><x-ui.alert tone="danger">Isi nama fasilitas dan harga.</x-ui.alert></div>
            <div data-demo-feedback hidden><x-ui.alert tone="success">Data lapangan/paket berhasil disimpan (pratinjau UI).</x-ui.alert></div>

            <x-ui.field name="c_name" label="Nama Lapangan atau Paket" placeholder="Contoh: Lapangan C atau Monthly Pass" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="c_cat" class="mb-1.5 block text-sm font-medium text-ink">Kategori Olahraga</label>
                    <select id="c_cat" class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                        <option>Futsal (Per Jam)</option>
                        <option>Mini Soccer (Per Jam)</option>
                        <option>Badminton (Per Jam)</option>
                        <option>Basket (Per Jam)</option>
                        <option>Gym (Akses Harian / Membership)</option>
                    </select>
                </div>
                <x-ui.field name="c_price" label="Tarif / Harga (Rp)" type="number" placeholder="150000" required />
            </div>
            <div>
                <label for="c_status" class="mb-1.5 block text-sm font-medium text-ink">Status Fasilitas</label>
                <select id="c_status" class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                    <option>Aktif</option>
                    <option>Dalam Perawatan</option>
                    <option>Nonaktif Sementara</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="sm">Simpan</x-ui.button>
            </div>
        </form>
    </x-ui.modal>
@endsection
