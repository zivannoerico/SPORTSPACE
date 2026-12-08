@extends('layouts.partner')

@section('title', 'Detail & Kelola ' . $venue->name)
@section('page_title', $venue->name)
@section('page_subtitle', 'Perbarui informasi venue dan kelola galeri foto (maks. 8 foto).')

@section('header_actions')
    <x-ui.button href="{{ route('partner.venues') }}" variant="outline" size="sm">
        <x-ui.icon name="arrow-left" size="size-4" /> Kembali
    </x-ui.button>
@endsection

@section('content')
    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    @if ($venue->status === 'rejected' && $venue->rejection_reason)
        <div class="mb-6">
            <x-ui.alert tone="danger" title="Venue Ditolak Super Admin">
                {{ $venue->rejection_reason }} — Perbarui data di bawah untuk mengajukan ulang peninjauan.
            </x-ui.alert>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.9fr] lg:items-start">
        {{-- Edit Venue Information --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <h2 class="t-heading">Informasi Venue</h2>
            <form method="POST" action="{{ route('partner.venues.update', $venue) }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field name="name" label="Nama Venue" :value="old('name', $venue->name)" required />
                    <x-ui.field name="starting_price" label="Harga Mulai (Rp)" type="number" min="0" :value="old('starting_price', (int) $venue->starting_price)" required />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ev_district" class="mb-1.5 block text-sm font-medium text-ink">Kecamatan (Banyuwangi)</label>
                        <select id="ev_district" name="district" required class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                            @foreach ($districts as $area)
                                <option value="{{ $area }}" @selected(old('district', $venue->district) === $area)>{{ $area }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if (in_array($venue->status, ['approved', 'inactive'], true))
                        <div>
                            <label for="ev_status" class="mb-1.5 block text-sm font-medium text-ink">Status Tayang</label>
                            <select id="ev_status" name="status" class="h-11 w-full rounded-control border border-line bg-white px-3 text-sm">
                                <option value="approved" @selected($venue->status === 'approved')>Aktif / Tayang</option>
                                <option value="inactive" @selected($venue->status === 'inactive')>Nonaktif Sementara</option>
                            </select>
                        </div>
                    @endif
                </div>

                <div>
                    <span class="mb-2 block text-sm font-medium text-ink">Kategori Olahraga</span>
                    @php($selectedCats = old('sport_categories', $venue->sportCategories->pluck('id')->all()))
                    <div class="flex flex-wrap gap-2">
                        @foreach ($categories as $cat)
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-control border border-line bg-paper px-3 py-2 text-xs font-medium text-ink">
                                <input type="checkbox" name="sport_categories[]" value="{{ $cat->id }}" @checked(in_array($cat->id, $selectedCats)) class="size-3.5 accent-deep">
                                {{ $cat->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="ev_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat Lengkap</label>
                    <textarea id="ev_address" name="address" rows="2" required class="w-full rounded-control border border-line bg-white p-3 text-sm">{{ old('address', $venue->address) }}</textarea>
                </div>

                <div>
                    <label for="ev_desc" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi Venue</label>
                    <textarea id="ev_desc" name="description" rows="3" required class="w-full rounded-control border border-line bg-white p-3 text-sm">{{ old('description', $venue->description) }}</textarea>
                </div>

                <x-ui.field name="facilities" label="Fasilitas (pisahkan dengan koma)" :value="old('facilities', implode(', ', $venue->facilities ?? []))" />

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field name="latitude" label="Latitude (opsional)" :value="old('latitude', $venue->latitude)" />
                    <x-ui.field name="longitude" label="Longitude (opsional)" :value="old('longitude', $venue->longitude)" />
                </div>

                <x-ui.button type="submit" variant="primary">
                    {{ $venue->status === 'rejected' ? 'Simpan & Ajukan Ulang' : 'Simpan Perubahan' }}
                </x-ui.button>
            </form>
        </section>

        {{-- Photo Management --}}
        <section class="rounded-panel border border-line bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="t-heading">Foto Venue ({{ $venue->images->count() }} / 8)</h2>
            </div>
            <p class="t-meta mt-1 text-xs">Minimal 1 foto wajib dipertahankan.</p>

            <div class="mt-4 grid grid-cols-2 gap-3">
                @foreach ($venue->images as $img)
                    @php($src = str_starts_with($img->path, 'images/') ? asset($img->path) : asset('storage/' . $img->path))
                    <div class="group relative overflow-hidden rounded-control border border-line bg-mist">
                        <img src="{{ $src }}" alt="{{ $img->original_name }}" class="aspect-[16/10] w-full object-cover">
                        @if ($img->is_primary)
                            <span class="absolute top-2 left-2 rounded-full bg-deep/85 px-2 py-0.5 text-[10px] font-semibold text-sport">Utama</span>
                        @endif
                        @if ($venue->images->count() > 1)
                            <form method="POST" action="{{ route('partner.venues.images.destroy', [$venue, $img]) }}" class="absolute top-2 right-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Hapus foto" class="grid size-7 place-items-center rounded-full bg-deep/80 text-paper hover:bg-danger">
                                    <x-ui.icon name="trash" size="size-3.5" />
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($venue->images->count() < 8)
                <form method="POST" action="{{ route('partner.venues.images.store', $venue) }}" enctype="multipart/form-data" class="mt-5 space-y-3 border-t border-line pt-5" data-multi-upload>
                    @csrf
                    <label class="flex cursor-pointer flex-col items-center justify-center rounded-control border border-dashed border-line bg-paper px-4 py-5 text-center hover:border-forest">
                        <x-ui.icon name="upload" size="size-5" class="text-forest" />
                        <span class="mt-1.5 text-xs font-semibold text-deep">Tambah foto baru (maks. 2 MB/foto)</span>
                        <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-multi-upload-input required class="sr-only">
                    </label>
                    <div data-multi-upload-list class="grid grid-cols-3 gap-2" hidden></div>
                    <x-ui.button type="submit" variant="outline" size="sm" class="w-full">Unggah Foto</x-ui.button>
                </form>
            @endif
        </section>
    </div>
@endsection
