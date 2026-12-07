@extends('layouts.customer')

@section('title', 'Profil Customer')
@section('page_title', 'Profil & Keamanan Akun')
@section('page_subtitle', 'Kelola informasi pribadi, kontak, dan kata sandi akunmu.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Edit Profile --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Informasi Pribadi &amp; Kontak</h2>
            <p class="t-meta mt-1 text-xs">Data ini digunakan saat membuat pemesanan baru.</p>

            <form data-demo-form novalidate class="mt-6 space-y-4">
                <div data-demo-error hidden><x-ui.alert tone="danger">Nama lengkap dan email wajib diisi.</x-ui.alert></div>
                <div data-demo-feedback hidden><x-ui.alert tone="success">Perubahan profil disimpan (pratinjau UI).</x-ui.alert></div>

                <x-ui.field name="profile_name" label="Nama Lengkap" value="Raka Pratama" required />
                <x-ui.field name="profile_email" label="Alamat Email" type="email" value="raka.pratama@example.com" required />
                <x-ui.field name="profile_phone" label="Nomor WhatsApp" type="tel" value="0812-3456-7890" required />
                <x-ui.field name="profile_city" label="Wilayah Domisili (Banyuwangi)" value="Kecamatan Banyuwangi, Kabupaten Banyuwangi" />

                <div class="pt-2">
                    <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </section>

        {{-- Change Password --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Ubah Kata Sandi</h2>
            <p class="t-meta mt-1 text-xs">Gunakan kombinasi huruf dan angka minimal 8 karakter.</p>

            <form data-demo-form novalidate class="mt-6 space-y-4">
                <div data-demo-error hidden><x-ui.alert tone="danger">Lengkapi ketiga kolom kata sandi.</x-ui.alert></div>
                <div data-demo-feedback hidden><x-ui.alert tone="success">Kata sandi diperbarui (pratinjau UI).</x-ui.alert></div>

                @foreach ([
                    ['current_pw', 'Kata Sandi Saat Ini'],
                    ['new_pw', 'Kata Sandi Baru'],
                    ['confirm_pw', 'Konfirmasi Kata Sandi Baru'],
                ] as [$id, $label])
                    <div>
                        <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</label>
                        <div class="relative">
                            <input id="{{ $id }}" type="password" required placeholder="••••••••"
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
