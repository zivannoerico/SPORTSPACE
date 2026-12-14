@php
    $customerUser = auth()->user();
    $activeBookingCount = $customerUser
        ? \App\Models\Booking::query()
            ->where('customer_id', $customerUser->id)
            ->whereIn('status', ['pending_payment', 'pending_verification', 'confirmed'])
            ->count()
        : 0;

    $navItems = [
        ['label' => 'Ringkasan', 'href' => url('/customer'), 'icon' => 'home', 'active' => request()->is('customer')],
        array_filter([
            'label' => 'Booking Saya',
            'href' => url('/customer/bookings'),
            'icon' => 'calendar',
            'active' => request()->is('customer/bookings*'),
            'badge' => $activeBookingCount > 0 ? (string) $activeBookingCount : null,
        ], static fn ($v) => $v !== null),
        ['label' => 'Profil & Akun', 'href' => url('/customer/profile'), 'icon' => 'user', 'active' => request()->is('customer/profile')],
    ];
@endphp

<x-layout.dashboard-shell
    role-label="Customer"
    :user-name="$customerUser?->name ?? 'Customer'"
    :user-meta="$customerUser?->email ?? ''"
    portal-title="Dashboard Customer"
    :nav-items="$navItems"
>
    @yield('content')
</x-layout.dashboard-shell>
