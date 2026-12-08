@extends('layouts.partner')

@section('title', 'Lapangan & Paket Gym')
@section('page_title', 'Lapangan & Paket Gym')
@section('page_subtitle', 'Atur lapangan per jam, harga sewa, status perawatan, serta paket keanggotaan gym.')

@section('header_actions')
    @if ($activeVenue && $activeVenue->status === 'approved')
        @if ($hourlyCategories->isNotEmpty())
            <x-ui.button type="button" variant="primary" size="sm" data-modal-open="add-court-modal">
                <x-ui.icon name="plus" size="size-4" /> Tambah Lapangan
            </x-ui.button>
        @endif
        @if ($hasGymCategory)
            <x-ui.button type="button" variant="outline" size="sm" data-modal-open="add-gym-modal">
                <x-ui.icon name="plus" size="size-4" /> Tambah Paket Gym
            </x-ui.button>
        @endif
    @endif
@endsection

@section('content')
    @include('pages.partner.partials.venue-selector', ['routeName' => 'partner.courts'])

    @if (! $activeVenue)
        <x-ui.empty-state title="Belum ada venue terdaftar" description="Buat dan ajukan venue terlebih dahulu sebelum mengelola lapangan atau paket gym.">
            <x-ui.button :href="route('partner.venues')" variant="primary" size="sm">Kelola Venue</x-ui.button>
        </x-ui.empty-state>
    @else
        <div data-tab-group>
            <div class="mb-6 inline-flex rounded-full border border-ink/10 bg-white p-1">
                <button type="button" data-tab-btn="courts" data-active="true" class="rounded-full px-4 py-2 text-xs font-semibold transition">
                    Lapangan Per Jam ({{ $courts->count() }})
                </button>
                <button type="button" data-tab-btn="gym" data-active="false" class="rounded-full px-4 py-2 text-xs font-semibold transition">
                    Paket Gym ({{ $gymPackages->count() }})
                </button>
            </div>

            <div data-tab-panel="courts" class="space-y-4">
                @if ($courts->isEmpty())
                    <x-ui.empty-state title="Belum ada lapangan" description="Tambahkan lapangan untuk kategori olahraga per jam pada venue yang sudah disetujui." />
                @else
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($courts as $court)
                            @php
                                $courtTone = match ($court->status) {
                                    'active' => 'success',
                                    'maintenance' => 'warning',
                                    default => 'neutral',
                                };
                                $courtStatusLabel = match ($court->status) {
                                    'active' => 'Aktif',
                                    'maintenance' => 'Perawatan',
                                    default => 'Nonaktif',
                                };
                            @endphp
                            <div class="flex flex-col justify-between rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
                                <div>
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="font-display text-base font-bold text-ink">{{ $court->name }}</p>
                                            <p class="text-xs text-muted">
                                                {{ $court->sportCategory?->name ?? 'Kategori' }}
                                                @if ($court->surface_type)
                                                    • {{ $court->surface_type }}
                                                @endif
                                                @if ($court->dimensions)
                                                    • {{ $court->dimensions }}
                                                @endif
                                            </p>
                                        </div>
                                        <x-ui.badge :tone="$courtTone">{{ $courtStatusLabel }}</x-ui.badge>
                                    </div>
                                    <div class="mt-4 flex items-baseline justify-between border-t border-ink/10 pt-3">
                                        <span class="text-xs text-muted">Tarif Sewa</span>
                                        <span class="font-display text-lg font-extrabold text-ink">
                                            Rp {{ number_format($court->hourly_price, 0, ',', '.') }}<span class="text-xs font-normal text-muted">/jam</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <x-ui.button :href="route('partner.venues.courts.show', [$activeVenue, $court])" variant="outline" size="sm" class="flex-1 justify-center">
                                        Detail & Edit
                                    </x-ui.button>
                                    @if ($activeVenue->status === 'approved')
                                        <form method="POST" action="{{ route('partner.venues.courts.destroy', [$activeVenue, $court]) }}" onsubmit="return confirm('Hapus lapangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.button type="submit" variant="ghost" size="sm">Hapus</x-ui.button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div data-tab-panel="gym" class="hidden space-y-4">
                @if (! $hasGymCategory)
                    <x-ui.alert tone="info">Venue ini belum memiliki kategori Gym. Aktifkan kategori Gym di halaman edit venue untuk menambahkan paket gym.</x-ui.alert>
                @endif

                @if ($gymPackages->isEmpty())
                    <x-ui.empty-state title="Belum ada paket gym" description="Buat paket harian, paket sesi, atau membership bulanan untuk pelanggan gym." />
                @else
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($gymPackages as $pkg)
                            <div class="flex flex-col justify-between rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-display text-base font-bold text-ink">{{ $pkg->name }}</span>
                                        <x-ui.badge :tone="$pkg->status === 'active' ? 'success' : 'neutral'">
                                            {{ $pkg->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </x-ui.badge>
                                    </div>
                                    <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-muted">
                                        {{ match ($pkg->access_type) {
                                            'daily_pass' => 'Harian',
                                            'session_pack' => 'Paket ' . ($pkg->session_quota ?? 1) . ' Sesi',
                                            default => 'Membership',
                                        } }}
                                        @if ($pkg->duration_days)
                                            • Berlaku {{ $pkg->duration_days }} hari
                                        @endif
                                    </p>
                                    @if (! empty($pkg->perks))
                                        <ul class="mt-2 list-inside list-disc text-xs text-muted">
                                            @foreach ($pkg->perks as $perk)
                                                <li>{{ $perk }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <p class="mt-3 font-display text-2xl font-extrabold text-ink">
                                        Rp {{ number_format($pkg->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                @if ($activeVenue->status === 'approved')
                                    <div class="mt-4 flex flex-wrap gap-2 border-t border-ink/10 pt-3">
                                        <form method="POST" action="{{ route('partner.venues.gym-packages.update', [$activeVenue, $pkg]) }}" class="flex-1">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="name" value="{{ $pkg->name }}">
                                            <input type="hidden" name="access_type" value="{{ $pkg->access_type }}">
                                            <input type="hidden" name="price" value="{{ $pkg->price }}">
                                            <input type="hidden" name="duration_days" value="{{ $pkg->duration_days }}">
                                            <input type="hidden" name="session_quota" value="{{ $pkg->session_quota }}">
                                            <input type="hidden" name="perks" value="{{ is_array($pkg->perks) ? implode(', ', $pkg->perks) : '' }}">
                                            <input type="hidden" name="status" value="{{ $pkg->status === 'active' ? 'inactive' : 'active' }}">
                                            <x-ui.button type="submit" variant="outline" size="sm" class="w-full justify-center">
                                                {{ $pkg->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </x-ui.button>
                                        </form>
                                        <form method="POST" action="{{ route('partner.venues.gym-packages.destroy', [$activeVenue, $pkg]) }}" onsubmit="return confirm('Hapus paket gym ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.button type="submit" variant="ghost" size="sm">Hapus</x-ui.button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if ($activeVenue->status === 'approved' && $hourlyCategories->isNotEmpty())
            <x-ui.modal id="add-court-modal" title="Tambah Lapangan Baru" maxWidth="max-w-lg">
                <form method="POST" action="{{ route('partner.venues.courts.store', $activeVenue) }}" class="space-y-4">
                    @csrf
                    <x-ui.field name="name" label="Nama Lapangan" placeholder="Misal: Lapangan C Vinyl" required />
                    <div>
                        <label for="court_sport_category_id" class="mb-1.5 block text-sm font-medium text-ink">Kategori Olahraga</label>
                        <select id="court_sport_category_id" name="sport_category_id" required class="h-11 w-full rounded-control border border-line bg-white px-3.5 text-sm text-ink focus:border-forest focus:outline-none">
                            @foreach ($hourlyCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.field name="hourly_price" type="number" label="Harga per Jam (Rp)" placeholder="150000" min="0" required />
                        <x-ui.field name="surface_type" label="Permukaan" placeholder="Vinyl / Rumput Sintetis / Kayu" required />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.field name="dimensions" label="Dimensi (Opsional)" placeholder="25m x 15m" />
                        <div>
                            <label for="court_status" class="mb-1.5 block text-sm font-medium text-ink">Status Awal</label>
                            <select id="court_status" name="status" class="h-11 w-full rounded-control border border-line bg-white px-3.5 text-sm text-ink focus:border-forest focus:outline-none">
                                <option value="active">Aktif</option>
                                <option value="maintenance">Perawatan</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <x-ui.button type="button" variant="ghost" data-modal-close>Batal</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Simpan Lapangan</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>
        @endif

        @if ($activeVenue->status === 'approved' && $hasGymCategory)
            <x-ui.modal id="add-gym-modal" title="Tambah Paket Gym Baru" maxWidth="max-w-lg">
                <form method="POST" action="{{ route('partner.venues.gym-packages.store', $activeVenue) }}" class="space-y-4">
                    @csrf
                    <x-ui.field name="name" label="Nama Paket" placeholder="Misal: Paket Bulanan Full Access" required />
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="gym_access_type" class="mb-1.5 block text-sm font-medium text-ink">Tipe Akses</label>
                            <select id="gym_access_type" name="access_type" required class="h-11 w-full rounded-control border border-line bg-white px-3.5 text-sm text-ink focus:border-forest focus:outline-none">
                                <option value="daily_pass">Daily Pass (Harian)</option>
                                <option value="session_pack">Session Pack (Kuota Sesi)</option>
                                <option value="membership">Membership (Bulanan)</option>
                            </select>
                        </div>
                        <x-ui.field name="price" type="number" label="Harga (Rp)" placeholder="300000" min="0" required />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.field name="duration_days" type="number" label="Masa Berlaku (Hari)" placeholder="30" min="1" required />
                        <x-ui.field name="session_quota" type="number" label="Kuota Sesi (Untuk Session Pack)" placeholder="10" min="1" />
                    </div>
                    <x-ui.field name="perks" label="Fasilitas / Keuntungan (pisahkan dengan koma)" placeholder="Area Beban, Kardio, Loker Gratis" />
                    <input type="hidden" name="status" value="active">
                    <div class="flex justify-end gap-2 pt-2">
                        <x-ui.button type="button" variant="ghost" data-modal-close>Batal</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Simpan Paket</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>
        @endif
    @endif
@endsection
