@php
    $navItems = [
        ['label' => 'Ringkasan', 'href' => url('/admin'), 'icon' => 'home', 'active' => request()->is('admin')],
        ['label' => 'Pengguna', 'href' => url('/admin/users'), 'icon' => 'users', 'active' => request()->is('admin/users*')],
        ['label' => 'Persetujuan Mitra', 'href' => url('/admin/partners'), 'icon' => 'shield', 'active' => request()->is('admin/partners*'), 'badge' => '3'],
        ['label' => 'Persetujuan Venue', 'href' => url('/admin/venues'), 'icon' => 'building', 'active' => request()->is('admin/venues*'), 'badge' => '2'],
        ['label' => 'Semua Booking', 'href' => url('/admin/bookings'), 'icon' => 'clipboard', 'active' => request()->is('admin/bookings*')],
        ['label' => 'Verifikasi Bayar', 'href' => url('/admin/payments'), 'icon' => 'wallet', 'active' => request()->is('admin/payments*'), 'badge' => '4'],
        ['label' => 'Laporan Platform', 'href' => url('/admin/reports'), 'icon' => 'chart', 'active' => request()->is('admin/reports*')],
    ];
@endphp

<x-layout.dashboard-shell
    role-label="Super Admin"
    user-name="Nadia Kusuma"
    user-meta="admin@sportspace.example"
    portal-title="Super Admin Console"
    sidebar-tone="deep"
    :nav-items="$navItems"
>
    @yield('content')
</x-layout.dashboard-shell>
