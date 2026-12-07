@extends('layouts.partner')

@section('title', 'Kelola Venue')
@section('page_title', 'Manajemen Venue')
@section('page_subtitle', 'Daftar venue milikmu, status persetujuan admin, dan pengelolaan informasi venue.')

@section('header_actions')
    <x-ui.button type="button" variant="primary" size="sm" data-modal-open="add-venue-modal">
        <x-ui.icon name="plus" size="size-4" /> Tambah Venue
    </x-ui.button>
@endsection

@section('content')
    <div id="action-feedback" hidden class="mb-5 rounded-panel border border-forest/30 bg-sport/30 p-4 text-sm font-medium text-deep"></div>

    @php
        $partnerVenues = [
            ['name' => 'Arena Garuda Futsal', 'city' => 'Banyuwangi Kota', 'sports' => 'Futsal', 'units' => '2 lapangan', 'status' => 'Disetujui', 'tone' => 'success', 'image' => 'images/venues/venue-a.jpg', 'hours' => '07.00 - 23.00 WIB'],
            ['name' => 'Blambangan Mini Soccer Park', 'city' => 'Rogojampi', 'sports' => 'Mini Soccer', 'units' => '2 pitch', 'status' => 'Disetujui', 'tone' => 'success', 'image' => 'images/venues/mini-soccer.jpg', 'hours' => '06.00 - 23.00 WIB'],
            ['name' => 'Verve Performance Gym — Kalipuro', 'city' => 'Kalipuro', 'sports' => 'Gym', 'units' => '3 paket akses', 'status' => 'Menunggu Review', 'tone' => 'warning', 'image' => 'images/venues/gym.jpg', 'hours' => '06.00 - 22.00 WIB'],
        ];
    @endphp

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($partnerVenues as $v)
            <article class="flex flex-col overflow-hidden rounded-panel border border-line bg-white">
                <div class="relative aspect-[16/10] bg-forest">
                    <img src="{{ asset($v['image']) }}" alt="{{ $v['name'] }}" class="size-full object-cover">
                    <x-ui.badge :tone="$v['tone']" class="absolute top-3 left-3">{{ $v['status'] }}</x-ui.badge>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <p class="t-eyebrow">{{ $v['sports'] }}</p>
                    <h2 class="t-heading mt-1">{{ $v['name'] }}</h2>
                    <p class="t-meta mt-1 text-xs">{{ $v['city'] }} · {{ $v['units'] }}</p>
                    <p class="t-meta mt-1 text-xs">Jam buka: {{ $v['hours'] }}</p>

                    <div class="mt-auto flex items-center gap-2 border-t border-line pt-4 mt-5">
                        <x-ui.button type="button" variant="outline" size="sm" class="flex-1" data-modal-open="edit-venue-modal">
                            <x-ui.icon name="edit" size="size-4" /> Edit
                        </x-ui.button>
                        <x-ui.button href="{{ url('/venues/arena-garuda-futsal') }}" variant="ghost" size="sm">Pratinjau</x-ui.button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Add Venue Modal --}}
    <x-ui.modal id="add-venue-modal" title="Tambah Venue Baru" size="lg">
        <form data-demo-form novalidate class="space-y-4" data-upload-root>
            <div data-demo-error hidden><x-ui.alert tone="danger">Lengkapi nama venue, kategori olahraga, dan kota.</x-ui.alert></div>
            <div data-demo-feedback hidden><x-ui.alert tone="success">Venue baru siap diajukan ke Super Admin (pratinjau UI).</x-ui.alert></div>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field name="v_name" label="Nama Venue" placeholder="Contoh: Garuda Badminton Hall" required />
                <div>
                    <label for="v_sport" class="mb-1.5 block text-sm font-medium text-ink">Kategori Utama</label>
                    <select id="v_sport" required class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                        <option value="">Pilih kategori</option>
                        <option>Futsal</option>
                        <option>Mini Soccer</option>
                        <option>Badminton</option>
                        <option>Basket</option>
                        <option>Gym</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="v_city" class="mb-1.5 block text-sm font-medium text-ink">Wilayah Banyuwangi</label>
                    <select id="v_city" required class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                        <option value="">Pilih kecamatan</option>
                        @foreach (['Banyuwangi Kota', 'Rogojampi', 'Genteng', 'Srono', 'Muncar', 'Kalipuro', 'Kabat', 'Gambiran', 'Cluring', 'Glenmore', 'Pesanggaran'] as $area)
                            <option>{{ $area }}</option>
                        @endforeach
                    </select>
                </div>
                <x-ui.field name="v_hours" label="Jam Operasional" placeholder="07.00 - 23.00 WIB" />
            </div>

            <div>
                <label for="v_desc" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi &amp; Fasilitas</label>
                <textarea id="v_desc" rows="3" placeholder="Jelaskan jenis lantai, parkir, ruang ganti, dan keunggulan venue..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
            </div>

            <div>
                <span class="mb-1.5 block text-sm font-medium text-ink">Foto Utama Venue</span>
                <label class="flex cursor-pointer items-center gap-3 rounded-control border border-dashed border-line bg-white px-4 py-4 hover:border-forest">
                    <x-ui.icon name="upload" size="size-5" class="text-forest" />
                    <span class="text-sm text-muted" data-upload-name>Pilih foto venue (JPG/PNG)</span>
                    <input type="file" accept="image/*" data-upload-input class="sr-only">
                </label>
                <img data-upload-preview hidden alt="Pratinjau foto venue" class="mt-3 max-h-40 w-full rounded-control object-cover">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="sm">Ajukan Venue</x-ui.button>
            </div>
        </form>
    </x-ui.modal>

    {{-- Edit Venue Modal --}}
    <x-ui.modal id="edit-venue-modal" title="Edit Informasi Venue" size="lg">
        <form data-demo-form novalidate class="space-y-4">
            <div data-demo-feedback hidden><x-ui.alert tone="success">Perubahan informasi venue tersimpan (pratinjau UI).</x-ui.alert></div>
            <x-ui.field name="ev_name" label="Nama Venue" value="Arena Garuda Futsal" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field name="ev_city" label="Wilayah Banyuwangi" value="Banyuwangi Kota" required />
                <x-ui.field name="ev_hours" label="Jam Operasional" value="07.00 - 23.00 WIB" />
            </div>
            <div>
                <label for="ev_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat Lengkap</label>
                <textarea id="ev_address" rows="2" class="w-full rounded-control border border-line bg-white p-3 text-sm">Jl. Ahmad Yani No. 48, Tukangkayu, Kecamatan Banyuwangi, Kabupaten Banyuwangi</textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Tutup</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="sm">Simpan Perubahan</x-ui.button>
            </div>
        </form>
    </x-ui.modal>
@endsection
