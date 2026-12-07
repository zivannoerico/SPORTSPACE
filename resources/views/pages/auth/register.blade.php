@extends('layouts.auth')

@section('title', 'Daftar Pelanggan')
@section('aside_eyebrow', 'Akun pelanggan')
@section('aside_title', 'Pesan lapangan & akses gym lebih praktis.')
@section('aside_text', 'Pantau riwayat booking, unggah bukti transfer, dan simpan venue favoritmu di satu akun.')
@section('aside_image', 'images/venues/badminton.jpg')

@section('content')
    <p class="t-eyebrow">Pendaftaran pelanggan</p>
    <h1 class="t-title mt-2">Buat akun SportSpace</h1>
    <p class="t-meta mt-2">Untuk pemain yang ingin mencari dan memesan lapangan atau akses gym.</p>

    <form data-demo-form novalidate class="mt-7 space-y-4">
        <div data-demo-error hidden>
            <x-ui.alert tone="danger" title="Formulir belum lengkap">
                Lengkapi semua kolom wajib dan setujui syarat penggunaan.
            </x-ui.alert>
        </div>
        <div data-demo-feedback hidden>
            <x-ui.alert tone="success" title="Contoh pendaftaran berhasil">
                Data lolos validasi tampilan. Lanjut ke <a href="{{ url('/customer') }}" class="font-semibold underline">Dashboard Customer</a>.
            </x-ui.alert>
        </div>

        <x-ui.field name="name" label="Nama Lengkap" placeholder="Contoh: Raka Pratama" required />
        <x-ui.field name="email" label="Alamat Email" type="email" placeholder="raka@email.com" required />
        <x-ui.field name="phone" label="Nomor WhatsApp" type="tel" placeholder="0812-3456-7890" required />

        <div>
            <label for="reg_password" class="mb-1.5 block text-sm font-medium text-ink">Kata Sandi</label>
            <div class="relative">
                <input id="reg_password" name="password" type="password" placeholder="Minimal 8 karakter" required
                       class="h-11 w-full rounded-control border border-line bg-white pr-11 pl-3.5 text-base text-ink placeholder:text-muted/70 focus:border-forest">
                <button type="button" data-password-toggle="reg_password" aria-label="Lihat kata sandi"
                        class="absolute top-1/2 right-2 grid size-8 -translate-y-1/2 place-items-center rounded-control text-muted hover:text-deep">
                    <span data-eye-show><x-ui.icon name="eye" size="size-4" /></span>
                    <span data-eye-hide class="hidden"><x-ui.icon name="eye-off" size="size-4" /></span>
                </button>
            </div>
        </div>

        <div>
            <label for="reg_password_confirm" class="mb-1.5 block text-sm font-medium text-ink">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <input id="reg_password_confirm" name="password_confirmation" type="password" placeholder="Ulangi kata sandi" required
                       class="h-11 w-full rounded-control border border-line bg-white pr-11 pl-3.5 text-base text-ink placeholder:text-muted/70 focus:border-forest">
                <button type="button" data-password-toggle="reg_password_confirm" aria-label="Lihat kata sandi"
                        class="absolute top-1/2 right-2 grid size-8 -translate-y-1/2 place-items-center rounded-control text-muted hover:text-deep">
                    <span data-eye-show><x-ui.icon name="eye" size="size-4" /></span>
                    <span data-eye-hide class="hidden"><x-ui.icon name="eye-off" size="size-4" /></span>
                </button>
            </div>
        </div>

        <label class="flex items-start gap-2.5 text-sm text-muted">
            <input type="checkbox" required class="mt-1 size-4 rounded border-line accent-deep">
            <span>Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi SportSpace.</span>
        </label>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">Daftar Sekarang</x-ui.button>
    </form>

    <div class="mt-7 border-t border-line pt-5 text-sm text-muted">
        <p>Sudah punya akun? <a href="{{ url('/login') }}" class="font-semibold text-forest hover:text-deep">Masuk di sini</a></p>
        <p class="mt-2">Pemilik venue olahraga? <a href="{{ url('/register/mitra') }}" class="font-semibold text-forest hover:text-deep">Daftar sebagai Mitra &rarr;</a></p>
    </div>
@endsection
