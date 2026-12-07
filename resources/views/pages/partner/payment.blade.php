@extends('layouts.partner')

@section('title', 'Informasi Pembayaran')
@section('page_title', 'Informasi Rekening & Pembayaran')
@section('page_subtitle', 'Atur rekening penerimaan transfer manual dan pratinjau instruksi bagi pelanggan.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Detail Rekening Bank</h2>
            <p class="t-meta mt-1 text-xs">Rekening ini ditampilkan kepada pelanggan saat menyelesaikan pembayaran manual.</p>

            <form data-demo-form novalidate class="mt-6 space-y-4">
                <div data-demo-error hidden><x-ui.alert tone="danger">Lengkapi nama bank, nomor rekening, dan nama pemilik.</x-ui.alert></div>
                <div data-demo-feedback hidden><x-ui.alert tone="success">Informasi rekening diperbarui (pratinjau UI).</x-ui.alert></div>

                <div>
                    <label for="bank_name" class="mb-1.5 block text-sm font-medium text-ink">Nama Bank</label>
                    <select id="bank_name" required class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                        <option selected>Bank Central Asia (BCA)</option>
                        <option>Bank Mandiri</option>
                        <option>Bank Negara Indonesia (BNI)</option>
                        <option>Bank Rakyat Indonesia (BRI)</option>
                    </select>
                </div>

                <x-ui.field name="account_number" label="Nomor Rekening" value="5210 8841 90" required />
                <x-ui.field name="account_holder" label="Nama Pemilik Rekening" value="PT Arena Garuda Olahraga" required />

                <div>
                    <label for="pay_note" class="mb-1.5 block text-sm font-medium text-ink">Catatan Tambahan untuk Pelanggan</label>
                    <textarea id="pay_note" rows="3" class="w-full rounded-control border border-line bg-white p-3 text-sm">Mohon cantumkan kode booking pada berita transfer dan unggah bukti pembayaran maksimal 2 jam setelah pemesanan.</textarea>
                </div>

                <x-ui.button type="submit" variant="primary">Simpan Informasi Pembayaran</x-ui.button>
            </form>
        </section>

        {{-- Live Instruction Preview --}}
        <aside class="rounded-panel border border-line bg-deep p-6 text-paper">
            <p class="t-eyebrow !text-sport">Pratinjau instruksi pelanggan</p>
            <h2 class="t-heading mt-2 !text-paper">Instruksi Transfer Manual</h2>
            <p class="mt-2 text-xs text-paper/75">Tampilan yang akan dilihat pelanggan pada halaman detail booking:</p>

            <div class="mt-5 rounded-control bg-paper/10 p-4 text-sm">
                <p class="text-xs text-paper/65">Bank Tujuan</p>
                <p class="font-semibold text-paper">Bank Central Asia (BCA)</p>
                <p class="mt-3 text-xs text-paper/65">Nomor Rekening</p>
                <p class="font-mono text-lg font-semibold tracking-wider text-sport">5210 8841 90</p>
                <p class="mt-3 text-xs text-paper/65">Atas Nama</p>
                <p class="font-semibold text-paper">PT Arena Garuda Olahraga</p>
            </div>

            <p class="mt-4 text-xs leading-relaxed text-paper/75">
                Mohon cantumkan kode booking pada berita transfer dan unggah bukti pembayaran maksimal 2 jam setelah pemesanan.
            </p>
        </aside>
    </div>
@endsection
