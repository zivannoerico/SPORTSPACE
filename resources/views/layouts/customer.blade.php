@php
    $navItems = [
        ['label' => 'Ringkasan', 'href' => url('/customer'), 'icon' => 'home', 'active' => request()->is('customer')],
        ['label' => 'Booking Saya', 'href' => url('/customer/bookings'), 'icon' => 'calendar', 'active' => request()->is('customer/bookings*'), 'badge' => '3'],
        ['label' => 'Profil & Akun', 'href' => url('/customer/profile'), 'icon' => 'user', 'active' => request()->is('customer/profile')],
    ];
@endphp

<x-layout.dashboard-shell
    role-label="Customer"
    user-name="Raka Pratama"
    user-meta="raka.pratama@example.com"
    portal-title="Dashboard Customer"
    :nav-items="$navItems"
>
    @yield('content')
</x-layout.dashboard-shell>
