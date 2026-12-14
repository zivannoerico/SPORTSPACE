@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Daftar seluruh akun Customer, Mitra Venue, dan Super Admin.')

@section('content')
    @php
        $f = $filters ?? ['role' => 'semua', 'status' => 'semua', 'q' => ''];
    @endphp

    @if (session('status'))
        <div class="mb-5"><x-ui.alert tone="success">{{ session('status') }}</x-ui.alert></div>
    @endif
    @if ($errors->any())
        <div class="mb-5"><x-ui.alert tone="danger">{{ $errors->first() }}</x-ui.alert></div>
    @endif

    <div class="space-y-5">
        <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col gap-3 rounded-panel border border-line bg-white p-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-1 flex-wrap gap-3">
                <div class="relative flex-1 min-w-[14rem] max-w-sm">
                    <x-ui.icon name="search" size="size-4" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                    <input type="search" name="q" value="{{ $f['q'] }}" placeholder="Cari nama atau email pengguna..."
                           class="h-10 w-full rounded-control border border-line bg-paper pr-3 pl-9 text-sm">
                </div>

                <select name="role" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
                    @foreach (['semua' => 'Semua Role', 'customer' => 'Customer', 'partner' => 'Mitra', 'super_admin' => 'Super Admin'] as $r => $label)
                        <option value="{{ $r }}" @selected($f['role'] === $r)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="status" class="h-10 rounded-control border border-line bg-paper px-3 text-sm">
                    @foreach (['semua' => 'Semua Status', 'active' => 'Aktif', 'suspended' => 'Ditangguhkan'] as $st => $label)
                        <option value="{{ $st }}" @selected($f['status'] === $st)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <x-ui.button type="submit" variant="primary" size="sm">Filter</x-ui.button>
                <a href="{{ route('admin.users') }}" class="text-xs font-medium text-forest hover:underline">Reset</a>
            </div>
        </form>

        <div class="overflow-x-auto rounded-panel border border-line bg-white">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="border-b border-line bg-mist/50 text-xs text-muted uppercase">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama &amp; Email</th>
                        <th class="px-5 py-3.5 font-semibold">Role</th>
                        <th class="px-5 py-3.5 font-semibold">WhatsApp</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($users ?? [] as $u)
                        @php
                            $roleTone = match($u->role) {
                                'super_admin' => 'accent',
                                'partner' => 'brand',
                                default => 'neutral',
                            };
                            $roleLabel = match($u->role) {
                                'super_admin' => 'Super Admin',
                                'partner' => 'Mitra',
                                default => 'Customer',
                            };
                            $stTone = $u->status === 'active' ? 'success' : 'danger';
                        @endphp
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-deep">{{ $u->name }}</p>
                                <p class="text-xs text-muted">{{ $u->email }}</p>
                            </td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$roleTone">{{ $roleLabel }}</x-ui.badge></td>
                            <td class="px-5 py-4 text-muted">{{ $u->whatsapp_number ?? '-' }}</td>
                            <td class="px-5 py-4"><x-ui.badge :tone="$stTone">{{ $u->status === 'active' ? 'Aktif' : 'Ditangguhkan' }}</x-ui.badge></td>
                            <td class="px-5 py-4 text-right">
                                @if (! $u->isSuperAdmin() && $u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold {{ $u->status === 'active' ? 'text-red-700 hover:underline' : 'text-forest hover:underline' }}">
                                            {{ $u->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-muted">Tidak ada pengguna yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($users))
            <x-ui.pagination :paginator="$users" />
        @endif
    </div>
@endsection
