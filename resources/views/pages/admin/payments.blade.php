@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('page_title', 'Antrean Verifikasi Pembayaran')
@section('page_subtitle', 'Periksa bukti transfer manual pelanggan sebelum mengonfirmasi booking.')

@section('content')
    <div id="action-feedback" hidden class="mb-5 rounded-panel border border-forest/30 bg-sport/30 p-4 text-sm font-medium text-deep"></div>

    <div class="space-y-4">
        @foreach ([
            ['SS-20261211-0518', 'Bima Saputra', 'Blambangan Mini Soccer Park · Pitch 1', 'Rp355.000', 'Mandiri · 11 Des 2026 · 10.12 WIB'],
            ['SS-20261212-0609', 'Dina Kartika', 'Verve Performance Gym · Monthly All-Access', 'Rp355.000', 'BCA · 11 Des 2026 · 09.45 WIB'],
            ['SS-20261212-0614', 'Farhan Akbar', 'Arena Garuda Futsal · Lapangan A', 'Rp245.000', 'BCA · 11 Des 2026 · 09.10 WIB'],
            ['SS-20261213-0625', 'Nadia Putri', 'Smash Point Badminton Hall · Court 3', 'Rp105.000', 'BNI · 11 Des 2026 · 08.30 WIB'],
        ] as [$code, $cust, $item, $amount, $meta])
            <article class="flex flex-col justify-between gap-4 rounded-panel border border-line bg-white p-5 lg:flex-row lg:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-semibold text-deep">{{ $code }}</span>
                        <x-ui.badge tone="warning">Menunggu Verifikasi</x-ui.badge>
                    </div>
                    <h2 class="t-heading mt-1">{{ $cust }} — <span class="text-forest">{{ $amount }}</span></h2>
                    <p class="t-meta mt-0.5 text-xs">{{ $item }} · Diunggah via {{ $meta }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.button type="button" variant="outline" size="sm" data-modal-open="proof-preview-modal">
                        Lihat Bukti
                    </x-ui.button>
                    <x-ui.button type="button" variant="primary" size="sm"
                                 data-action-toast="Simulasi: Pembayaran {{ $code }} disetujui — booking terkonfirmasi (frontend only).">
                        <x-ui.icon name="check" size="size-4" /> Setujui
                    </x-ui.button>
                    <x-ui.button type="button" variant="outline" size="sm" class="!border-red-300 !text-red-800 hover:!bg-red-50"
                                 data-modal-open="reject-payment-modal">
                        Tolak
                    </x-ui.button>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Sample Proof Preview Modal --}}
    <x-ui.modal id="proof-preview-modal" title="Pratinjau Bukti Transfer (Contoh)" size="md">
        <div class="rounded-panel border border-line bg-paper p-5">
            <div class="flex items-center justify-between border-b border-line pb-3 text-xs text-muted">
                <span class="font-semibold text-deep">BUKTI TRANSFER BANK (SAMPEL UI)</span>
                <span>11 Des 2026 · 10:12 WIB</span>
            </div>
            <dl class="mt-4 space-y-2.5 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Status</dt><dd class="font-semibold text-forest">BERHASIL</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Pengirim</dt><dd class="font-medium text-deep">BIMA SAPUTRA</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Tujuan</dt><dd class="font-medium text-deep">Blambangan Sport Park (Mandiri)</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Berita</dt><dd class="font-mono text-xs text-deep">SS-20261211-0518</dd></div>
                <div class="flex justify-between border-t border-line pt-2.5"><dt class="text-muted">Nominal</dt><dd class="font-display text-lg font-semibold text-deep">Rp355.000</dd></div>
            </dl>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Tutup</x-ui.button>
            <x-ui.button type="button" variant="primary" size="sm"
                         data-action-toast="Simulasi: Pembayaran SS-20261211-0518 disetujui (frontend only).">
                Setujui Pembayaran
            </x-ui.button>
        </div>
    </x-ui.modal>

    {{-- Reject Reason Modal --}}
    <x-ui.modal id="reject-payment-modal" title="Tolak Bukti Pembayaran" size="sm">
        <form data-demo-form novalidate class="space-y-4">
            <p class="text-sm text-muted">Pilih atau tulis alasan penolakan agar pelanggan dapat mengunggah ulang bukti yang benar.</p>
            <div>
                <label for="rej_pay_select" class="mb-1.5 block text-sm font-medium text-ink">Kategori Alasan</label>
                <select id="rej_pay_select" class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                    <option>Nominal transfer tidak sesuai tagihan</option>
                    <option>Gambar bukti transfer buram / terpotong</option>
                    <option>Rekening tujuan tidak sesuai</option>
                    <option>Lainnya</option>
                </select>
            </div>
            <div>
                <label for="rej_pay_note" class="mb-1.5 block text-sm font-medium text-ink">Catatan tambahan</label>
                <textarea id="rej_pay_note" rows="2" required placeholder="Tulis penjelasan singkat untuk pelanggan..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
                <x-ui.button type="button" variant="primary" size="sm" class="!bg-danger hover:!bg-red-800"
                             data-action-toast="Simulasi: Bukti pembayaran ditolak dengan alasan tercatat (frontend only).">
                    Tolak Pembayaran
                </x-ui.button>
            </div>
        </form>
    </x-ui.modal>
@endsection
