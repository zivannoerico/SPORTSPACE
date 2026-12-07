@extends('layouts.auth')

@section('title', 'Daftar Pelanggan')
@section('aside_badge', 'Pelanggan')
@section('aside_eyebrow', 'Mulai bermain lebih mudah')
@section('aside_title', 'Satu akun untuk semua jadwal olahragamu.')
@section('aside_text', 'Bandingkan fasilitas venue, pilih jadwal bermain atau paket gym, dan pantau konfirmasi pembayaran dari satu dashboard.')
@section('aside_image', 'images/venues/badminton.jpg')
@section('aside_alt', 'Hall badminton indoor SportSpace')

@section('aside_highlights')
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> Pemesanan lapangan per jam &amp; paket gym</li>
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> Informasi fasilitas dan tarif yang transparan</li>
@endsection

@section('content')
    <p class="t-eyebrow">Pendaftaran pelanggan</p>
    <h1 class="t-title mt-2">Buat Akun SportSpace</h1>
    <p class="t-meta mt-2">Lengkapi data singkat di bawah ini untuk mulai memesan lapangan.</p>

    <form data-demo-form novalidate class="mt-7 space-y-4">
        <div data-demo-error hidden>
            <x-ui.alert tone="danger" title="Formulir belum lengkap">
                Periksa kolom yang ditandai dan pastikan kamu menyetujui syarat penggunaan.
            </x-ui.alert>
        </div>

        <div data-demo-feedback hidden>
            <x-ui.alert tone="success" title="Validasi tampilan berhasil">
                Data lolos pengecekan form frontend. Lihat <a href="{{ url('/customer') }}" class="font-semibold underline">Dashboard Customer</a>.
            </x-ui.alert>
        </div>

        <x-ui.field name="name" label="Nama Lengkap" placeholder="Contoh: Raka Pratama" autocomplete="name" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-ui.field name="email" label="Alamat Email" type="email" placeholder="raka@email.com" autocomplete="email" required />
            <x-ui.field name="phone" label="Nomor WhatsApp" type="tel" placeholder="0812-3456-7890" hint="Untuk info konfirmasi booking" required />
        </div>

        <x-ui.password-field
            id="reg_password"
            name="password"
            label="Kata Sandi"
            placeholder="Buat kata sandi yang kuat"
            autocomplete="new-password"
            :requirements="true"
            required
        />

        <x-ui.password-field
            id="reg_password_confirm"
            name="password_confirmation"
            label="Konfirmasi Kata Sandi"
            placeholder="Ulangi kata sandi"
            autocomplete="new-password"
            required
        />

        <label class="flex cursor-pointer items-start gap-2.5 pt-1 text-sm text-muted">
            <input type="checkbox" required class="mt-0.5 size-4 rounded border-line accent-deep">
            <span>Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi SportSpace.</span>
        </label>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
            Daftar Akun Pelanggan <x-ui.icon name="arrow-right" size="size-4" />
        </x-ui.button>
    </form>

    <div class="mt-7 space-y-2.5 border-t border-line pt-5 text-sm text-muted">
        <p>Sudah punya akun? <a href="{{ url('/login') }}" class="font-semibold text-forest transition-colors hover:text-deep">Masuk di sini</a></p>
        <p>Ingin mendaftarkan venue olahraga? <a href="{{ url('/register/mitra') }}" class="font-semibold text-forest transition-colors hover:text-deep">Daftar sebagai Mitra &rarr;</a></p>
    </div>
@endsection
