@extends('layouts.auth')

@section('title', 'Daftar Mitra Venue')
@section('aside_badge', 'Onboarding Mitra')
@section('aside_eyebrow', 'Kemitraan SportSpace')
@section('aside_title', 'Bawa fasilitas olahragamu ke lebih banyak pemain.')
@section('aside_text', 'Daftarkan venue futsal, mini soccer, badminton, basket, atau gym. Kelola jadwal, tarif, dan informasi fasilitas dari satu tempat.')
@section('aside_image', 'images/venues/basketball.jpg')
@section('aside_alt', 'Lapangan basket indoor mitra SportSpace')

@section('aside_highlights')
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> Mendukung tarif per jam maupun paket akses gym</li>
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> Verifikasi administratif menjaga kualitas platform</li>
@endsection

@section('content')
    <p class="t-eyebrow">Pendaftaran mitra venue</p>
    <h1 class="t-title mt-2">Mulai Kembangkan Bisnis Venue Olahragamu.</h1>
    <p class="t-meta mt-2">Gabung dengan SportSpace dan perkenalkan fasilitas olahraga kepada lebih banyak pelanggan.</p>

    <div class="mt-5">
        <x-ui.alert tone="info" title="Khusus Kabupaten Banyuwangi & Memerlukan Persetujuan Admin">
            Saat ini SportSpace hanya menerima pendaftaran venue yang berlokasi di wilayah Kabupaten Banyuwangi. Setiap pengajuan akan ditinjau tim admin sebelum ditayangkan.
        </x-ui.alert>
    </div>

    <form data-demo-form novalidate class="mt-6 space-y-5">
        <div data-demo-error hidden>
            <x-ui.alert tone="danger" title="Data pengajuan belum lengkap">
                Lengkapi informasi penanggung jawab, profil usaha venue, dan kata sandi akun.
            </x-ui.alert>
        </div>

        <div data-demo-feedback hidden>
            <x-ui.alert tone="success" title="Pengajuan mitra siap dikirim (pratinjau UI)">
                Pada tahap produksi, data akan masuk ke antrean Persetujuan Mitra. Lihat <a href="{{ url('/partner') }}" class="font-semibold underline">Dashboard Mitra</a>.
            </x-ui.alert>
        </div>

        {{-- Group 1: PIC --}}
        <fieldset class="space-y-4 rounded-panel border border-line bg-white p-5">
            <legend class="px-1 text-xs font-semibold tracking-wider text-forest uppercase">1. Penanggung Jawab</legend>
            <x-ui.field name="pic_name" label="Nama Lengkap" placeholder="Contoh: Hendra Wijaya" autocomplete="name" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field name="pic_email" label="Email Usaha" type="email" placeholder="owner@venue.id" autocomplete="email" required />
                <x-ui.field name="pic_phone" label="Nomor WhatsApp" type="tel" placeholder="0812-8899-0011" required />
            </div>
        </fieldset>

        {{-- Group 2: Business / Venue --}}
        <fieldset class="space-y-4 rounded-panel border border-line bg-white p-5">
            <legend class="px-1 text-xs font-semibold tracking-wider text-forest uppercase">2. Profil Usaha &amp; Venue</legend>
            <x-ui.field name="business_name" label="Nama Venue atau Usaha" placeholder="Contoh: Arena Garuda Sport Center" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="partner_city" class="mb-1.5 block text-sm font-medium text-ink">Wilayah / Kecamatan (Banyuwangi)</label>
                    <select id="partner_city" name="city" required
                            class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">
                        <option value="">Pilih wilayah Banyuwangi</option>
                        @foreach (['Banyuwangi Kota', 'Rogojampi', 'Genteng', 'Srono', 'Muncar', 'Kalipuro', 'Kabat', 'Gambiran', 'Cluring', 'Glenmore', 'Pesanggaran'] as $area)
                            <option>{{ $area }}</option>
                        @endforeach
                    </select>
                </div>
                <x-ui.field name="venue_count" label="Jumlah Lapangan / Area" type="number" min="1" placeholder="Contoh: 4" />
            </div>
            <p class="text-xs text-muted">Saat ini SportSpace hanya menerima pendaftaran venue yang berlokasi di wilayah Kabupaten Banyuwangi.</p>

            <div>
                <span class="mb-2 block text-sm font-medium text-ink">Kategori Olahraga</span>
                <div class="flex flex-wrap gap-2">
                    @foreach (['Futsal', 'Mini Soccer', 'Badminton', 'Basket', 'Gym'] as $cat)
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-control border border-line bg-paper px-3 py-2 text-xs font-medium text-ink transition-colors duration-150 hover:border-forest">
                            <input type="checkbox" class="size-3.5 accent-deep"> {{ $cat }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="business_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat Singkat Venue</label>
                <textarea id="business_address" rows="2" required placeholder="Jalan, kecamatan, dan patokan lokasi..."
                          class="w-full rounded-control border border-line bg-white p-3 text-sm text-ink placeholder:text-muted/65 transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none"></textarea>
            </div>
        </fieldset>

        {{-- Group 3: Account Security --}}
        <fieldset class="space-y-4 rounded-panel border border-line bg-white p-5">
            <legend class="px-1 text-xs font-semibold tracking-wider text-forest uppercase">3. Keamanan Akun</legend>
            <x-ui.password-field
                id="partner_password"
                name="password"
                label="Kata Sandi"
                placeholder="Minimal 8 karakter"
                autocomplete="new-password"
                :requirements="true"
                required
            />
            <label class="flex cursor-pointer items-start gap-2.5 text-sm text-muted">
                <input type="checkbox" required class="mt-0.5 size-4 rounded border-line accent-deep">
                <span>Saya menyatakan data venue di atas benar dan bersedia melalui verifikasi administratif SportSpace.</span>
            </label>
        </fieldset>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
            Kirim Pengajuan Mitra <x-ui.icon name="arrow-right" size="size-4" />
        </x-ui.button>
    </form>

    <div class="mt-6 space-y-2 border-t border-line pt-5 text-sm text-muted">
        <p>Sudah terdaftar sebagai mitra? <a href="{{ url('/login/mitra') }}" class="font-semibold text-forest transition-colors hover:text-deep">Masuk sebagai Mitra</a></p>
        <p>Mendaftar sebagai pelanggan? <a href="{{ url('/register') }}" class="font-semibold text-forest transition-colors hover:text-deep">Daftar akun pelanggan &rarr;</a></p>
    </div>
@endsection
