@extends('layouts.auth')

@section('title', 'Masuk Mitra Venue')
@section('aside_badge', 'Portal Mitra')
@section('aside_eyebrow', 'Manajemen venue terpadu')
@section('aside_title', 'Pantau jadwal, fasilitas, dan pesanan dalam satu dashboard.')
@section('aside_text', 'Dirancang khusus untuk pemilik dan pengelola venue futsal, mini soccer, badminton, basket, maupun gym.')
@section('aside_image', 'images/venues/mini-soccer.jpg')
@section('aside_alt', 'Lapangan mini soccer mitra SportSpace')

@section('aside_highlights')
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> Atur jam operasional &amp; blokir jadwal perawatan</li>
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> Pantau status pembayaran dan laporan performa venue</li>
@endsection

@section('content')
    {{-- Role context switcher --}}
    <div class="mb-7 inline-flex rounded-control border border-line bg-mist p-1 text-xs font-semibold">
        <a href="{{ url('/login') }}" class="rounded-[0.45rem] px-3.5 py-1.5 text-muted transition-colors duration-150 hover:text-deep">Pelanggan</a>
        <span aria-current="page" class="rounded-[0.45rem] bg-deep px-3.5 py-1.5 text-paper shadow-xs">Mitra Venue</span>
    </div>

    <h1 class="t-title">Selamat Datang Kembali, Mitra.</h1>
    <p class="t-meta mt-2">Kelola venue olahraga dan pantau aktivitas pemesanan melalui SportSpace.</p>

    <form data-demo-form novalidate class="mt-7 space-y-5">
        <div data-demo-error hidden>
            <x-ui.alert tone="danger" title="Data login belum lengkap">
                Masukkan email usaha terdaftar dan kata sandi akun mitra.
            </x-ui.alert>
        </div>

        <div data-demo-feedback hidden>
            <x-ui.alert tone="success" title="Validasi tampilan berhasil">
                Autentikasi backend belum aktif. Lanjut ke <a href="{{ url('/partner') }}" class="font-semibold underline">Dashboard Mitra</a>.
            </x-ui.alert>
        </div>

        <x-ui.field
            name="partner_email"
            label="Email Usaha / Pengelola"
            type="email"
            placeholder="owner@venue.id"
            autocomplete="email"
            required
        />

        <x-ui.password-field
            id="partner_login_password"
            name="password"
            label="Kata Sandi"
            placeholder="Masukkan kata sandi akun mitra"
            autocomplete="current-password"
            required
        >
            <x-slot:action>
                <a href="#" class="text-xs font-medium text-forest transition-colors hover:text-deep">Lupa kata sandi?</a>
            </x-slot:action>
        </x-ui.password-field>

        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink select-none">
            <input type="checkbox" class="size-4 rounded border-line accent-deep">
            <span>Tetap masuk di perangkat ini</span>
        </label>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
            Masuk ke Dashboard Mitra <x-ui.icon name="arrow-right" size="size-4" />
        </x-ui.button>
    </form>

    <div class="mt-7 space-y-2.5 border-t border-line pt-6 text-sm text-muted">
        <p>
            Belum bergabung sebagai mitra?
            <a href="{{ url('/register/mitra') }}" class="font-semibold text-forest transition-colors hover:text-deep">Ajukan pendaftaran mitra</a>
        </p>
        <p>
            Ingin memesan lapangan sebagai pelanggan?
            <a href="{{ url('/login') }}" class="font-semibold whitespace-nowrap text-forest transition-colors hover:text-deep">Masuk sebagai Pelanggan &rarr;</a>
        </p>
    </div>
@endsection
