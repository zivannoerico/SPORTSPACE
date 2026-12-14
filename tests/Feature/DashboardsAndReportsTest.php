<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\PartnerProfile;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePaymentAccount;
use App\Services\BookingService;
use App\Services\PaymentService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardsAndReportsTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer'): User
    {
        return User::create([
            'name' => ucfirst($role) . ' ' . uniqid(),
            'email' => $role . '_' . uniqid() . '@sportspace.test',
            'whatsapp_number' => '081234567890',
            'role' => $role,
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);
    }

    private function createVenueFixture(float $hourlyPrice = 100000): array
    {
        $partnerUser = $this->createUser('partner');
        $partner = PartnerProfile::create([
            'user_id' => $partnerUser->id,
            'business_name' => 'Mitra ' . $partnerUser->id,
            'whatsapp_number' => '081234567890',
            'district' => 'Banyuwangi',
            'status' => 'approved',
            'submitted_at' => now(),
        ]);

        $futsal = SportCategory::firstOrCreate(
            ['slug' => 'futsal'],
            ['name' => 'Futsal', 'booking_model' => 'hourly_court', 'is_active' => true]
        );

        $venue = Venue::create([
            'partner_id' => $partner->id,
            'name' => 'Venue ' . $partnerUser->id,
            'slug' => 'venue-' . $partnerUser->id . '-' . uniqid(),
            'district' => 'Banyuwangi',
            'address' => 'Jl. Ahmad Yani',
            'description' => 'Venue olahraga.',
            'facilities' => ['Parkir'],
            'starting_price' => $hourlyPrice,
            'status' => 'approved',
        ]);
        $venue->sportCategories()->attach($futsal->id);

        $court = Court::create([
            'venue_id' => $venue->id,
            'sport_category_id' => $futsal->id,
            'name' => 'Lapangan 1',
            'surface_type' => 'Sintetis',
            'hourly_price' => $hourlyPrice,
            'status' => 'active',
        ]);

        VenuePaymentAccount::create([
            'venue_id' => $venue->id,
            'bank_name' => 'BCA',
            'account_number' => '111222333',
            'account_holder' => 'Owner ' . $partnerUser->id,
            'status' => 'active',
            'is_primary' => true,
        ]);

        $targetDate = CarbonImmutable::now('Asia/Jakarta')->addDays(2);
        OperatingHour::create([
            'venue_id' => $venue->id,
            'day_of_week' => $targetDate->dayOfWeek,
            'open_time' => '08:00:00',
            'close_time' => '22:00:00',
            'is_closed' => false,
        ]);

        return [$partnerUser, $venue, $court, $targetDate];
    }

    public function test_customer_dashboard_bookings_detail_and_profile_update(): void
    {
        $customerA = $this->createUser('customer');
        $customerB = $this->createUser('customer');
        [, $venue, $court, $targetDate] = $this->createVenueFixture(120000);

        $bookingA = app(BookingService::class)->createCourtBooking($customerA, [
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        app(BookingService::class)->createCourtBooking($customerB, [
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($customerA)->get(route('customer.overview'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats): bool => $stats['total_bookings'] === 1 && $stats['pending_payment'] === 1);

        $this->actingAs($customerA)->get(route('customer.bookings'))
            ->assertOk()
            ->assertViewHas('bookings', fn (array $bookings): bool => count($bookings) === 1 && $bookings[0]['code'] === $bookingA->booking_code);

        $this->actingAs($customerA)->get(route('customer.bookings.show', $bookingA->booking_code))
            ->assertOk();

        $this->actingAs($customerB)->get(route('customer.bookings.show', $bookingA->booking_code))
            ->assertForbidden();

        $this->actingAs($customerA)->put(route('customer.profile.update'), [
            'name' => 'Raka Updated',
            'email' => $customerA->email,
            'whatsapp_number' => '089999999999',
        ])->assertRedirect(route('customer.profile'));

        $customerA->refresh();
        $this->assertSame('Raka Updated', $customerA->name);
        $this->assertSame('089999999999', $customerA->whatsapp_number);
    }

    public function test_partner_and_admin_dashboards_and_reports_compute_verified_revenue_correctly(): void
    {
        Storage::fake('local');

        $customer = $this->createUser('customer');
        $admin = $this->createUser('super_admin');

        [$partnerA, $venueA, $courtA, $dateA] = $this->createVenueFixture(100000);
        [$partnerB, $venueB, $courtB, $dateB] = $this->createVenueFixture(200000);

        $bookingService = app(BookingService::class);
        $paymentService = app(PaymentService::class);

        // Partner A: 1 verified booking (100k) + 1 unpaid booking (100k)
        $verifiedBookingA = $bookingService->createCourtBooking($customer, [
            'venue_id' => $venueA->id,
            'court_id' => $courtA->id,
            'booking_date' => $dateA->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);
        $paymentService->uploadProof($customer, $verifiedBookingA, UploadedFile::fake()->image('a.jpg'));
        $paymentService->approvePayment($admin, $verifiedBookingA->payment);

        $bookingService->createCourtBooking($customer, [
            'venue_id' => $venueA->id,
            'court_id' => $courtA->id,
            'booking_date' => $dateA->toDateString(),
            'start_time' => '11:00',
            'end_time' => '12:00',
        ]);

        // Partner B: 1 verified booking (200k)
        $verifiedBookingB = $bookingService->createCourtBooking($customer, [
            'venue_id' => $venueB->id,
            'court_id' => $courtB->id,
            'booking_date' => $dateB->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);
        $paymentService->uploadProof($customer, $verifiedBookingB, UploadedFile::fake()->image('b.jpg'));
        $paymentService->approvePayment($admin, $verifiedBookingB->payment);

        // Partner A dashboard & reports only include Partner A's verified revenue (100k)
        $this->actingAs($partnerA)->get(route('partner.overview'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $s): bool => $s['total_bookings'] === 2 && $s['verified_revenue'] === 100000.0);

        $this->actingAs($partnerA)->get(route('partner.bookings'))
            ->assertOk()
            ->assertViewHas('bookings', fn (array $b): bool => count($b) === 2);

        $this->actingAs($partnerA)->get(route('partner.reports'))
            ->assertOk()
            ->assertViewHas('summary', fn (array $s): bool => $s['total_bookings'] === 2 && $s['confirmed_bookings'] === 1 && $s['verified_revenue'] === 100000.0);

        // Admin dashboard & reports include platform totals (300k verified revenue)
        $this->actingAs($admin)->get(route('admin.overview'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $s): bool => $s['total_bookings'] === 3 && $s['verified_revenue'] === 300000.0);

        $this->actingAs($admin)->get(route('admin.bookings'))
            ->assertOk()
            ->assertViewHas('bookings', fn (array $b): bool => count($b) === 3);

        $this->actingAs($admin)->get(route('admin.reports', ['venue_id' => $venueB->id]))
            ->assertOk()
            ->assertViewHas('summary', fn (array $s): bool => $s['total_bookings'] === 1 && $s['verified_revenue'] === 200000.0);

        // Admin user management: toggle customer status
        $this->actingAs($admin)->get(route('admin.users'))->assertOk();
        $this->actingAs($admin)->post(route('admin.users.toggle-status', $customer))
            ->assertRedirect(route('admin.users'));

        $customer->refresh();
        $this->assertSame('suspended', $customer->status);
    }
}
