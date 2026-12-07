@php
    $navItems = [
        ['label' => 'Ringkasan', 'href' => url('/partner'), 'icon' => 'home', 'active' => request()->is('partner')],
        ['label' => 'Venue Saya', 'href' => url('/partner/venues'), 'icon' => 'building', 'active' => request()->is('partner/venues*')],
        ['label' => 'Lapangan & Gym', 'href' => url('/partner/courts'), 'icon' => 'grid', 'active' => request()->is('partner/courts*')],
        ['label' => 'Jadwal Operasional', 'href' => url('/partner/schedules'), 'icon' => 'calendar', 'active' => request()->is('partner/schedules*')],
        ['label' => 'Pemesanan', 'href' => url('/partner/bookings'), 'icon' => 'clipboard', 'active' => request()->is('partner/bookings*'), 'badge' => '4'],
        ['label' => 'Info Pembayaran', 'href' => url('/partner/payment'), 'icon' => 'wallet', 'active' => request()->is('partner/payment*')],
        ['label' => 'Laporan', 'href' => url('/partner/reports'), 'icon' => 'chart', 'active' => request()->is('partner/reports*')],
    ];
@endphp

<x-layout.dashboard-shell
    role-label="Mitra Venue"
    user-name="Hendra Wijaya"
    user-meta="Arena Garuda Group"
    portal-title="Dashboard Mitra"
    sidebar-tone="deep"
    :nav-items="$navItems"
>
    @yield('content')
</x-layout.dashboard-shell>
