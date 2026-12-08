<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\GymPackage;
use App\Models\OperatingHour;
use App\Models\PartnerProfile;
use App\Models\Payment;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePaymentAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VenueOperationsManagementTest extends TestCase
{
    use RefreshDatabase;

    private SportCategory $futsalCategory;
    private SportCategory $badmintonCategory;
    private SportCategory $gymCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->futsalCategory = SportCategory::create([
            'name' => 'Futsal',
            'slug' => 'futsal',
            'booking_model' => 'hourly_court',
            'is_active' => true,
        ]);

        $this->badmintonCategory = SportCategory::create([
            'name' => 'Badminton',
            'slug' => 'badminton',
            'booking_model' => 'hourly_court',
            'is_active' => true,
        ]);

        $this->gymCategory = SportCategory::create([
            'name' => 'Gym',
            'slug' => 'gym',
            'booking_model' => 'gym_access',
            'is_active' => true,
        ]);
    }

    private function makeUser(string $role = 'partner'): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Test',
            'email' => $role . '_' . uniqid() . '@sportspace.test',
            'whatsapp_number' => '081234567890',
            'role' => $role,
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);
    }

    /**
     * @return array{user: User, profile: PartnerProfile, venue: Venue}
     */
    private function createPartnerWithVenue(
        string $partnerStatus = 'approved',
        string $venueStatus = 'approved',
        array $categoryIds = []
    ): array {
        $user = $this->makeUser('partner');

        $profile = PartnerProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Banyuwangi Arena ' . $user->id,
            'whatsapp_number' => '081234567890',
            'district' => 'Banyuwangi Kota',
            'status' => $partnerStatus,
            'submitted_at' => now(),
            'verified_at' => $partnerStatus === 'approved' ? now() : null,
        ]);

        $venue = Venue::create([
            'partner_id' => $profile->id,
            'name' => 'Venue Test ' . $user->id,
            'slug' => 'venue-test-' . $user->id . '-' . uniqid(),
            'description' => 'Fasilitas olahraga lengkap di Kabupaten Banyuwangi.',
            'facilities' => 'Parkir, Musala, Kantin',
            'starting_price' => 100000,
            'address' => 'Jl. Ahmad Yani No. 10, Banyuwangi',
            'district' => 'Banyuwangi Kota',
            'latitude' => -8.2192,
            'longitude' => 114.3691,
            'status' => $venueStatus,
            'approved_at' => $venueStatus === 'approved' ? now() : null,
        ]);

        $attachIds = ! empty($categoryIds) ? $categoryIds : [$this->futsalCategory->id];
        $venue->sportCategories()->sync($attachIds);

        return compact('user', 'profile', 'venue');
    }

    private function createCourt(Venue $venue, ?SportCategory $category = null, array $overrides = []): Court
    {
        return Court::create(array_merge([
            'venue_id' => $venue->id,
            'sport_category_id' => ($category ?? $this->futsalCategory)->id,
            'name' => 'Lapangan A',
            'surface_type' => 'Vinyl',
            'dimensions' => '25m x 15m',
            'hourly_price' => 120000,
            'status' => 'active',
        ], $overrides));
    }

    private function createBooking(Venue $venue, User $customer, array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'booking_code' => 'SP-' . strtoupper(uniqid()),
            'customer_id' => $customer->id,
            'venue_id' => $venue->id,
            'booking_type' => 'court_hourly',
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 2,
            'item_name_snapshot' => 'Lapangan A',
            'unit_price_snapshot' => 120000,
            'subtotal' => 240000,
            'service_fee' => 5000,
            'total_amount' => 245000,
            'status' => 'confirmed',
            'expires_at' => null,
        ], $overrides));
    }

    public function test_approved_partner_can_access_operational_pages(): void
    {
        ['user' => $partner] = $this->createPartnerWithVenue();

        $this->actingAs($partner)->get(route('partner.courts'))->assertOk();
        $this->actingAs($partner)->get(route('partner.schedules'))->assertOk();
        $this->actingAs($partner)->get(route('partner.payment'))->assertOk();
    }

    public function test_approved_partner_can_create_court_on_approved_venue(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue();

        $response = $this->actingAs($partner)->post(route('partner.venues.courts.store', $venue), [
            'sport_category_id' => $this->futsalCategory->id,
            'name' => 'Lapangan Utama Vinyl',
            'surface_type' => 'Vinyl',
            'dimensions' => '25m x 15m',
            'hourly_price' => 150000,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('partner.courts', ['venue_id' => $venue->id]));
        $this->assertDatabaseHas('courts', [
            'venue_id' => $venue->id,
            'sport_category_id' => $this->futsalCategory->id,
            'name' => 'Lapangan Utama Vinyl',
            'hourly_price' => 150000,
            'status' => 'active',
        ]);
    }

    public function test_partner_cannot_create_court_on_pending_venue(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue('approved', 'pending');

        $response = $this->actingAs($partner)->post(route('partner.venues.courts.store', $venue), [
            'sport_category_id' => $this->futsalCategory->id,
            'name' => 'Lapangan Pending',
            'surface_type' => 'Vinyl',
            'hourly_price' => 100000,
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('venue');
        $this->assertDatabaseCount('courts', 0);
    }

    public function test_partner_cannot_create_court_with_unassigned_or_gym_category(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue(
            'approved',
            'approved',
            [$this->futsalCategory->id, $this->gymCategory->id]
        );

        // Unassigned hourly category (Badminton not attached to venue)
        $this->actingAs($partner)->post(route('partner.venues.courts.store', $venue), [
            'sport_category_id' => $this->badmintonCategory->id,
            'name' => 'Court Badminton',
            'surface_type' => 'Karpet',
            'hourly_price' => 80000,
            'status' => 'active',
        ])->assertSessionHasErrors('sport_category_id');

        // Gym category cannot be used for hourly courts
        $this->actingAs($partner)->post(route('partner.venues.courts.store', $venue), [
            'sport_category_id' => $this->gymCategory->id,
            'name' => 'Court Gym',
            'surface_type' => 'Rubber',
            'hourly_price' => 80000,
            'status' => 'active',
        ])->assertSessionHasErrors('sport_category_id');

        $this->assertDatabaseCount('courts', 0);
    }

    public function test_court_rejects_negative_price_and_can_be_viewed_and_updated(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue();
        $court = $this->createCourt($venue);

        $this->actingAs($partner)->post(route('partner.venues.courts.store', $venue), [
            'sport_category_id' => $this->futsalCategory->id,
            'name' => 'Court Invalid Price',
            'surface_type' => 'Vinyl',
            'hourly_price' => -5000,
            'status' => 'active',
        ])->assertSessionHasErrors('hourly_price');

        $this->actingAs($partner)
            ->get(route('partner.venues.courts.show', [$venue, $court]))
            ->assertOk()
            ->assertSee($court->name);

        $this->actingAs($partner)->put(route('partner.venues.courts.update', [$venue, $court]), [
            'sport_category_id' => $this->futsalCategory->id,
            'name' => 'Lapangan A Renovasi',
            'surface_type' => 'Parquet',
            'dimensions' => '26m x 16m',
            'hourly_price' => 175000,
            'status' => 'maintenance',
        ])->assertRedirect(route('partner.courts', ['venue_id' => $venue->id]));

        $this->assertDatabaseHas('courts', [
            'id' => $court->id,
            'name' => 'Lapangan A Renovasi',
            'hourly_price' => 175000,
            'status' => 'maintenance',
        ]);
    }

    public function test_deleting_court_without_bookings_deletes_and_with_bookings_is_blocked(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue();
        $customer = $this->makeUser('customer');

        $unusedCourt = $this->createCourt($venue, null, ['name' => 'Unused Court']);
        $usedCourt = $this->createCourt($venue, null, ['name' => 'Used Court']);

        $this->createBooking($venue, $customer, ['court_id' => $usedCourt->id]);

        $this->actingAs($partner)
            ->delete(route('partner.venues.courts.destroy', [$venue, $unusedCourt]))
            ->assertRedirect(route('partner.courts', ['venue_id' => $venue->id]));
        $this->assertDatabaseMissing('courts', ['id' => $unusedCourt->id]);

        $this->actingAs($partner)
            ->delete(route('partner.venues.courts.destroy', [$venue, $usedCourt]))
            ->assertSessionHasErrors('court');
        $this->assertDatabaseHas('courts', ['id' => $usedCourt->id]);
    }

    public function test_gym_package_crud_and_validation_rules(): void
    {
        ['user' => $partner, 'venue' => $gymVenue] = $this->createPartnerWithVenue(
            'approved',
            'approved',
            [$this->gymCategory->id]
        );
        ['user' => $futsalOnlyPartner, 'venue' => $futsalOnlyVenue] = $this->createPartnerWithVenue(
            'approved',
            'approved',
            [$this->futsalCategory->id]
        );

        // Non-gym venue rejected
        $this->actingAs($futsalOnlyPartner)->post(route('partner.venues.gym-packages.store', $futsalOnlyVenue), [
            'name' => 'Daily Gym',
            'access_type' => 'daily_pass',
            'price' => 35000,
            'duration_days' => 1,
        ])->assertSessionHasErrors('venue');

        // session_pack without session_quota rejected
        $this->actingAs($partner)->post(route('partner.venues.gym-packages.store', $gymVenue), [
            'name' => '10 Sessions',
            'access_type' => 'session_pack',
            'price' => 250000,
            'duration_days' => 60,
        ])->assertSessionHasErrors('session_quota');

        // Valid session_pack created
        $this->actingAs($partner)->post(route('partner.venues.gym-packages.store', $gymVenue), [
            'name' => '10 Sessions Pack',
            'access_type' => 'session_pack',
            'price' => 250000,
            'duration_days' => 60,
            'session_quota' => 10,
            'perks' => 'Area Beban, Loker',
            'status' => 'active',
        ])->assertRedirect(route('partner.courts', ['venue_id' => $gymVenue->id]));

        $package = GymPackage::where('venue_id', $gymVenue->id)->firstOrFail();

        // Update package
        $this->actingAs($partner)->put(route('partner.venues.gym-packages.update', [$gymVenue, $package]), [
            'name' => '12 Sessions Pack',
            'access_type' => 'session_pack',
            'price' => 280000,
            'duration_days' => 60,
            'session_quota' => 12,
            'perks' => 'Area Beban, Loker, Handuk',
            'status' => 'inactive',
        ])->assertRedirect(route('partner.courts', ['venue_id' => $gymVenue->id]));

        $this->assertDatabaseHas('gym_packages', [
            'id' => $package->id,
            'name' => '12 Sessions Pack',
            'session_quota' => 12,
            'status' => 'inactive',
        ]);

        // Delete package without bookings succeeds
        $this->actingAs($partner)->delete(route('partner.venues.gym-packages.destroy', [$gymVenue, $package]))
            ->assertRedirect(route('partner.courts', ['venue_id' => $gymVenue->id]));
        $this->assertDatabaseMissing('gym_packages', ['id' => $package->id]);
    }

    public function test_gym_package_with_bookings_cannot_be_deleted(): void
    {
        ['user' => $partner, 'venue' => $gymVenue] = $this->createPartnerWithVenue(
            'approved',
            'approved',
            [$this->gymCategory->id]
        );
        $package = GymPackage::create([
            'venue_id' => $gymVenue->id,
            'name' => 'Membership Bulanan',
            'access_type' => 'membership',
            'duration_days' => 30,
            'price' => 300000,
            'perks' => ['Full Access'],
            'status' => 'active',
        ]);

        $this->createBooking($gymVenue, $this->makeUser('customer'), [
            'booking_type' => 'gym_package',
            'gym_package_id' => $package->id,
            'start_time' => null,
            'end_time' => null,
            'duration_hours' => null,
            'item_name_snapshot' => 'Membership Bulanan',
            'unit_price_snapshot' => 300000,
            'subtotal' => 300000,
            'service_fee' => 5000,
            'total_amount' => 305000,
        ]);

        $this->actingAs($partner)
            ->delete(route('partner.venues.gym-packages.destroy', [$gymVenue, $package]))
            ->assertSessionHasErrors('gym_package');

        $this->assertDatabaseHas('gym_packages', ['id' => $package->id]);
    }

    public function test_operating_hours_sync_and_validation(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue();

        // Invalid reversed time rejected
        $invalidHours = [];
        for ($d = 0; $d <= 6; $d++) {
            $invalidHours[$d] = [
                'day_of_week' => $d,
                'open_time' => $d === 1 ? '22:00' : '08:00',
                'close_time' => $d === 1 ? '08:00' : '22:00',
                'is_closed' => false,
            ];
        }
        $this->actingAs($partner)->put(route('partner.venues.operating-hours.update', $venue), [
            'hours' => $invalidHours,
        ])->assertSessionHasErrors('hours.1.close_time');

        // Valid 7-day schedule with Sunday closed
        $validHours = [];
        for ($d = 0; $d <= 6; $d++) {
            $validHours[$d] = [
                'day_of_week' => $d,
                'open_time' => $d === 0 ? '08:00' : '07:00',
                'close_time' => $d === 0 ? '21:00' : '22:00',
                'is_closed' => $d === 0 ? '1' : '0',
            ];
        }

        $this->actingAs($partner)->put(route('partner.venues.operating-hours.update', $venue), [
            'hours' => $validHours,
        ])->assertRedirect(route('partner.schedules', ['venue_id' => $venue->id]));

        $this->assertEquals(7, OperatingHour::where('venue_id', $venue->id)->count());
        $this->assertDatabaseHas('operating_hours', [
            'venue_id' => $venue->id,
            'day_of_week' => 0,
            'is_closed' => true,
            'open_time' => null,
            'close_time' => null,
        ]);
        $this->assertDatabaseHas('operating_hours', [
            'venue_id' => $venue->id,
            'day_of_week' => 1,
            'is_closed' => false,
            'open_time' => '07:00:00',
            'close_time' => '22:00:00',
        ]);
    }

    public function test_court_blocks_prevent_overlap_allow_adjacent_and_check_active_bookings(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue();
        $court = $this->createCourt($venue);
        $customer = $this->makeUser('customer');
        $targetDate = now()->addDays(5)->toDateString();

        // Active confirmed booking 10:00 - 12:00
        $activeBooking = $this->createBooking($venue, $customer, [
            'court_id' => $court->id,
            'booking_date' => $targetDate,
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'status' => 'confirmed',
        ]);

        // Cancelled booking 14:00 - 16:00 (should NOT block)
        $this->createBooking($venue, $customer, [
            'court_id' => $court->id,
            'booking_date' => $targetDate,
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'status' => 'cancelled',
        ]);

        // Overlapping block with confirmed booking (11:00 - 13:00) rejected
        $this->actingAs($partner)->post(route('partner.venues.court-blocks.store', $venue), [
            'court_id' => $court->id,
            'block_date' => $targetDate,
            'start_time' => '11:00',
            'end_time' => '13:00',
            'reason' => 'Maintenance',
        ])->assertSessionHasErrors('start_time');

        // Reversed time rejected
        $this->actingAs($partner)->post(route('partner.venues.court-blocks.store', $venue), [
            'court_id' => $court->id,
            'block_date' => $targetDate,
            'start_time' => '15:00',
            'end_time' => '13:00',
            'reason' => 'Invalid',
        ])->assertSessionHasErrors('end_time');

        // Adjacent block (12:00 - 14:00) allowed
        $this->actingAs($partner)->post(route('partner.venues.court-blocks.store', $venue), [
            'court_id' => $court->id,
            'block_date' => $targetDate,
            'start_time' => '12:00',
            'end_time' => '14:00',
            'reason' => 'Perawatan net',
        ])->assertRedirect(route('partner.schedules', ['venue_id' => $venue->id]));

        // Block overlapping cancelled booking (14:00 - 16:00) allowed
        $this->actingAs($partner)->post(route('partner.venues.court-blocks.store', $venue), [
            'court_id' => $court->id,
            'block_date' => $targetDate,
            'start_time' => '14:00',
            'end_time' => '16:00',
            'reason' => 'Turnamen internal',
        ])->assertRedirect(route('partner.schedules', ['venue_id' => $venue->id]));

        // Overlapping existing block (13:00 - 15:00) rejected
        $this->actingAs($partner)->post(route('partner.venues.court-blocks.store', $venue), [
            'court_id' => $court->id,
            'block_date' => $targetDate,
            'start_time' => '13:00',
            'end_time' => '15:00',
            'reason' => 'Overlap block',
        ])->assertSessionHasErrors('start_time');

        // Confirmed booking remains completely intact
        $this->assertDatabaseHas('bookings', [
            'id' => $activeBooking->id,
            'status' => 'confirmed',
        ]);

        // Full-day block on a clean future date succeeds, and deleting works
        $cleanDate = now()->addDays(10)->toDateString();
        $this->actingAs($partner)->post(route('partner.venues.court-blocks.store', $venue), [
            'court_id' => null,
            'block_date' => $cleanDate,
            'start_time' => null,
            'end_time' => null,
            'reason' => 'Libur Renovasi Venue',
        ])->assertRedirect(route('partner.schedules', ['venue_id' => $venue->id]));

        $fullDayBlock = CourtBlock::where('venue_id', $venue->id)->whereDate('block_date', $cleanDate)->firstOrFail();
        $this->assertNull($fullDayBlock->start_time);
        $this->assertNull($fullDayBlock->end_time);

        $this->actingAs($partner)->delete(route('partner.venues.court-blocks.destroy', [$venue, $fullDayBlock]))
            ->assertRedirect(route('partner.schedules', ['venue_id' => $venue->id]));
        $this->assertDatabaseMissing('court_blocks', ['id' => $fullDayBlock->id]);
    }

    public function test_payment_account_crud_primary_switching_and_snapshot_preservation(): void
    {
        ['user' => $partner, 'venue' => $venue] = $this->createPartnerWithVenue();

        // Invalid account number rejected
        $this->actingAs($partner)->post(route('partner.venues.payment-accounts.store', $venue), [
            'bank_name' => 'BCA',
            'account_number' => 'ABC-12',
            'account_holder' => 'Owner Venue',
            'status' => 'active',
        ])->assertSessionHasErrors('account_number');

        // Create first primary account
        $this->actingAs($partner)->post(route('partner.venues.payment-accounts.store', $venue), [
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Arena Banyuwangi',
            'status' => 'active',
            'is_primary' => '1',
        ])->assertRedirect(route('partner.payment', ['venue_id' => $venue->id]));

        $firstAccount = VenuePaymentAccount::where('venue_id', $venue->id)->firstOrFail();
        $this->assertTrue($firstAccount->is_primary);

        // Create second account marked as primary -> first becomes non-primary
        $this->actingAs($partner)->post(route('partner.venues.payment-accounts.store', $venue), [
            'bank_name' => 'Mandiri',
            'account_number' => '9876543210',
            'account_holder' => 'Arena Banyuwangi 2',
            'status' => 'active',
            'is_primary' => '1',
        ])->assertRedirect(route('partner.payment', ['venue_id' => $venue->id]));

        $this->assertFalse($firstAccount->fresh()->is_primary);
        $secondAccount = VenuePaymentAccount::where('venue_id', $venue->id)->where('bank_name', 'Mandiri')->firstOrFail();
        $this->assertTrue($secondAccount->is_primary);

        // Attach historical payment referencing firstAccount
        $booking = $this->createBooking($venue, $this->makeUser('customer'));
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_account_id' => $firstAccount->id,
            'bank_name_snapshot' => $firstAccount->bank_name,
            'account_number_snapshot' => $firstAccount->account_number,
            'account_holder_snapshot' => $firstAccount->account_holder,
            'amount' => $booking->total_amount,
            'status' => 'verified',
        ]);

        // Updating firstAccount does NOT alter historical payment snapshot
        $this->actingAs($partner)->put(route('partner.venues.payment-accounts.update', [$venue, $firstAccount]), [
            'bank_name' => 'BRI',
            'account_number' => '5555666677',
            'account_holder' => 'Nama Baru',
            'status' => 'active',
            'is_primary' => '0',
        ])->assertRedirect(route('partner.payment', ['venue_id' => $venue->id]));

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'bank_name_snapshot' => 'BCA',
            'account_number_snapshot' => '1234567890',
            'account_holder_snapshot' => 'Arena Banyuwangi',
        ]);

        // Deleting account used by payments is blocked
        $this->actingAs($partner)->delete(route('partner.venues.payment-accounts.destroy', [$venue, $firstAccount]))
            ->assertSessionHasErrors('payment_account');
        $this->assertDatabaseHas('venue_payment_accounts', ['id' => $firstAccount->id]);

        // Deleting unused account succeeds
        $this->actingAs($partner)->delete(route('partner.venues.payment-accounts.destroy', [$venue, $secondAccount]))
            ->assertRedirect(route('partner.payment', ['venue_id' => $venue->id]));
        $this->assertDatabaseMissing('venue_payment_accounts', ['id' => $secondAccount->id]);
    }

    public function test_authorization_and_cross_tenant_isolation(): void
    {
        ['user' => $partnerA, 'venue' => $venueA] = $this->createPartnerWithVenue();
        ['user' => $partnerB] = $this->createPartnerWithVenue();
        ['user' => $pendingPartner] = $this->createPartnerWithVenue('pending', 'pending');
        $customer = $this->makeUser('customer');
        $courtA = $this->createCourt($venueA);

        // Guest redirected to login
        $this->get(route('partner.courts'))->assertRedirect(route('login'));

        // Customer gets 403
        $this->actingAs($customer)->get(route('partner.courts'))->assertForbidden();

        // Pending partner gets 403 from partner.approved middleware
        $this->actingAs($pendingPartner)->get(route('partner.courts'))->assertForbidden();

        // Partner B cannot mutate Partner A's venue operations (403)
        $this->actingAs($partnerB)->post(route('partner.venues.courts.store', $venueA), [
            'sport_category_id' => $this->futsalCategory->id,
            'name' => 'Hijack Court',
            'surface_type' => 'Vinyl',
            'hourly_price' => 100000,
            'status' => 'active',
        ])->assertForbidden();

        $this->actingAs($partnerB)->put(route('partner.venues.courts.update', [$venueA, $courtA]), [
            'sport_category_id' => $this->futsalCategory->id,
            'name' => 'Hijack Update',
            'surface_type' => 'Vinyl',
            'hourly_price' => 100000,
            'status' => 'active',
        ])->assertForbidden();

        $this->actingAs($partnerB)->delete(route('partner.venues.courts.destroy', [$venueA, $courtA]))
            ->assertForbidden();

        $this->actingAs($partnerB)->post(route('partner.venues.payment-accounts.store', $venueA), [
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Hacker',
            'status' => 'active',
        ])->assertForbidden();

        // Cross-venue nested model binding check returns 404
        ['user' => $partnerA2, 'venue' => $venueA2] = $this->createPartnerWithVenue();
        $this->actingAs($partnerA2)
            ->get(route('partner.venues.courts.show', [$venueA2, $courtA]))
            ->assertNotFound();
    }
}
