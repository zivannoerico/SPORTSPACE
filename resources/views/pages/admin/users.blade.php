@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Daftar seluruh akun Customer, Mitra Venue, dan Super Admin.')

@section('content')
    <div data-filter-root class="space-y-5">
        <div class="flex flex-col gap-3 rounded-panel border border-line bg-white p-4 md:flex-row md:items-center md:justify-between">
            <div class="relative flex-1 max-w-sm">
                <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                <input type="search" data-filter-search placeholder="Cari nama atau email pengguna..."
                       class="h-10 w-full rounded-control border border-line bg-paper pr-3 pl-9 text-sm">
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach (['semua' => 'Semua Role', 'customer' => 'Customer', 'partner' => 'Mitra', 'admin' => 'Super Admin'] as $r => $label)
                    <button type="button" data-filter-chip="{{ $r }}" aria-pressed="{{ $r === 'semua' ? 'true' : 'false' }}"
                            class="h-8 rounded-full border border-line px-3 text-xs font-medium text-ink data-[active=true]:border-deep data-[active=true]:bg-deep data-[active=true]:text-paper">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <p class="t-meta text-xs" data-filter-count></p>

        <div class="overflow-x-auto rounded-panel border border-line bg-white">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="border-b border-line bg-mist/50 text-xs text-muted uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama &amp; Email</th>
                        <th class="px-5 py-3.5 font-semibold">Role</th>
                        <th class="px-5 py-3.5 font-semibold">Wilayah</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ([
                        ['Raka Pratama', 'raka.pratama@example.com', 'customer', 'Customer', 'neutral', 'Banyuwangi Kota', 'Aktif', 'success'],
                        ['Hendra Wijaya', 'hendra@arenagaruda.id', 'partner', 'Mitra', 'brand', 'Banyuwangi Kota', 'Aktif', 'success'],
                        ['Sinta Dewi', 'sinta@smashpoint.id', 'partner', 'Mitra', 'brand', 'Genteng', 'Aktif', 'success'],
                        ['Dina Kartika', 'dina.kartika@example.com', 'customer', 'Customer', 'neutral', 'Rogojampi', 'Aktif', 'success'],
                        ['Budi Hartono', 'budi@griyasport.id', 'partner', 'Mitra', 'brand', 'Muncar', 'Menunggu Review', 'warning'],
                        ['Nadia Kusuma', 'admin@sportspace.example', 'admin', 'Super Admin', 'accent', 'Banyuwangi Kota', 'Aktif', 'success'],
                    ] as [$name, $email, $roleKey, $roleLabel, $roleTone, $city, $st, $stTone])
                        <tr data-filter-row data-role="{{ $roleKey }}" data-search="{{ $name }} {{ $email }} {{ $city }}">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-deep">{{ $name }}</p>
                                <p class="text-xs text-muted">{{ $email }}</p>
                            </td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$roleTone">{{ $roleLabel }}</x-ui.badge></td>
                            <td class="px-5 py-4 text-muted">{{ $city }}</td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$stTone">{{ $st }}</x-ui.badge></td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" data-modal-open="admin-user-detail" class="text-xs font-semibold text-forest hover:text-deep">Detail</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div data-filter-empty hidden>
            <x-ui.empty-state title="Pengguna tidak ditemukan" description="Coba ubah filter role atau kata kunci pencarian." />
        </div>
    </div>

    <x-ui.modal id="admin-user-detail" title="Detail Pengguna" size="sm">
        <dl class="space-y-3 text-sm">
            <div><dt class="t-meta text-xs">Nama Lengkap</dt><dd class="font-semibold text-deep">Hendra Wijaya</dd></div>
            <div><dt class="t-meta text-xs">Email &amp; Kontak</dt><dd class="text-ink">hendra@arenagaruda.id · 0812-8899-0011</dd></div>
            <div><dt class="t-meta text-xs">Role &amp; Status</dt><dd class="flex gap-2 mt-1"><x-ui.badge tone="brand">Mitra</x-ui.badge><x-ui.badge tone="success">Aktif</x-ui.badge></dd></div>
            <div><dt class="t-meta text-xs">Terdaftar Sejak</dt><dd class="text-muted">12 Oktober 2026 (data contoh)</dd></div>
        </dl>
        <div class="mt-6 flex justify-end">
            <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Tutup</x-ui.button>
        </div>
    </x-ui.modal>
@endsection
