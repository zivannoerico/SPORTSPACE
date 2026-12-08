@extends('layouts.admin')

@section('title', 'Persetujuan Venue')
@section('page_title', 'Persetujuan Pengajuan Venue')
@section('page_subtitle', 'Verifikasi foto, alamat, fasilitas, dan tarif sebelum venue tampil di katalog publik.')

@section('content')
    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    @if ($venues->isEmpty())
        <x-ui.empty-state title="Belum ada venue terdaftar" description="Pengajuan venue dari mitra akan muncul di sini." />
    @else
        <div class="grid gap-6 lg:grid-cols-2">
            @foreach ($venues as $v)
                @php
                    $primaryImg = $v->images->firstWhere('is_primary', true) ?? $v->images->first();
                    $imgSrc = $primaryImg
                        ? (str_starts_with($primaryImg->path, 'images/') ? asset($primaryImg->path) : asset('storage/' . $primaryImg->path))
                        : asset('images/venues/futsal.jpg');
                    $tone = match ($v->status) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'neutral',
                    };
                    $statusLabel = match ($v->status) {
                        'approved' => 'Disetujui',
                        'pending' => 'Menunggu Persetujuan',
                        'rejected' => 'Ditolak',
                        default => 'Nonaktif',
                    };
                @endphp
                <article class="flex flex-col overflow-hidden rounded-panel border border-line bg-white">
                    <div class="relative aspect-[16/9] bg-forest">
                        <img src="{{ $imgSrc }}" alt="{{ $v->name }}" class="size-full object-cover">
                        <x-ui.badge :tone="$tone" class="absolute top-3 left-3">{{ $statusLabel }}</x-ui.badge>
                        <x-ui.badge tone="accent" class="absolute top-3 right-3">{{ $v->sportCategories->pluck('name')->implode(', ') ?: 'Olahraga' }}</x-ui.badge>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="t-heading">{{ $v->name }}</h2>
                        <p class="t-meta mt-1 text-xs">Mitra: {{ $v->partner?->business_name }} ({{ $v->partner?->user?->name }}) · {{ $v->district }}, Banyuwangi</p>
                        <p class="mt-2 text-xs text-muted">{{ $v->address }}</p>
                        <p class="mt-2 text-sm font-medium text-deep">Mulai Rp{{ number_format((float) $v->starting_price, 0, ',', '.') }} · {{ $v->images->count() }} foto terunggah</p>

                        @if (!empty($v->facilities))
                            <ul class="mt-4 flex flex-wrap gap-2">
                                @foreach ($v->facilities as $f)
                                    <li class="rounded-full bg-mist px-2.5 py-1 text-xs text-ink">{{ $f }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($v->status === 'rejected' && $v->rejection_reason)
                            <p class="mt-3 text-xs text-danger">Alasan penolakan: {{ $v->rejection_reason }}</p>
                        @endif

                        @if ($v->status === 'pending')
                            <div class="mt-auto flex flex-wrap items-center gap-2 border-t border-line pt-5 mt-6">
                                <form method="POST" action="{{ route('admin.venues.approve', $v) }}">
                                    @csrf
                                    <x-ui.button type="submit" variant="primary" size="sm">
                                        <x-ui.icon name="check" size="size-4" /> Setujui Venue
                                    </x-ui.button>
                                </form>
                                <x-ui.button type="button" variant="outline" size="sm" class="!border-red-300 !text-red-800 hover:!bg-red-50"
                                             data-modal-open="reject-venue-{{ $v->id }}">
                                    Tolak Venue
                                </x-ui.button>
                            </div>
                        @endif
                    </div>
                </article>

                @if ($v->status === 'pending')
                    <x-ui.modal id="reject-venue-{{ $v->id }}" title="Tolak Venue — {{ $v->name }}" size="sm">
                        <form method="POST" action="{{ route('admin.venues.reject', $v) }}" class="space-y-4">
                            @csrf
                            <p class="text-sm text-muted">Tuliskan alasan penolakan agar mitra dapat memperbaiki data atau foto venue.</p>
                            <div>
                                <label for="rej_venue_{{ $v->id }}" class="mb-1.5 block text-sm font-medium text-ink">Alasan penolakan</label>
                                <textarea id="rej_venue_{{ $v->id }}" name="rejection_reason" rows="3" required minlength="10" placeholder="Minimal 10 karakter..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
                                <x-ui.button type="submit" variant="primary" size="sm" class="!bg-danger hover:!bg-red-800">Kirim Penolakan</x-ui.button>
                            </div>
                        </form>
                    </x-ui.modal>
                @endif
            @endforeach
        </div>
    @endif
@endsection
