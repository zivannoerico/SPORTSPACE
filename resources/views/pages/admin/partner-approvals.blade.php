@extends('layouts.admin')

@section('title', 'Persetujuan Mitra')
@section('page_title', 'Persetujuan Pengajuan Mitra')
@section('page_subtitle', 'Tinjau data usaha dan penanggung jawab sebelum mengaktifkan akun mitra.')

@section('content')
    <div id="action-feedback" hidden class="mb-5 rounded-panel border border-forest/30 bg-sport/30 p-4 text-sm font-medium text-deep"></div>

    <div class="space-y-4">
        @foreach ([
            ['Griya Sport Genteng', 'Budi Hartono', 'budi@griyasport.id · 0813-4400-2211', 'Genteng, Banyuwangi', 'Badminton, Futsal', 'Menunggu Review', 'warning'],
            ['Puncak Mini Soccer Club', 'Arif Rahman', 'arif@puncakminisoccer.id · 0812-7700-9988', 'Glenmore, Banyuwangi', 'Mini Soccer', 'Menunggu Review', 'warning'],
            ['CoreLab Gym & Recovery', 'Melissa Tan', 'melissa@corelab.id · 0811-9080-7060', 'Rogojampi, Banyuwangi', 'Gym', 'Menunggu Review', 'warning'],
        ] as [$biz, $pic, $contact, $city, $cats, $st, $tone])
            <article class="flex flex-col justify-between gap-4 rounded-panel border border-line bg-white p-6 lg:flex-row lg:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="t-heading">{{ $biz }}</h2>
                        <x-ui.badge :tone="$tone">{{ $st }}</x-ui.badge>
                    </div>
                    <p class="mt-1 text-sm text-ink">Penanggung jawab: <strong>{{ $pic }}</strong> ({{ $contact }})</p>
                    <p class="t-meta mt-1 text-xs">Wilayah: {{ $city }} · Kategori diajukan: {{ $cats }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.button type="button" variant="primary" size="sm"
                                 data-action-toast="Simulasi: Pengajuan mitra '{{ $biz }}' disetujui (frontend only).">
                        <x-ui.icon name="check" size="size-4" /> Setujui
                    </x-ui.button>
                    <x-ui.button type="button" variant="outline" size="sm" class="!border-red-300 !text-red-800 hover:!bg-red-50"
                                 data-modal-open="reject-partner-modal">
                        Tolak
                    </x-ui.button>
                </div>
            </article>
        @endforeach
    </div>

    <x-ui.modal id="reject-partner-modal" title="Tolak Pengajuan Mitra" size="sm">
        <p class="text-sm text-muted">Berikan alasan penolakan agar pendaftar dapat melengkapi data yang kurang.</p>
        <div class="mt-4">
            <label for="rej_partner_reason" class="mb-1.5 block text-sm font-medium text-ink">Alasan penolakan</label>
            <textarea id="rej_partner_reason" rows="3" placeholder="Contoh: Alamat usaha belum lengkap..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
            <x-ui.button type="button" variant="primary" size="sm" class="!bg-danger hover:!bg-red-800"
                         data-action-toast="Simulasi: Penolakan pengajuan mitra dicatat (frontend only).">
                Kirim Penolakan
            </x-ui.button>
        </div>
    </x-ui.modal>
@endsection
