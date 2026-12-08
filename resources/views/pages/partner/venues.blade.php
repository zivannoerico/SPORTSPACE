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
    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    @if ($venues->isEmpty())
        <x-ui.empty-state title="Belum ada venue terdaftar" description="Tambahkan venue olahragamu di Kabupaten Banyuwangi untuk mulai ditinjau Super Admin.">
            <x-ui.button type="button" variant="primary" size="sm" data-modal-open="add-venue-modal">Tambah Venue Pertama</x-ui.button>
        </x-ui.empty-state>
    @else
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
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
                        'pending' => 'Menunggu Review',
                        'rejected' => 'Ditolak',
                        default => 'Nonaktif',
                    };
                @endphp
                <article class="flex flex-col overflow-hidden rounded-panel border border-line bg-white">
                    <div class="relative aspect-[16/10] bg-forest">
                        <img src="{{ $imgSrc }}" alt="{{ $v->name }}" class="size-full object-cover">
                        <x-ui.badge :tone="$tone" class="absolute top-3 left-3">{{ $statusLabel }}</x-ui.badge>
                        <span class="absolute right-3 bottom-3 rounded-full bg-deep/80 px-2.5 py-0.5 text-[11px] font-medium text-paper">
                            {{ $v->images->count() }} foto
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="t-eyebrow">{{ $v->sportCategories->pluck('name')->implode(', ') ?: 'Olahraga' }}</p>
                        <h2 class="t-heading mt-1">{{ $v->name }}</h2>
                        <p class="t-meta mt-1 text-xs">{{ $v->district }}, Banyuwangi · Mulai Rp{{ number_format((float) $v->starting_price, 0, ',', '.') }}</p>
                        @if ($v->status === 'rejected' && $v->rejection_reason)
                            <p class="mt-2 rounded-control bg-red-50 p-2 text-xs text-red-900">Alasan ditolak: {{ $v->rejection_reason }}</p>
                        @endif

                        <div class="mt-auto flex items-center gap-2 border-t border-line pt-4 mt-5">
                            <x-ui.button href="{{ route('partner.venues.show', $v) }}" variant="outline" size="sm" class="flex-1">
                                <x-ui.icon name="edit" size="size-4" /> Kelola &amp; Foto
                            </x-ui.button>
                            @if ($v->status === 'approved')
                                <x-ui.button href="{{ route('venues.show', $v->slug) }}" variant="ghost" size="sm">Pratinjau</x-ui.button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Add Venue Modal --}}
    <x-ui.modal id="add-venue-modal" title="Tambah Venue Baru (Kabupaten Banyuwangi)" size="lg">
        <form method="POST" action="{{ route('partner.venues.store') }}" enctype="multipart/form-data" class="space-y-4" data-multi-upload>
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field name="name" label="Nama Venue" placeholder="Contoh: Garuda Badminton Hall" required />
                <x-ui.field name="starting_price" label="Harga Mulai (Rp)" type="number" min="0" placeholder="50000" required />
            </div>

            <div>
                <label for="v_district" class="mb-1.5 block text-sm font-medium text-ink">Kecamatan di Kabupaten Banyuwangi</label>
                <select id="v_district" name="district" required class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                    <option value="">Pilih kecamatan Banyuwangi</option>
                    @foreach ($districts as $area)
                        <option value="{{ $area }}">{{ $area }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <span class="mb-2 block text-sm font-medium text-ink">Kategori Olahraga</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($categories as $cat)
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-control border border-line bg-paper px-3 py-2 text-xs font-medium text-ink">
                            <input type="checkbox" name="sport_categories[]" value="{{ $cat->id }}" class="size-3.5 accent-deep"> {{ $cat->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="v_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat Lengkap</label>
                <textarea id="v_address" name="address" rows="2" required placeholder="Alamat lengkap di Kabupaten Banyuwangi..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
            </div>

            <div>
                <label for="v_desc" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi Venue</label>
                <textarea id="v_desc" name="description" rows="2" required placeholder="Jelaskan fasilitas, jenis lantai, dan keunggulan venue..." class="w-full rounded-control border border-line bg-white p-3 text-sm"></textarea>
            </div>

            <x-ui.field name="facilities" label="Fasilitas (pisahkan dengan koma)" placeholder="Parkir luas, Musala, Kantin" />

            <div>
                <span class="mb-1.5 block text-sm font-medium text-ink">Foto Venue (Min. 1, Maks. 8, Maks. 2 MB/foto)</span>
                <label class="flex cursor-pointer items-center gap-3 rounded-control border border-dashed border-line bg-white px-4 py-4 hover:border-forest">
                    <x-ui.icon name="upload" size="size-5" class="text-forest" />
                    <span class="text-sm text-muted">Pilih foto venue (JPG/PNG/WebP)</span>
                    <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-multi-upload-input required class="sr-only">
                </label>
                <div data-multi-upload-list class="mt-3 grid grid-cols-3 gap-2" hidden></div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <x-ui.button type="button" variant="outline" size="sm" data-modal-close>Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="sm">Ajukan Venue</x-ui.button>
            </div>
        </form>
    </x-ui.modal>
@endsection
