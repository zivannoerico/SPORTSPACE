@extends('layouts.partner')

@section('title', 'Jadwal & Blokir Lapangan')
@section('page_title', 'Jadwal Operasional & Blokir Slot')
@section('page_subtitle', 'Atur jam buka per hari dan tandai jadwal maintenance atau pemakaian internal.')

@section('content')
    @include('pages.partner.partials.venue-selector', ['routeName' => 'partner.schedules'])

    @if (! $activeVenue)
        <x-ui.empty-state title="Belum ada venue terdaftar" description="Buat dan ajukan venue terlebih dahulu sebelum mengatur jam operasional." />
    @else
        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Operating hours --}}
            <div class="rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
                <h2 class="font-display text-lg font-bold text-ink">Jam Operasional Mingguan</h2>
                <p class="mt-1 text-xs text-muted">Setiap hari memiliki satu rentang jam buka dan tutup.</p>
                <form method="POST" action="{{ route('partner.venues.operating-hours.update', $activeVenue) }}" class="mt-5 space-y-3">
                    @csrf
                    @method('PUT')
                    @foreach ($dayLabels as $dayIndex => $dayName)
                        @php
                            $row = $hoursByDay->get($dayIndex);
                            $isClosed = (bool) old("hours.{$dayIndex}.is_closed", $row?->is_closed ?? false);
                            $openTime = old("hours.{$dayIndex}.open_time", $row?->open_time ? substr($row->open_time, 0, 5) : '07:00');
                            $closeTime = old("hours.{$dayIndex}.close_time", $row?->close_time ? substr($row->close_time, 0, 5) : '22:00');
                        @endphp
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-ink/10 bg-sand/60 px-4 py-2.5">
                            <input type="hidden" name="hours[{{ $dayIndex }}][day_of_week]" value="{{ $dayIndex }}">
                            <span class="w-20 text-xs font-semibold text-ink">{{ $dayName }}</span>
                            <div class="flex items-center gap-2">
                                <input type="time" name="hours[{{ $dayIndex }}][open_time]" value="{{ $isClosed ? '' : $openTime }}" class="rounded-lg border border-ink/15 bg-white px-2.5 py-1.5 text-xs text-ink" />
                                <span class="text-xs text-muted">—</span>
                                <input type="time" name="hours[{{ $dayIndex }}][close_time]" value="{{ $isClosed ? '' : $closeTime }}" class="rounded-lg border border-ink/15 bg-white px-2.5 py-1.5 text-xs text-ink" />
                            </div>
                            <label class="inline-flex items-center gap-1.5 text-xs text-muted">
                                <input type="checkbox" name="hours[{{ $dayIndex }}][is_closed]" value="1" @checked($isClosed) class="size-3.5 accent-deep" /> Libur
                            </label>
                        </div>
                    @endforeach
                    <x-ui.button type="submit" variant="primary" class="w-full justify-center" :disabled="$activeVenue->status !== 'approved'">
                        Simpan Jam Operasional
                    </x-ui.button>
                </form>
            </div>

            {{-- Court blocks --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
                    <h2 class="font-display text-lg font-bold text-ink">Tambah Blokir Jadwal</h2>
                    <p class="mt-1 text-xs text-muted">Gunakan blokir untuk maintenance, turnamen, atau reservasi offline. Kosongkan jam untuk memblokir seharian penuh.</p>
                    <form method="POST" action="{{ route('partner.venues.court-blocks.store', $activeVenue) }}" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label for="block_court_id" class="mb-1.5 block text-sm font-medium text-ink">Target Lapangan</label>
                            <select id="block_court_id" name="court_id" class="h-11 w-full rounded-control border border-line bg-white px-3.5 text-sm text-ink focus:border-forest focus:outline-none">
                                <option value="">Semua Lapangan (Venue Penuh)</option>
                                @foreach ($courts as $court)
                                    <option value="{{ $court->id }}" @selected(old('court_id') == $court->id)>{{ $court->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <x-ui.field name="block_date" type="date" label="Tanggal" :value="old('block_date', now()->addDay()->toDateString())" required />
                            <x-ui.field name="start_time" type="time" label="Jam Mulai (Opsional)" :value="old('start_time')" />
                            <x-ui.field name="end_time" type="time" label="Jam Selesai (Opsional)" :value="old('end_time')" />
                        </div>
                        <x-ui.field name="reason" label="Alasan Blokir" :value="old('reason')" placeholder="Misal: Perbaikan lantai vinyl" required />
                        <x-ui.button type="submit" variant="primary" class="w-full justify-center" :disabled="$activeVenue->status !== 'approved'">
                            Simpan Blokir Jadwal
                        </x-ui.button>
                    </form>
                </div>

                <div class="rounded-2xl border border-ink/10 bg-white p-6 shadow-soft">
                    <h3 class="font-display text-base font-bold text-ink">Daftar Blokir Jadwal Aktif</h3>
                    <div class="mt-4 space-y-2.5">
                        @forelse ($blocks as $block)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-ink/10 bg-sand/70 px-4 py-3 text-xs">
                                <div>
                                    <p class="font-semibold text-ink">
                                        {{ $block->court?->name ?? 'Semua Lapangan' }} • {{ \Illuminate\Support\Carbon::parse($block->block_date)->translatedFormat('d M Y') }}
                                    </p>
                                    <p class="mt-0.5 text-muted">
                                        @if ($block->start_time && $block->end_time)
                                            {{ substr($block->start_time, 0, 5) }} - {{ substr($block->end_time, 0, 5) }}
                                        @else
                                            Seharian Penuh
                                        @endif
                                        • {{ $block->reason }}
                                    </p>
                                </div>
                                @if ($activeVenue->status === 'approved')
                                    <form method="POST" action="{{ route('partner.venues.court-blocks.destroy', [$activeVenue, $block]) }}" onsubmit="return confirm('Hapus blokir jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" variant="ghost" size="sm">Hapus</x-ui.button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-muted">Belum ada blokir jadwal untuk venue ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
