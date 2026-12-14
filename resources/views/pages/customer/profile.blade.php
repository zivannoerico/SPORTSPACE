@extends('layouts.customer')

@section('title', 'Profil Customer')
@section('page_title', 'Profil & Keamanan Akun')
@section('page_subtitle', 'Kelola informasi pribadi, kontak, dan kata sandi akunmu.')

@section('content')
    @php
        $account = $user ?? auth()->user();
    @endphp

    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Edit Profile --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Informasi Pribadi &amp; Kontak</h2>
            <p class="t-meta mt-1 text-xs">Data ini digunakan saat membuat pemesanan baru.</p>

            <form method="POST" action="{{ route('customer.profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                <x-ui.field name="name" label="Nama Lengkap" :value="old('name', $account->name)" required />
                <x-ui.field name="email" label="Alamat Email" type="email" :value="old('email', $account->email)" required />
                <x-ui.field name="whatsapp_number" label="Nomor WhatsApp" type="tel" :value="old('whatsapp_number', $account->whatsapp_number)" required />

                <div class="pt-2">
                    <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </section>

        {{-- Change Password --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Ubah Kata Sandi</h2>
            <p class="t-meta mt-1 text-xs">Gunakan kombinasi huruf dan angka minimal 8 karakter.</p>

            <form method="POST" action="{{ route('customer.profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="name" value="{{ $account->name }}">
                <input type="hidden" name="email" value="{{ $account->email }}">
                <input type="hidden" name="whatsapp_number" value="{{ $account->whatsapp_number }}">

                @foreach ([
                    ['current_password', 'Kata Sandi Saat Ini'],
                    ['password', 'Kata Sandi Baru'],
                    ['password_confirmation', 'Konfirmasi Kata Sandi Baru'],
                ] as [$id, $label])
                    <div>
                        <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</label>
                        <div class="relative">
                            <input id="{{ $id }}" name="{{ $id }}" type="password" required placeholder="••••••••"
                                   class="h-11 w-full rounded-control border border-line bg-white pr-11 pl-3.5 text-base text-ink focus:border-forest">
                            <button type="button" data-password-toggle="{{ $id }}" aria-label="Lihat kata sandi"
                                    class="absolute top-1/2 right-2 grid size-8 -translate-y-1/2 place-items-center rounded-control text-muted hover:text-deep">
                                <span data-eye-show><x-ui.icon name="eye" size="size-4" /></span>
                                <span data-eye-hide class="hidden"><x-ui.icon name="eye-off" size="size-4" /></span>
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="pt-2">
                    <x-ui.button type="submit" variant="outline">Perbarui Kata Sandi</x-ui.button>
                </div>
            </form>
        </section>
    </div>
@endsection
