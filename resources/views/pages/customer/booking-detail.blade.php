@extends('layouts.customer')

@section('title', 'Detail Booking ' . $booking['code'])
@section('page_title', 'Detail Booking')
@section('page_subtitle', 'Referensi ' . $booking['code'])

@section('header_actions')
    <x-ui.button href="{{ url('/customer/bookings') }}" variant="outline" size="sm">
        <x-ui.icon name="arrow-left" size="size-4" /> Kembali
    </x-ui.button>
@endsection

@section('content')
    @php
        $sp = $sports[$booking['sport']];
        $tone = match($booking['status']) {
            'confirmed' => 'success',
            'waiting_verification' => 'warning',
            'waiting_payment' => 'info',
            'cancelled' => 'danger',
            default => 'neutral',
        };
    @endphp

    <div id="action-feedback" hidden class="mb-5 rounded-panel border border-forest/30 bg-sport/30 p-4 text-sm font-medium text-deep"></div>

    <div class="grid gap-6 lg:grid-cols-[1.35fr_0.9fr] lg:items-start">
        <div class="space-y-6">
            {{-- Booking Summary Card --}}
            <section class="rounded-panel border border-line bg-white p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line pb-5">
                    <div>
                        <p class="font-mono text-xs text-muted">Kode Booking: {{ $booking['code'] }}</p>
                        <h1 class="t-title mt-1">{{ $booking['venue'] }}</h1>
                        <p class="t-meta mt-1 flex items-center gap-1.5"><x-ui.icon name="pin" size="size-4" /> {{ $booking['location'] }}</p>
                    </div>
                    <x-ui.badge :tone="$tone">{{ $booking['status_label'] }}</x-ui.badge>
                </div>

                <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="t-meta text-xs">Olahraga</dt>
                        <dd class="mt-1 font-medium text-deep">{{ $sp['name'] }}</dd>
                    </div>
                    <div>
                        <dt class="t-meta text-xs">Lapangan / Paket</dt>
                        <dd class="mt-1 font-medium text-deep">{{ $booking['court'] }}</dd>
                    </div>
                    <div>
                        <dt class="t-meta text-xs">Tanggal</dt>
                        <dd class="mt-1 font-medium text-deep">{{ $booking['date'] }}</dd>
                    </div>
                    <div>
                        <dt class="t-meta text-xs">Jadwal &amp; Durasi</dt>
                        <dd class="mt-1 font-medium text-deep">{{ $booking['time'] }} ({{ $booking['duration'] }})</dd>
                    </div>
                </dl>
            </section>

            {{-- Status Timeline --}}
            <section class="rounded-panel border border-line bg-white p-6">
                <h2 class="t-heading">Status Pemesanan</h2>
                <ol class="mt-5 space-y-4">
                    @foreach ([
                        ['Pesanan dibuat', 'Booking tercatat pada sistem dengan kode ' . $booking['code'], true],
                        ['Pembayaran manual', 'Transfer ke rekening venue dan unggah bukti pembayaran', in_array($booking['status'], ['waiting_verification', 'confirmed', 'completed'])],
                        ['Verifikasi pembayaran', 'Pemeriksaan kesesuaian nominal transfer oleh admin/mitra', in_array($booking['status'], ['confirmed', 'completed'])],
                        ['Booking terkonfirmasi', 'Siap digunakan sesuai jadwal di lokasi venue', in_array($booking['status'], ['confirmed', 'completed'])],
                    ] as [$stepTitle, $stepDesc, $done])
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full {{ $done ? 'bg-deep text-sport' : 'border border-line bg-mist text-muted' }}">
                                <x-ui.icon name="check" size="size-3.5" />
                            </span>
                            <div>
                                <p class="text-sm font-semibold {{ $done ? 'text-deep' : 'text-muted' }}">{{ $stepTitle }}</p>
                                <p class="text-xs text-muted">{{ $stepDesc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            {{-- Payment Proof Upload UI --}}
            <section class="rounded-panel border border-line bg-white p-6" data-upload-root>
                <h2 class="t-heading">Bukti Pembayaran Manual</h2>
                <p class="t-meta mt-1">Transfer ke rekening berikut lalu unggah foto atau tangkapan layar bukti transfer (pratinjau UI).</p>

                <div class="mt-4 rounded-control border border-line bg-paper p-4 text-sm">
                    <p class="text-xs font-semibold tracking-wider text-muted uppercase">Rekening Tujuan</p>
                    <p class="mt-1 font-semibold text-deep">{{ $booking['bank'] }}</p>
                    <p class="mt-1 text-xs text-muted">Nominal transfer: <strong class="text-deep">Rp{{ number_format($booking['total'], 0, ',', '.') }}</strong></p>
                </div>

                <form data-demo-form class="mt-5 space-y-4">
                    <label class="flex cursor-pointer flex-col items-center justify-center rounded-panel border-2 border-dashed border-line bg-paper/70 px-6 py-8 text-center transition-colors hover:border-forest">
                        <x-ui.icon name="upload" size="size-6" class="text-forest" />
                        <span class="mt-2 text-sm font-semibold text-deep">Pilih gambar bukti transfer</span>
                        <span class="mt-1 text-xs text-muted" data-upload-name>Format JPG, PNG, atau WEBP (maks. 2 MB)</span>
                        <input type="file" accept="image/*" data-upload-input class="sr-only" required>
                    </label>

                    <img data-upload-preview hidden alt="Pratinjau bukti transfer" class="max-h-56 w-full rounded-control border border-line object-contain bg-mist">

                    <div data-demo-error hidden>
                        <x-ui.alert tone="danger">Pilih file bukti transfer terlebih dahulu.</x-ui.alert>
                    </div>
                    <div data-demo-feedback hidden>
                        <x-ui.alert tone="success" title="Bukti transfer siap dikirim (contoh UI)">
                            Status akan berubah menjadi Menunggu Verifikasi saat backend aktif.
                        </x-ui.alert>
                    </div>

                    <x-ui.button type="submit" variant="primary">Kirim Bukti Pembayaran</x-ui.button>
                </form>
            </section>
        </div>

        {{-- Right Column: Price Breakdown & Cancel UI --}}
        <aside class="space-y-6">
            <section class="rounded-panel border border-line bg-white p-6">
                <h2 class="t-heading">Rincian Biaya</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-muted">Biaya sewa / akses</dt>
                        <dd class="font-medium text-ink">Rp{{ number_format($booking['price'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted">Biaya layanan</dt>
                        <dd class="font-medium text-ink">Rp{{ number_format($booking['fee'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-line pt-3 text-base font-semibold text-deep">
                        <dt>Total</dt>
                        <dd class="font-display">Rp{{ number_format($booking['total'], 0, ',', '.') }}</dd>
                    </div>
                </dl>
                <p class="mt-3 text-xs text-muted">Status pembayaran: <strong class="text-deep">{{ $booking['payment_status'] }}</strong></p>
            </section>

            @if (!in_array($booking['status'], ['completed', 'cancelled']))
                <section class="rounded-panel border border-line bg-white p-6">
                    <h2 class="t-heading">Perlu membatalkan?</h2>
                    <p class="t-meta mt-1.5 text-xs">Pengajuan pembatalan hanya contoh antarmuka dan belum mengubah data.</p>
                    <x-ui.button type="button" variant="outline" size="sm" class="mt-4 w-full !border-red-300 !text-red-800 hover:!bg-red-50" data-modal-open="cancel-booking-modal">
                        Batalkan Booking
                    </x-ui.button>
                </section>
            @endif
        </aside>
    </div>

    <x-ui.modal id="cancel-booking-modal" title="Konfirmasi Pembatalan Booking" size="sm">
        <p class="text-sm text-muted">Kamu yakin ingin membatalkan booking <strong class="text-deep">{{ $booking['code'] }}</strong> di {{ $booking['venue'] }}?</p>
        <div class="mt-4">
            <label for="cancel_reason" class="mb-1.5 block text-sm font-medium text-ink">Alasan pembatalan (opsional)</label>
            <textarea id="cancel_reason" rows="2" placeholder="Contoh: Jadwal tim berubah..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
            <x-ui.button type="button" variant="primary" size="sm" class="!bg-danger hover:!bg-red-800"
                         data-action-toast="Simulasi pembatalan tercatat (frontend only — tidak ada perubahan database).">
                Ya, Batalkan
            </x-ui.button>
        </div>
    </x-ui.modal>
@endsection
