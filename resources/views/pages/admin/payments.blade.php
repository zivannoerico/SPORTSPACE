@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('page_title', 'Antrean Verifikasi Pembayaran')
@section('page_subtitle', 'Periksa bukti transfer manual pelanggan sebelum mengonfirmasi booking.')

@section('content')
    @php
        $activeStatus = $status ?? 'pending_verification';
    @endphp

    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    <div class="mb-5 flex flex-wrap gap-2">
        @foreach ([
            'pending_verification' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'all' => 'Semua',
        ] as $st => $label)
            <a href="{{ route('admin.payments', ['status' => $st]) }}"
               class="inline-flex h-9 items-center rounded-full border px-4 text-xs font-medium transition-colors {{ $activeStatus === $st ? 'border-deep bg-deep text-paper' : 'border-line bg-white text-ink hover:border-deep' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse ($payments ?? [] as $payment)
            @php
                $badgeTone = match($payment->status) {
                    'verified' => 'success',
                    'pending_verification' => 'warning',
                    'rejected' => 'danger',
                    default => 'neutral',
                };
                $badgeLabel = match($payment->status) {
                    'verified' => 'Terverifikasi',
                    'pending_verification' => 'Menunggu Verifikasi',
                    'rejected' => 'Ditolak',
                    default => 'Belum Dibayar',
                };
            @endphp
            <article class="flex flex-col justify-between gap-4 rounded-panel border border-line bg-white p-5 lg:flex-row lg:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-semibold text-deep">{{ $payment->booking?->booking_code }}</span>
                        <x-ui.badge :tone="$badgeTone">{{ $badgeLabel }}</x-ui.badge>
                    </div>
                    <h2 class="t-heading mt-1">
                        {{ $payment->booking?->customer?->name ?? '-' }} — <span class="text-forest">Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</span>
                    </h2>
                    <p class="t-meta mt-0.5 text-xs">
                        {{ $payment->booking?->venue?->name ?? '-' }} · {{ $payment->booking?->item_name_snapshot }} ·
                        {{ $payment->bank_name_snapshot }} {{ $payment->account_number_snapshot }}
                        @if ($payment->uploaded_at)
                            · Diunggah {{ $payment->uploaded_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        @endif
                    </p>
                    @if ($payment->rejection_reason)
                        <p class="mt-1.5 text-xs text-red-700">Alasan penolakan: {{ $payment->rejection_reason }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($payment->proof_path)
                        <x-ui.button href="{{ route('payments.proof', $payment) }}" target="_blank" variant="outline" size="sm">
                            Lihat Bukti
                        </x-ui.button>
                    @endif

                    @if ($payment->status === 'pending_verification')
                        <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" class="inline">
                            @csrf
                            <x-ui.button type="submit" variant="primary" size="sm">
                                <x-ui.icon name="check" size="size-4" /> Setujui
                            </x-ui.button>
                        </form>

                        <x-ui.button type="button" variant="outline" size="sm" class="!border-red-300 !text-red-800 hover:!bg-red-50"
                                     data-modal-open="reject-payment-{{ $payment->id }}">
                            Tolak
                        </x-ui.button>
                    @endif
                </div>
            </article>

            @if ($payment->status === 'pending_verification')
                <x-ui.modal id="reject-payment-{{ $payment->id }}" title="Alasan Penolakan Pembayaran" size="sm">
                    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                        @csrf
                        <p class="text-sm text-muted">Sertakan alasan penolakan untuk booking <strong>{{ $payment->booking?->booking_code }}</strong> agar customer dapat mengunggah bukti baru.</p>
                        <div class="mt-4">
                            <label for="reject_reason_{{ $payment->id }}" class="mb-1.5 block text-sm font-medium text-ink">Alasan penolakan</label>
                            <textarea id="reject_reason_{{ $payment->id }}" name="reason" rows="3" required minlength="5"
                                      placeholder="Contoh: Nominal transfer kurang atau foto bukti buram."
                                      class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
                        </div>
                        <div class="mt-6 flex justify-end gap-2">
                            <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
                            <x-ui.button type="submit" variant="primary" size="sm" class="!bg-danger hover:!bg-red-800">Kirim Penolakan</x-ui.button>
                        </div>
                    </form>
                </x-ui.modal>
            @endif
        @empty
            <x-ui.empty-state title="Tidak ada pembayaran pada status ini" description="Antrean verifikasi pembayaran saat ini kosong." />
        @endforelse
    </div>

    @if (isset($payments))
        <x-ui.pagination :paginator="$payments" />
    @endif
@endsection
