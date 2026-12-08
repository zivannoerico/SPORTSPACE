@extends('layouts.partner')

@section('title', 'Rekening Pembayaran Venue')
@section('page_title', 'Rekening Pembayaran')
@section('page_subtitle', 'Kelola rekening tujuan transfer yang tampil ke pelanggan saat pembayaran booking.')

@section('content')
    @include('pages.partner.partials.venue-selector', ['routeName' => 'partner.payment'])

    @if (! $activeVenue)
        <x-ui.empty-state title="Belum ada venue terdaftar" description="Buat dan ajukan venue terlebih dahulu sebelum menambahkan rekening pembayaran." />
    @else
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="space-y-6">
                <div class="rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
                    <h2 class="font-display text-lg font-bold text-ink">Tambah Rekening Tujuan Transfer</h2>
                    <p class="mt-1 text-xs text-muted">Pastikan nomor rekening valid dan sesuai dengan pemilik venue. Perubahan tidak memengaruhi snapshot transaksi lama.</p>
                    <form method="POST" action="{{ route('partner.venues.payment-accounts.store', $activeVenue) }}" class="mt-5 space-y-4">
                        @csrf
                        <x-ui.field name="bank_name" label="Nama Bank / E-Wallet" :value="old('bank_name')" placeholder="BCA / BRI / Mandiri / QRIS" required />
                        <x-ui.field name="account_number" label="Nomor Rekening" :value="old('account_number')" placeholder="1234567890" required />
                        <x-ui.field name="account_holder" label="Atas Nama" :value="old('account_holder')" placeholder="CV Sport Arena Banyuwangi" required />
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="account_status" class="mb-1.5 block text-sm font-medium text-ink">Status</label>
                                <select id="account_status" name="status" class="h-11 w-full rounded-control border border-line bg-white px-3.5 text-sm text-ink focus:border-forest focus:outline-none">
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>
                            <label class="flex items-center gap-2 pt-6 text-xs font-semibold text-ink">
                                <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary', $accounts->isEmpty())) class="size-4 accent-deep" />
                                Jadikan rekening utama
                            </label>
                        </div>
                        <x-ui.button type="submit" variant="primary" :disabled="$activeVenue->status !== 'approved'">Simpan Rekening</x-ui.button>
                    </form>
                </div>

                <div class="rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
                    <h3 class="font-display text-base font-bold text-ink">Daftar Rekening Terdaftar</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($accounts as $account)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-ink/10 bg-sand/70 p-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-display text-sm font-bold text-ink">{{ $account->bank_name }}</span>
                                        @if ($account->is_primary)
                                            <x-ui.badge tone="success">Utama</x-ui.badge>
                                        @endif
                                        <x-ui.badge :tone="$account->status === 'active' ? 'info' : 'neutral'">
                                            {{ $account->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </x-ui.badge>
                                    </div>
                                    <p class="mt-1 font-mono text-sm font-semibold text-ink">{{ $account->account_number }}</p>
                                    <p class="text-xs text-muted">a.n. {{ $account->account_holder }}</p>
                                </div>

                                @if ($activeVenue->status === 'approved')
                                    <div class="flex items-center gap-2">
                                        @if (! $account->is_primary)
                                            <form method="POST" action="{{ route('partner.venues.payment-accounts.update', [$activeVenue, $account]) }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="bank_name" value="{{ $account->bank_name }}">
                                                <input type="hidden" name="account_number" value="{{ $account->account_number }}">
                                                <input type="hidden" name="account_holder" value="{{ $account->account_holder }}">
                                                <input type="hidden" name="status" value="active">
                                                <input type="hidden" name="is_primary" value="1">
                                                <x-ui.button type="submit" variant="outline" size="sm">Jadikan Utama</x-ui.button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('partner.venues.payment-accounts.destroy', [$activeVenue, $account]) }}" onsubmit="return confirm('Hapus rekening pembayaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.button type="submit" variant="ghost" size="sm">Hapus</x-ui.button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-muted">Belum ada rekening pembayaran terdaftar untuk venue ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="h-fit rounded-2xl border border-ink/10 bg-deep p-6 text-white shadow-soft">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-lime">Pratinjau Instruksi ke Pelanggan</p>
                <h3 class="mt-2 font-display text-xl font-bold">{{ $activeVenue->name }}</h3>
                @if ($primaryAccount)
                    <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-5 text-sm">
                        <p class="text-white/70">Silakan transfer ke rekening resmi venue:</p>
                        <p class="mt-2 font-display text-2xl font-extrabold text-lime">{{ $primaryAccount->bank_name }} • {{ $primaryAccount->account_number }}</p>
                        <p class="mt-1 text-white/80">a.n. {{ $primaryAccount->account_holder }}</p>
                    </div>
                @else
                    <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-white/75">
                        Tambahkan minimal satu rekening aktif agar pelanggan dapat melihat instruksi transfer saat memesan.
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
