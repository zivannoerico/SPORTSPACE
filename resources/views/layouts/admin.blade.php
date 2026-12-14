@php
    $adminUser = auth()->user();
    $pendingPartners = \App\Models\PartnerProfile::query()->where('status', 'pending')->count();
    $pendingVenues = \App\Models\Venue::query()->where('status', 'pending')->count();
    $pendingPayments = \App\Models\Payment::query()->where('status', 'pending_verification')->count();

    $navItems = [
        ['label' => 'Ringkasan', 'href' => url('/admin'), 'icon' => 'home', 'active' => request()->is('admin')],
        ['label' => 'Pengguna', 'href' => url('/admin/users'), 'icon' => 'users', 'active' => request()->is('admin/users*')],
        array_filter([
            'label' => 'Persetujuan Mitra',
            'href' => url('/admin/partners'),
            'icon' => 'shield',
            'active' => request()->is('admin/partners*'),
            'badge' => $pendingPartners > 0 ? (string) $pendingPartners : null,
        ], static fn ($v) => $v !== null),
        array_filter([
            'label' => 'Persetujuan Venue',
            'href' => url('/admin/venues'),
            'icon' => 'building',
            'active' => request()->is('admin/venues*'),
            'badge' => $pendingVenues > 0 ? (string) $pendingVenues : null,
        ], static fn ($v) => $v !== null),
        ['label' => 'Semua Booking', 'href' => url('/admin/bookings'), 'icon' => 'clipboard', 'active' => request()->is('admin/bookings*')],
        array_filter([
            'label' => 'Verifikasi Bayar',
            'href' => url('/admin/payments'),
            'icon' => 'wallet',
            'active' => request()->is('admin/payments*'),
            'badge' => $pendingPayments > 0 ? (string) $pendingPayments : null,
        ], static fn ($v) => $v !== null),
        ['label' => 'Laporan Platform', 'href' => url('/admin/reports'), 'icon' => 'chart', 'active' => request()->is('admin/reports*')],
    ];
@endphp

<x-layout.dashboard-shell
    role-label="Super Admin"
    :user-name="$adminUser?->name ?? 'Super Admin'"
    :user-meta="$adminUser?->email ?? ''"
    portal-title="Super Admin Console"
    sidebar-tone="deep"
    :nav-items="$navItems"
>
    @yield('content')
</x-layout.dashboard-shell>
