@extends('layouts.auth')

@section('title', 'Masuk')
@section('aside_eyebrow', 'Selamat datang kembali')
@section('aside_title', 'Kelola jadwal main atau venue dalam satu tempat.')
@section('aside_image', 'images/venues/hero.jpg')

@section('content')
    <p class="t-eyebrow">Akun SportSpace</p>
    <h1 class="t-title mt-2">Masuk ke akunmu</h1>
    <p class="t-meta mt-2">Masukkan email dan kata sandi untuk mengakses dashboard.</p>

    <form data-demo-form novalidate class="mt-8 space-y-5">
        <div data-demo-error hidden>
            <x-ui.alert tone="danger" title="Periksa kembali data kamu">
                Email dan kata sandi wajib diisi sebelum melanjutkan.
            </x-ui.alert>
        </div>

        <div data-demo-feedback hidden>
            <x-ui.alert tone="success" title="Validasi antarmuka berhasil">
                Autentikasi backend belum aktif. Pilih pratinjau dashboard di bawah untuk melihat tampilan setiap role.
            </x-ui.alert>
        </div>

        <x-ui.field name="email" label="Alamat Email" type="email" placeholder="nama@email.com" autocomplete="email" required />

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="login_password" class="block text-sm font-medium text-ink">Kata Sandi</label>
                <a href="#" class="text-xs font-medium text-forest hover:text-deep">Lupa kata sandi?</a>
            </div>
            <div class="relative">
                <input id="login_password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required
                       class="h-11 w-full rounded-control border border-line bg-white pr-11 pl-3.5 text-base text-ink placeholder:text-muted/70 focus:border-forest">
                <button type="button" data-password-toggle="login_password" aria-label="Lihat kata sandi"
                        class="absolute top-1/2 right-2 grid size-8 -translate-y-1/2 place-items-center rounded-control text-muted hover:text-deep">
                    <span data-eye-show><x-ui.icon name="eye" size="size-4" /></span>
                    <span data-eye-hide class="hidden"><x-ui.icon name="eye-off" size="size-4" /></span>
                </button>
            </div>
        </div>

        <label class="flex items-center gap-2.5 text-sm text-ink">
            <input type="checkbox" class="size-4 rounded border-line accent-deep">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">Masuk</x-ui.button>
    </form>

    <div class="mt-8 border-t border-line pt-6 text-sm">
        <p class="text-muted">
            Belum punya akun?
            <a href="{{ url('/register') }}" class="font-semibold text-forest hover:text-deep">Daftar sebagai Pelanggan</a>
            atau
            <a href="{{ url('/register/mitra') }}" class="font-semibold text-forest hover:text-deep">Daftar Mitra</a>.
        </p>

        <div class="mt-5 rounded-panel border border-line bg-white p-4">
            <p class="text-xs font-semibold tracking-wider text-muted uppercase">Pratinjau Dashboard (Demo UI)</p>
            <div class="mt-2.5 flex flex-wrap gap-2">
                <x-ui.button href="{{ url('/customer') }}" variant="outline" size="sm">Customer</x-ui.button>
                <x-ui.button href="{{ url('/partner') }}" variant="outline" size="sm">Mitra Venue</x-ui.button>
                <x-ui.button href="{{ url('/admin') }}" variant="outline" size="sm">Super Admin</x-ui.button>
            </div>
        </div>
    </div>
@endsection
