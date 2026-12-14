<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\GymPackage;
use App\Models\OperatingHour;
use App\Models\PartnerProfile;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePaymentAccount;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BookingLifecycleTest extends TestCase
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

    private function createApprovedVenueWithCourt(): array
    {
        $partnerUser = $this->createUser('partner');
        $partner = PartnerProfile::create([
            'user_id' => $partnerUser->id,
            'business_name' => 'Mitra SportSpace',
            'whatsapp_number' => '081234567890',
            'district' => 'Banyuwangi',
            'status' => 'approved',
            'submitted_at' => now(),
        ]);

        $futsal = SportCategory::firstOrCreate(
            ['slug' => 'futsal'],
            ['name' => 'Futsal', 'booking_model' => 'hourly_court', 'is_active' => true]
        );
        $gym = SportCategory::firstOrCreate(
            ['slug' => 'gym'],
            ['name' => 'Gym', 'booking_model' => 'gym_access', 'is_active' => true]
        );

        $venue = Venue::create([
            'partner_id' => $partner->id,
            'name' => 'Arena Banyuwangi',
            'slug' => 'arena-banyuwangi-' . uniqid(),
            'district' => 'Banyuwangi',
            'address' => 'Jl. Jenderal Sudirman No. 10',
            'description' => 'Arena futsal dan gym lengkap.',
            'facilities' => ['Parkir', 'Toilet'],
            'starting_price' => 100000,
            'status' => 'approved',
        ]);
        $venue->sportCategories()->attach([$futsal->id, $gym->id]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'sport_category_id' => $futsal->id,
            'name' => 'Lapangan Utama',
            'surface_type' => 'Sintetis',
            'hourly_price' => 125000,
            'status' => 'active',
        ]);

        $gymPackage = GymPackage::create([
            'venue_id' => $venue->id,
            'name' => 'Membership Bulanan',
            'access_type' => 'membership',
            'duration_days' => 30,
            'session_quota' => null,
            'price' => 250000,
            'perks' => ['Akses full alat'],
            'status' => 'active',
        ]);

        $account = VenuePaymentAccount::create([
            'venue_id' => $venue->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'PT Arena Banyuwangi',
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

        return [$venue, $court, $gymPackage, $account, $targetDate];
    }

    public function test_customer_can_create_court_booking_with_snapshots_and_back_to_back_rules(): void
    {
        $customer = $this->createUser('customer');
        [$venue, $court, , $account, $targetDate] = $this->createApprovedVenueWithCourt();

        $response = $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('customer.bookings.show', $booking->booking_code));

        $this->assertSame('pending_payment', $booking->status);
        $this->assertSame(2, $booking->duration_hours);
        $this->assertSame('250000.00', $booking->total_amount);
        $this->assertNotNull($booking->expires_at);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'payment_account_id' => $account->id,
            'bank_name_snapshot' => 'BCA',
            'account_number_snapshot' => '1234567890',
            'account_holder_snapshot' => 'PT Arena Banyuwangi',
            'amount' => '250000.00',
            'status' => 'unpaid',
        ]);
        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id,
            'previous_status' => null,
            'new_status' => 'pending_payment',
            'changed_by' => $customer->id,
        ]);

        // Overlapping 10:00 - 12:00 must fail
        $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
        ])->assertSessionHasErrors('schedule');

        // Back-to-back 11:00 - 12:00 must succeed
        $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '11:00',
            'end_time' => '12:00',
        ])->assertRedirect();

        $this->assertSame(2, Booking::count());
    }

    public function test_booking_rejects_blocked_schedule_and_non_customer_roles(): void
    {
        $customer = $this->createUser('customer');
        $partner = $this->createUser('partner');
        [$venue, $court, , , $targetDate] = $this->createApprovedVenueWithCourt();

        CourtBlock::create([
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'block_date' => $targetDate->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'reason' => 'Turnamen internal',
        ]);

        $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '14:00',
            'end_time' => '15:00',
        ])->assertSessionHasErrors('schedule');

        $this->actingAs($partner)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '16:00',
            'end_time' => '17:00',
        ])->assertForbidden();
    }

    public function test_customer_can_create_gym_package_booking(): void
    {
        $customer = $this->createUser('customer');
        [$venue, , $gymPackage, , $targetDate] = $this->createApprovedVenueWithCourt();

        $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'booking_type' => 'gym_package',
            'venue_id' => $venue->id,
            'gym_package_id' => $gymPackage->id,
            'booking_date' => $targetDate->toDateString(),
        ])->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame('gym_package', $booking->booking_type);
        $this->assertSame('250000.00', $booking->total_amount);
        $this->assertSame('pending', $booking->package_usage_status);
        $this->assertSame($targetDate->addDays(29)->toDateString(), $booking->valid_until->toDateString());
    }

    public function test_customer_cancellation_and_auto_expire_release_slot(): void
    {
        $customerA = $this->createUser('customer');
        $customerB = $this->createUser('customer');
        [$venue, $court, , , $targetDate] = $this->createApprovedVenueWithCourt();

        $this->actingAs($customerA)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '18:00',
            'end_time' => '19:00',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();

        // Another customer cannot cancel
        $this->actingAs($customerB)->post(route('customer.bookings.cancel', $booking->booking_code), [
            'reason' => 'Salah jadwal',
        ])->assertForbidden();

        // Owner cancels pending_payment booking
        $this->actingAs($customerA)->post(route('customer.bookings.cancel', $booking->booking_code), [
            'reason' => 'Berubah rencana',
        ])->assertRedirect();

        $booking->refresh();
        $this->assertSame('cancelled', $booking->status);
        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id,
            'previous_status' => 'pending_payment',
            'new_status' => 'cancelled',
        ]);

        // Confirmed booking cannot be cancelled unilaterally
        $this->actingAs($customerB)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '18:00',
            'end_time' => '19:00',
        ])->assertRedirect();

        $booking2 = Booking::where('customer_id', $customerB->id)->firstOrFail();
        $booking2->update(['status' => 'confirmed']);

        $this->actingAs($customerB)->post(route('customer.bookings.cancel', $booking2->booking_code), [
            'reason' => 'Mau batal sepihak',
        ])->assertSessionHasErrors('status');

        // Overdue pending_payment booking gets expired by command and releases slot
        $this->actingAs($customerA)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '19:00',
            'end_time' => '20:00',
        ])->assertRedirect();

        $overdueBooking = Booking::where('start_time', '19:00:00')->firstOrFail();
        $overdueBooking->update(['expires_at' => now()->subMinute()]);

        $this->artisan('bookings:expire-pending')->assertSuccessful();

        $overdueBooking->refresh();
        $this->assertSame('expired', $overdueBooking->status);

        // Slot 19:00 - 20:00 is now bookable again
        $this->actingAs($customerB)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '19:00',
            'end_time' => '20:00',
        ])->assertRedirect();
    }

    public function test_pending_booking_limit_and_complete_past_bookings_and_login_rate_limit(): void
    {
        $customer = $this->createUser('customer');
        [$venue, $court, , , $targetDate] = $this->createApprovedVenueWithCourt();

        // Create 3 active pending_payment bookings
        foreach ([['08:00', '09:00'], ['09:00', '10:00'], ['10:00', '11:00']] as [$start, $end]) {
            $this->actingAs($customer)->post(route('customer.bookings.store'), [
                'booking_type' => 'court_hourly',
                'venue_id' => $venue->id,
                'court_id' => $court->id,
                'booking_date' => $targetDate->toDateString(),
                'start_time' => $start,
                'end_time' => $end,
            ])->assertRedirect();
        }

        // 4th active pending_payment booking must be rejected
        $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'booking_type' => 'court_hourly',
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '11:00',
            'end_time' => '12:00',
        ])->assertSessionHasErrors('booking');

        // Confirm 2 bookings: one in the past, one in the future
        $pastBooking = Booking::where('start_time', '08:00:00')->firstOrFail();
        $pastBooking->update([
            'status' => 'confirmed',
            'booking_date' => CarbonImmutable::now('Asia/Jakarta')->subDay()->toDateString(),
        ]);

        $futureBooking = Booking::where('start_time', '09:00:00')->firstOrFail();
        $futureBooking->update(['status' => 'confirmed']);

        $this->artisan('bookings:complete-past')->assertSuccessful();

        $pastBooking->refresh();
        $futureBooking->refresh();
        $this->assertSame('completed', $pastBooking->status);
        $this->assertSame('confirmed', $futureBooking->status);
        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $pastBooking->id,
            'previous_status' => 'confirmed',
            'new_status' => 'completed',
        ]);

        // Login rate limiting after 5 failed attempts
        \Illuminate\Support\Facades\Auth::logout();
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $customer->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => $customer->email,
            'password' => 'password123',
        ]);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('email'));
    }
}
