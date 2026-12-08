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

    <form method="POST" action="{{ route('register.partner.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf

        @if ($errors->any())
            <x-ui.alert tone="danger" title="Periksa data pengajuan mitra">
                {{ $errors->first() }}
            </x-ui.alert>
        @endif

        {{-- Tahap 1: Akun Mitra --}}
        <fieldset class="space-y-4 rounded-panel border border-line bg-white p-5">
            <legend class="px-1 text-xs font-semibold tracking-wider text-forest uppercase">1. Informasi Akun Mitra</legend>
            <x-ui.field name="name" label="Nama Lengkap" :value="old('name')" :error="$errors->first('name')" placeholder="Contoh: Hendra Wijaya" autocomplete="name" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field name="email" label="Email Usaha" type="email" :value="old('email')" :error="$errors->first('email')" placeholder="owner@venue.id" autocomplete="email" required />
                <x-ui.field name="whatsapp_number" label="Nomor WhatsApp" type="tel" :value="old('whatsapp_number')" :error="$errors->first('whatsapp_number')" placeholder="0812-8899-0011" required />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.password-field
                    id="partner_password"
                    name="password"
                    label="Kata Sandi"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    :requirements="true"
                    required
                />
                <x-ui.password-field
                    id="partner_password_confirmation"
                    name="password_confirmation"
                    label="Konfirmasi Kata Sandi"
                    placeholder="Ulangi kata sandi"
                    autocomplete="new-password"
                    required
                />
            </div>
        </fieldset>

        {{-- Tahap 2: Informasi Venue (Banyuwangi) --}}
        <fieldset class="space-y-4 rounded-panel border border-line bg-white p-5">
            <legend class="px-1 text-xs font-semibold tracking-wider text-forest uppercase">2. Informasi Venue (Banyuwangi)</legend>
            <x-ui.field name="venue_name" label="Nama Venue" :value="old('venue_name')" :error="$errors->first('venue_name')" placeholder="Contoh: Arena Garuda Sport Center" required />

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="partner_district" class="mb-1.5 block text-sm font-medium text-ink">Kecamatan (Banyuwangi)</label>
                    <select id="partner_district" name="district" required
                            class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm text-ink transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">
                        <option value="">Pilih kecamatan Banyuwangi</option>
                        @foreach (($districts ?? config('sportspace.banyuwangi_districts', [])) as $area)
                            <option value="{{ $area }}" @selected(old('district') === $area)>{{ $area }}</option>
                        @endforeach
                    </select>
                </div>
                <x-ui.field name="starting_price" label="Harga Mulai (Rp)" type="number" min="0" :value="old('starting_price')" :error="$errors->first('starting_price')" placeholder="Contoh: 120000" required />
            </div>
            <p class="text-xs text-muted">Saat ini SportSpace hanya menerima pendaftaran venue yang berlokasi di wilayah Kabupaten Banyuwangi.</p>

            <div>
                <span class="mb-2 block text-sm font-medium text-ink">Kategori Olahraga</span>
                <div class="flex flex-wrap gap-2">
                    @foreach (($categories ?? []) as $cat)
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-control border border-line bg-paper px-3 py-2 text-xs font-medium text-ink transition-colors duration-150 hover:border-forest">
                            <input type="checkbox" name="sport_categories[]" value="{{ $cat->id }}" @checked(in_array($cat->id, old('sport_categories', []))) class="size-3.5 accent-deep">
                            {{ $cat->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="business_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat Lengkap Venue</label>
                <textarea id="business_address" name="address" rows="2" required placeholder="Jalan, desa/kelurahan, kecamatan, Kabupaten Banyuwangi..."
                          class="w-full rounded-control border border-line bg-white p-3 text-sm text-ink placeholder:text-muted/65 transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">{{ old('address') }}</textarea>
            </div>

            <div>
                <label for="venue_description" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi Venue</label>
                <textarea id="venue_description" name="description" rows="2" required placeholder="Jelaskan keunggulan venue, jenis lantai/lapangan, dan suasana bermain..."
                          class="w-full rounded-control border border-line bg-white p-3 text-sm text-ink placeholder:text-muted/65 transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <x-ui.field name="facilities" label="Fasilitas (pisahkan dengan koma)" :value="old('facilities')" placeholder="Parkir luas, Ruang ganti, Musala, Kantin" />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field name="latitude" label="Latitude (opsional)" :value="old('latitude')" placeholder="-8.2192" />
                <x-ui.field name="longitude" label="Longitude (opsional)" :value="old('longitude')" placeholder="114.3691" />
            </div>
        </fieldset>

        {{-- Tahap 3: Foto Venue (1-8 foto, JPG/PNG/WebP, maks 2 MB) --}}
        <fieldset class="space-y-4 rounded-panel border border-line bg-white p-5" data-multi-upload>
            <legend class="px-1 text-xs font-semibold tracking-wider text-forest uppercase">3. Foto Venue (Min. 1, Maks. 8)</legend>
            <label class="flex cursor-pointer flex-col items-center justify-center rounded-control border-2 border-dashed border-line bg-paper/70 px-4 py-6 text-center transition-colors hover:border-forest">
                <x-ui.icon name="upload" size="size-6" class="text-forest" />
                <span class="mt-2 text-sm font-semibold text-deep">Pilih foto fasilitas venue</span>
                <span class="mt-1 text-xs text-muted">Format JPG, JPEG, PNG, WebP · Maks. 2 MB per foto (1–8 foto)</span>
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-multi-upload-input class="sr-only" required>
            </label>
            <div data-multi-upload-list class="grid grid-cols-2 gap-3 sm:grid-cols-3" hidden></div>

            <label class="flex cursor-pointer items-start gap-2.5 text-sm text-muted">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required class="mt-0.5 size-4 rounded border-line accent-deep">
                <span>Saya menyatakan data venue di atas benar dan bersedia melalui verifikasi administratif SportSpace.</span>
            </label>
        </fieldset>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
            Kirim Pengajuan Mitra <x-ui.icon name="arrow-right" size="size-4" />
        </x-ui.button>
    </form>

    <div class="mt-6 space-y-2 border-t border-line pt-5 text-sm text-muted">
        <p>Sudah terdaftar sebagai mitra? <a href="{{ route('login.partner') }}" class="font-semibold text-forest transition-colors hover:text-deep">Masuk sebagai Mitra</a></p>
        <p>Mendaftar sebagai pelanggan? <a href="{{ route('register') }}" class="font-semibold text-forest transition-colors hover:text-deep">Daftar akun pelanggan &rarr;</a></p>
    </div>
@endsection
