@extends('layouts.auth')

@section('title', 'Daftar Mitra Venue')
@section('aside_eyebrow', 'Kemitraan venue')
@section('aside_title', 'Bawa venue olahragamu ke lebih banyak pemain.')
@section('aside_text', 'Lengkapi data penanggung jawab dan profil usaha venue. Setelah pengajuan diverifikasi admin, kamu dapat menambahkan lapangan atau paket gym.')
@section('aside_image', 'images/venues/mini-soccer.jpg')

@section('content')
    <p class="t-eyebrow">Pendaftaran mitra</p>
    <h1 class="t-title mt-2">Ajukan akun Mitra Venue</h1>
    <p class="t-meta mt-2">Untuk pemilik atau pengelola lapangan futsal, mini soccer, badminton, basket, maupun gym.</p>

    <form data-demo-form novalidate class="mt-7 space-y-6">
        <div data-demo-error hidden>
            <x-ui.alert tone="danger" title="Data pengajuan belum lengkap">
                Pastikan data penanggung jawab, informasi usaha venue, dan kata sandi telah diisi.
            </x-ui.alert>
        </div>
        <div data-demo-feedback hidden>
            <x-ui.alert tone="success" title="Pengajuan mitra terkirim (contoh UI)">
                Pada tahap produksi, pengajuan akan masuk ke antrean Persetujuan Mitra oleh Super Admin. Lihat <a href="{{ url('/partner') }}" class="font-semibold underline">Dashboard Mitra</a>.
            </x-ui.alert>
        </div>

        {{-- Section 1: Personal / PIC Info --}}
        <fieldset class="space-y-4">
            <legend class="text-xs font-semibold tracking-wider text-forest uppercase">1. Informasi Penanggung Jawab</legend>
            <x-ui.field name="pic_name" label="Nama Lengkap Penanggung Jawab" placeholder="Contoh: Hendra Wijaya" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field name="pic_email" label="Email Usaha" type="email" placeholder="owner@venue.id" required />
                <x-ui.field name="pic_phone" label="Nomor WhatsApp" type="tel" placeholder="0812-8899-0011" required />
            </div>
        </fieldset>

        {{-- Section 2: Business Info --}}
        <fieldset class="space-y-4 border-t border-line pt-5">
            <legend class="text-xs font-semibold tracking-wider text-forest uppercase">2. Informasi Usaha / Venue</legend>
            <x-ui.field name="business_name" label="Nama Venue atau Usaha" placeholder="Contoh: Arena Garuda Sport Center" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="partner_city" class="mb-1.5 block text-sm font-medium text-ink">Kota / Kabupaten</label>
                    <select id="partner_city" name="city" required class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink focus:border-forest">
                        <option value="">Pilih kota</option>
                        <option>Jakarta</option>
                        <option>Bandung</option>
                        <option>Surabaya</option>
                        <option>Yogyakarta</option>
                        <option>Tangerang</option>
                    </select>
                </div>
                <x-ui.field name="venue_count" label="Jumlah Lapangan / Area" type="number" min="1" placeholder="Contoh: 4" />
            </div>

            <div>
                <span class="mb-2 block text-sm font-medium text-ink">Kategori Olahraga yang Tersedia</span>
                <div class="flex flex-wrap gap-2">
                    @foreach (['Futsal', 'Mini Soccer', 'Badminton', 'Basket', 'Gym'] as $cat)
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-control border border-line bg-white px-3 py-2 text-xs font-medium text-ink hover:border-forest">
                            <input type="checkbox" class="size-3.5 accent-deep"> {{ $cat }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="business_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat Singkat Venue</label>
                <textarea id="business_address" rows="2" required placeholder="Jalan, kecamatan, dan patokan lokasi..."
                          class="w-full rounded-control border border-line bg-white p-3 text-sm text-ink placeholder:text-muted/70 focus:border-forest"></textarea>
            </div>
        </fieldset>

        {{-- Section 3: Password --}}
        <fieldset class="space-y-4 border-t border-line pt-5">
            <legend class="text-xs font-semibold tracking-wider text-forest uppercase">3. Keamanan Akun</legend>
            <div>
                <label for="partner_password" class="mb-1.5 block text-sm font-medium text-ink">Kata Sandi</label>
                <div class="relative">
                    <input id="partner_password" name="password" type="password" placeholder="Minimal 8 karakter" required
                           class="h-11 w-full rounded-control border border-line bg-white pr-11 pl-3.5 text-base text-ink placeholder:text-muted/70 focus:border-forest">
                    <button type="button" data-password-toggle="partner_password" aria-label="Lihat kata sandi"
                            class="absolute top-1/2 right-2 grid size-8 -translate-y-1/2 place-items-center rounded-control text-muted hover:text-deep">
                        <span data-eye-show><x-ui.icon name="eye" size="size-4" /></span>
                        <span data-eye-hide class="hidden"><x-ui.icon name="eye-off" size="size-4" /></span>
                    </button>
                </div>
            </div>
            <label class="flex items-start gap-2.5 text-sm text-muted">
                <input type="checkbox" required class="mt-1 size-4 rounded border-line accent-deep">
                <span>Saya menyatakan data venue di atas benar dan siap melalui proses verifikasi mitra SportSpace.</span>
            </label>
        </fieldset>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">Kirim Pengajuan Mitra</x-ui.button>
    </form>

    <p class="mt-6 border-t border-line pt-5 text-sm text-muted">
        Sudah terdaftar sebagai mitra? <a href="{{ url('/login') }}" class="font-semibold text-forest hover:text-deep">Masuk ke Dashboard</a>
    </p>
@endsection
