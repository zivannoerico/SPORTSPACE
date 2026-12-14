@php
    $partnerUser = auth()->user();
    $venueIds = $partnerUser?->partnerProfile?->venues()->pluck('id')->all() ?? [];
    $activePartnerBookings = $venueIds !== []
        ? \App\Models\Booking::query()
            ->whereIn('venue_id', $venueIds)
            ->whereIn('status', ['pending_payment', 'pending_verification', 'confirmed'])
            ->count()
        : 0;

    $navItems = [
        ['label' => 'Ringkasan', 'href' => url('/partner'), 'icon' => 'home', 'active' => request()->is('partner')],
        ['label' => 'Venue Saya', 'href' => url('/partner/venues'), 'icon' => 'building', 'active' => request()->is('partner/venues*')],
        ['label' => 'Lapangan & Gym', 'href' => url('/partner/courts'), 'icon' => 'grid', 'active' => request()->is('partner/courts*')],
        ['label' => 'Jadwal Operasional', 'href' => url('/partner/schedules'), 'icon' => 'calendar', 'active' => request()->is('partner/schedules*')],
        array_filter([
            'label' => 'Pemesanan',
            'href' => url('/partner/bookings'),
            'icon' => 'clipboard',
            'active' => request()->is('partner/bookings*'),
            'badge' => $activePartnerBookings > 0 ? (string) $activePartnerBookings : null,
        ], static fn ($v) => $v !== null),
        ['label' => 'Info Pembayaran', 'href' => url('/partner/payment'), 'icon' => 'wallet', 'active' => request()->is('partner/payment*')],
        ['label' => 'Laporan', 'href' => url('/partner/reports'), 'icon' => 'chart', 'active' => request()->is('partner/reports*')],
    ];
@endphp

<x-layout.dashboard-shell
    role-label="Mitra Venue"
    :user-name="$partnerUser?->name ?? 'Mitra'"
    :user-meta="$partnerUser?->partnerProfile?->business_name ?? $partnerUser?->email ?? ''"
    portal-title="Dashboard Mitra"
    sidebar-tone="deep"
    :nav-items="$navItems"
>
    @yield('content')
</x-layout.dashboard-shell>
