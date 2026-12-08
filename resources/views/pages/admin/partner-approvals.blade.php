@extends('layouts.admin')

@section('title', 'Persetujuan Mitra')
@section('page_title', 'Persetujuan Pengajuan Mitra')
@section('page_subtitle', 'Tinjau data usaha dan penanggung jawab sebelum mengaktifkan akun mitra.')

@section('content')
    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    @if ($partners->isEmpty())
        <x-ui.empty-state title="Belum ada pengajuan mitra" description="Pengajuan mitra baru dari /register/mitra akan muncul di halaman ini." />
    @else
        <div class="space-y-4">
            @foreach ($partners as $p)
                @php
                    $tone = match ($p->status) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'neutral',
                    };
                    $statusLabel = match ($p->status) {
                        'approved' => 'Disetujui',
                        'pending' => 'Menunggu Review',
                        'rejected' => 'Ditolak',
                        default => 'Ditangguhkan',
                    };
                @endphp
                <article class="flex flex-col justify-between gap-4 rounded-panel border border-line bg-white p-6 lg:flex-row lg:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="t-heading">{{ $p->business_name }}</h2>
                            <x-ui.badge :tone="$tone">{{ $statusLabel }}</x-ui.badge>
                        </div>
                        <p class="mt-1 text-sm text-ink">Penanggung jawab: <strong>{{ $p->user?->name }}</strong> ({{ $p->user?->email }} · {{ $p->whatsapp_number }})</p>
                        <p class="t-meta mt-1 text-xs">Wilayah: {{ $p->district }}, Banyuwangi · Jumlah venue: {{ $p->venues->count() }}</p>
                        @if ($p->status === 'rejected' && $p->rejection_reason)
                            <p class="mt-2 text-xs text-danger">Alasan penolakan: {{ $p->rejection_reason }}</p>
                        @endif
                    </div>

                    @if ($p->status === 'pending')
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('admin.partners.approve', $p) }}">
                                @csrf
                                <x-ui.button type="submit" variant="primary" size="sm">
                                    <x-ui.icon name="check" size="size-4" /> Setujui
                                </x-ui.button>
                            </form>
                            <x-ui.button type="button" variant="outline" size="sm" class="!border-red-300 !text-red-800 hover:!bg-red-50"
                                         data-modal-open="reject-partner-{{ $p->id }}">
                                Tolak
                            </x-ui.button>
                        </div>
                    @endif
                </article>

                @if ($p->status === 'pending')
                    <x-ui.modal id="reject-partner-{{ $p->id }}" title="Tolak Pengajuan Mitra — {{ $p->business_name }}" size="sm">
                        <form method="POST" action="{{ route('admin.partners.reject', $p) }}" class="space-y-4">
                            @csrf
                            <p class="text-sm text-muted">Berikan alasan penolakan agar pendaftar dapat melengkapi data yang kurang.</p>
                            <div>
                                <label for="rej_partner_{{ $p->id }}" class="mb-1.5 block text-sm font-medium text-ink">Alasan penolakan</label>
                                <textarea id="rej_partner_{{ $p->id }}" name="rejection_reason" rows="3" required minlength="10" placeholder="Minimal 10 karakter..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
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
