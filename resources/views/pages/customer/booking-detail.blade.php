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

    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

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
                        ['Pembayaran manual', 'Transfer ke rekening venue dan unggah bukti pembayaran', in_array($booking['raw_status'] ?? '', ['pending_verification', 'confirmed', 'completed'], true)],
                        ['Verifikasi pembayaran', 'Pemeriksaan kesesuaian nominal transfer oleh admin', in_array($booking['raw_status'] ?? '', ['confirmed', 'completed'], true)],
                        ['Booking terkonfirmasi', 'Siap digunakan sesuai jadwal di lokasi venue', in_array($booking['raw_status'] ?? '', ['confirmed', 'completed'], true)],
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

                @if (isset($bookingModel) && $bookingModel->statusHistories->isNotEmpty())
                    <div class="mt-6 border-t border-line pt-4">
                        <p class="text-xs font-semibold tracking-wider text-muted uppercase">Riwayat Perubahan Status</p>
                        <ul class="mt-3 space-y-2 text-xs text-muted">
                            @foreach ($bookingModel->statusHistories as $history)
                                <li class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-ink">
                                        <strong class="font-medium">{{ $history->new_status }}</strong>
                                        @if ($history->reason)
                                            — {{ $history->reason }}
                                        @endif
                                    </span>
                                    <span>{{ $history->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            {{-- Payment Proof Upload UI --}}
            <section class="rounded-panel border border-line bg-white p-6" data-upload-root>
                <h2 class="t-heading">Bukti Pembayaran Manual</h2>
                <p class="t-meta mt-1">Transfer ke rekening berikut lalu unggah foto atau tangkapan layar bukti transfer.</p>

                <div class="mt-4 rounded-control border border-line bg-paper p-4 text-sm">
                    <p class="text-xs font-semibold tracking-wider text-muted uppercase">Rekening Tujuan</p>
                    <p class="mt-1 font-semibold text-deep">{{ $booking['bank'] }}</p>
                    <p class="mt-1 text-xs text-muted">Nominal transfer: <strong class="text-deep">Rp{{ number_format($booking['total'], 0, ',', '.') }}</strong></p>
                    @if ($booking['raw_status'] === 'pending_payment' && isset($bookingModel) && $bookingModel->expires_at)
                        <p class="mt-1 text-xs text-amber-800">Batas pembayaran: <strong>{{ $bookingModel->expires_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</strong></p>
                    @endif
                </div>

                @if (! empty($booking['rejection_reason']))
                    <div class="mt-4">
                        <x-ui.alert tone="danger" title="Pembayaran ditolak">{{ $booking['rejection_reason'] }}</x-ui.alert>
                    </div>
                @endif

                @if (isset($bookingModel) && $bookingModel->payment?->proof_path)
                    <div class="mt-4">
                        <p class="mb-2 text-xs font-semibold tracking-wider text-muted uppercase">Bukti Terunggah</p>
                        <img src="{{ route('payments.proof', $bookingModel->payment) }}" alt="Bukti transfer {{ $booking['code'] }}"
                             class="max-h-64 w-full rounded-control border border-line object-contain bg-mist">
                    </div>
                @endif

                @if (in_array($booking['raw_status'] ?? '', ['pending_payment', 'rejected'], true))
                    <form method="POST" action="{{ route('customer.bookings.payment-proof.store', $booking['code']) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        <label class="flex cursor-pointer flex-col items-center justify-center rounded-panel border-2 border-dashed border-line bg-paper/70 px-6 py-8 text-center transition-colors hover:border-forest">
                            <x-ui.icon name="upload" size="size-6" class="text-forest" />
                            <span class="mt-2 text-sm font-semibold text-deep">Pilih gambar bukti transfer</span>
                            <span class="mt-1 text-xs text-muted" data-upload-name>Format JPG, PNG, atau WEBP (maks. 2 MB)</span>
                            <input type="file" name="proof" accept="image/jpeg,image/png,image/webp" data-upload-input class="sr-only" required>
                        </label>

                        <img data-upload-preview hidden alt="Pratinjau bukti transfer" class="max-h-56 w-full rounded-control border border-line object-contain bg-mist">

                        <x-ui.button type="submit" variant="primary">Kirim Bukti Pembayaran</x-ui.button>
                    </form>
                @endif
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

            @if (in_array($booking['raw_status'] ?? '', ['pending_payment', 'rejected'], true))
                <section class="rounded-panel border border-line bg-white p-6">
                    <h2 class="t-heading">Perlu membatalkan?</h2>
                    <p class="t-meta mt-1.5 text-xs">Pembatalan hanya tersedia sebelum pembayaran dikonfirmasi.</p>
                    <x-ui.button type="button" variant="outline" size="sm" class="mt-4 w-full !border-red-300 !text-red-800 hover:!bg-red-50" data-modal-open="cancel-booking-modal">
                        Batalkan Booking
                    </x-ui.button>
                </section>
            @endif
        </aside>
    </div>

    <x-ui.modal id="cancel-booking-modal" title="Konfirmasi Pembatalan Booking" size="sm">
        <form method="POST" action="{{ route('customer.bookings.cancel', $booking['code']) }}">
            @csrf
            <p class="text-sm text-muted">Kamu yakin ingin membatalkan booking <strong class="text-deep">{{ $booking['code'] }}</strong> di {{ $booking['venue'] }}?</p>
            <div class="mt-4">
                <label for="cancel_reason" class="mb-1.5 block text-sm font-medium text-ink">Alasan pembatalan</label>
                <textarea id="cancel_reason" name="reason" rows="2" required minlength="5" placeholder="Contoh: Jadwal tim berubah..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="sm" class="!bg-danger hover:!bg-red-800">
                    Ya, Batalkan
                </x-ui.button>
            </div>
        </form>
    </x-ui.modal>
@endsection
