@if (session('status'))
    <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
@endif
@if ($errors->any())
    <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
@endif

@if ($venues->isNotEmpty())
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-ink/10 bg-white px-5 py-4 shadow-soft">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Venue Aktif</p>
            <div class="mt-0.5 flex items-center gap-2.5">
                <span class="font-display text-base font-bold text-ink">{{ $activeVenue->name }}</span>
                <x-ui.badge :tone="$activeVenue->status === 'approved' ? 'success' : ($activeVenue->status === 'pending' ? 'warning' : 'danger')">
                    {{ ucfirst($activeVenue->status) }}
                </x-ui.badge>
            </div>
        </div>
        @if ($venues->count() > 1)
            <form method="GET" action="{{ route($routeName) }}" class="flex items-center gap-2">
                <label for="venue_id" class="text-xs font-medium text-muted">Pilih Venue:</label>
                <select id="venue_id" name="venue_id" onchange="this.form.submit()" class="rounded-xl border border-ink/15 bg-sand px-3 py-2 text-xs font-semibold text-ink focus:border-deep focus:outline-none">
                    @foreach ($venues as $v)
                        <option value="{{ $v->id }}" @selected($v->id === $activeVenue->id)>
                            {{ $v->name }} ({{ ucfirst($v->status) }})
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if ($activeVenue->status !== 'approved')
        <div class="mb-6">
            <x-ui.alert tone="warning">
                Venue ini berstatus <strong>{{ $activeVenue->status }}</strong>. Pengaturan operasional (lapangan, paket gym, jam operasional, blokir jadwal, dan rekening pembayaran) hanya dapat diubah setelah venue disetujui Super Admin.
            </x-ui.alert>
        </div>
    @endif
@endif
