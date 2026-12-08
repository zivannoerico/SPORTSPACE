@extends('layouts.auth')

@section('title', 'Masuk Pelanggan')
@section('aside_badge', 'Pelanggan')
@section('aside_eyebrow', 'Akses cepat ke semua venue')
@section('aside_title', 'Lapangan favoritmu, selalu siap dipesan.')
@section('aside_text', 'Masuk untuk melihat jadwal booking, mengunggah bukti transfer, dan menemukan venue futsal, mini soccer, badminton, basket, hingga gym.')
@section('aside_image', 'images/venues/futsal.jpg')
@section('aside_alt', 'Lapangan futsal indoor SportSpace')

@section('aside_highlights')
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> Riwayat &amp; status booking terpantau jelas</li>
    <li class="flex items-center gap-2.5"><x-ui.icon name="check" size="size-4" class="text-sport" /> 5 kategori olahraga di wilayah Kabupaten Banyuwangi</li>
@endsection

@section('content')
    {{-- Role context switcher --}}
    <div class="mb-7 inline-flex rounded-control border border-line bg-mist p-1 text-xs font-semibold">
        <span aria-current="page" class="rounded-[0.45rem] bg-deep px-3.5 py-1.5 text-paper shadow-xs">Pelanggan</span>
        <a href="{{ url('/login/mitra') }}" class="rounded-[0.45rem] px-3.5 py-1.5 text-muted transition-colors duration-150 hover:text-deep">Mitra Venue</a>
    </div>

    <h1 class="t-title">Selamat Datang Kembali</h1>
    <p class="t-meta mt-2">Masuk ke akun pelanggan SportSpace untuk melanjutkan pemesanan lapanganmu.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
        @csrf

        @if ($errors->any())
            <x-ui.alert tone="danger" title="Gagal masuk">
                {{ $errors->first() }}
            </x-ui.alert>
        @endif

        <x-ui.field
            name="email"
            label="Alamat Email"
            type="email"
            :value="old('email')"
            :error="$errors->first('email')"
            placeholder="nama@email.com"
            autocomplete="email"
            required
        />

        <x-ui.password-field
            id="login_password"
            name="password"
            label="Kata Sandi"
            placeholder="Masukkan kata sandi"
            autocomplete="current-password"
            required
        >
            <x-slot:action>
                <a href="#" class="text-xs font-medium text-forest transition-colors hover:text-deep">Lupa kata sandi?</a>
            </x-slot:action>
        </x-ui.password-field>

        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink select-none">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-line accent-deep">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
            Masuk ke Akun <x-ui.icon name="arrow-right" size="size-4" />
        </x-ui.button>
    </form>

    <div class="mt-7 space-y-3 border-t border-line pt-6 text-sm text-muted">
        <p>
            Belum punya akun pelanggan?
            <a href="{{ url('/register') }}" class="font-semibold text-forest transition-colors hover:text-deep">Daftar sekarang</a>
        </p>
        <p>
            Pemilik atau pengelola venue?
            <a href="{{ url('/login/mitra') }}" class="font-semibold text-forest transition-colors hover:text-deep">Masuk sebagai Mitra &rarr;</a>
        </p>
    </div>

    <div class="mt-6 rounded-panel border border-line bg-white p-4">
        <p class="text-[11px] font-semibold tracking-wider text-muted uppercase">Pratinjau Dashboard (Demo UI)</p>
        <div class="mt-2.5 flex flex-wrap gap-2">
            <x-ui.button href="{{ url('/customer') }}" variant="outline" size="sm">Customer</x-ui.button>
            <x-ui.button href="{{ url('/partner') }}" variant="outline" size="sm">Mitra Venue</x-ui.button>
            <x-ui.button href="{{ url('/admin') }}" variant="outline" size="sm">Super Admin</x-ui.button>
        </div>
    </div>
@endsection
