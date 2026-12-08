@extends('layouts.partner')

@section('title', 'Detail Lapangan — ' . $court->name)
@section('page_title', $court->name)
@section('page_subtitle', 'Perbarui tarif, permukaan, status ketersediaan, dan detail lapangan pada ' . $venue->name . '.')

@section('header_actions')
    <x-ui.button :href="route('partner.courts', ['venue_id' => $venue->id])" variant="outline" size="sm">Kembali ke Daftar</x-ui.button>
@endsection

@section('content')
    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    <div class="max-w-2xl rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
        <form method="POST" action="{{ route('partner.venues.courts.update', [$venue, $court]) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-ui.field name="name" label="Nama Lapangan" :value="old('name', $court->name)" required />

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="sport_category_id" class="mb-1.5 block text-sm font-medium text-ink">Kategori Olahraga</label>
                    <select id="sport_category_id" name="sport_category_id" required class="h-11 w-full rounded-control border border-line bg-white px-3.5 text-sm text-ink focus:border-forest focus:outline-none">
                        @foreach ($hourlyCategories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('sport_category_id', $court->sport_category_id) == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <x-ui.field name="hourly_price" type="number" label="Harga per Jam (Rp)" :value="old('hourly_price', $court->hourly_price)" min="0" required />
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <x-ui.field name="surface_type" label="Permukaan" :value="old('surface_type', $court->surface_type)" required />
                <x-ui.field name="dimensions" label="Dimensi" :value="old('dimensions', $court->dimensions)" />
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-ink">Status Lapangan</label>
                    <select id="status" name="status" required class="h-11 w-full rounded-control border border-line bg-white px-3.5 text-sm text-ink focus:border-forest focus:outline-none">
                        <option value="active" @selected(old('status', $court->status) === 'active')>Aktif</option>
                        <option value="maintenance" @selected(old('status', $court->status) === 'maintenance')>Perawatan</option>
                        <option value="inactive" @selected(old('status', $court->status) === 'inactive')>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <x-ui.button :href="route('partner.courts', ['venue_id' => $venue->id])" variant="ghost">Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" :disabled="$venue->status !== 'approved'">Simpan Perubahan</x-ui.button>
            </div>
        </form>
    </div>
@endsection
