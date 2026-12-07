@extends('layouts.admin')

@section('title', 'Persetujuan Venue')
@section('page_title', 'Persetujuan Pengajuan Venue')
@section('page_subtitle', 'Verifikasi foto, alamat, fasilitas, dan model tarif sebelum venue tampil di katalog publik.')

@section('content')
    <div id="action-feedback" hidden class="mb-5 rounded-panel border border-forest/30 bg-sport/30 p-4 text-sm font-medium text-deep"></div>

    <div class="grid gap-6 lg:grid-cols-2">
        @foreach ([
            ['Verve Performance Gym — Kalipuro', 'Hendra Wijaya (Arena Garuda Group)', 'Gym', 'Kecamatan Kalipuro, Kabupaten Banyuwangi', 'images/venues/gym.jpg', ['Free weights & squat rack', 'Cardio zone', 'Loker & shower', 'Sauna kering'], 'Akses Harian Rp60.000 · Membership Rp350.000/bln'],
            ['Puncak Mini Soccer Arena', 'Arif Rahman', 'Mini Soccer', 'Kecamatan Glenmore, Kabupaten Banyuwangi', 'images/venues/mini-soccer.jpg', ['Rumput sintetis', 'Lampu sorot malam', 'Parkir 40 mobil', 'Ruang ganti tim'], 'Rp320.000 / jam (2 pitch)'],
        ] as [$name, $owner, $cat, $loc, $img, $facs, $priceInfo])
            <article class="flex flex-col overflow-hidden rounded-panel border border-line bg-white">
                <div class="relative aspect-[16/9] bg-forest">
                    <img src="{{ asset($img) }}" alt="{{ $name }}" class="size-full object-cover">
                    <x-ui.badge tone="warning" class="absolute top-3 left-3">Menunggu Persetujuan</x-ui.badge>
                    <x-ui.badge tone="accent" class="absolute top-3 right-3">{{ $cat }}</x-ui.badge>
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <h2 class="t-heading">{{ $name }}</h2>
                    <p class="t-meta mt-1 text-xs">Mitra: {{ $owner }} · {{ $loc }}</p>
                    <p class="mt-3 text-sm font-medium text-deep">{{ $priceInfo }}</p>

                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($facs as $f)
                            <li class="rounded-full bg-mist px-2.5 py-1 text-xs text-ink">{{ $f }}</li>
                        @endforeach
                    </ul>

                    <div class="mt-auto flex flex-wrap items-center gap-2 border-t border-line pt-5 mt-6">
                        <x-ui.button type="button" variant="primary" size="sm"
                                     data-action-toast="Simulasi: Venue '{{ $name }}' disetujui dan siap tayang (frontend only).">
                            <x-ui.icon name="check" size="size-4" /> Setujui Venue
                        </x-ui.button>
                        <x-ui.button type="button" variant="outline" size="sm" class="!border-red-300 !text-red-800 hover:!bg-red-50"
                                     data-action-toast="Simulasi: Venue '{{ $name }}' dikembalikan untuk revisi (frontend only).">
                            Minta Revisi
                        </x-ui.button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endsection
