<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\PartnerProfile;
use App\Models\Payment;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = 'customer', ?string $email = null): User
    {
        return User::create([
            'name' => ucfirst($role) . ' User',
            'email' => $email ?? ($role . '_' . uniqid() . '@sportspace.test'),
            'whatsapp_number' => '081234567890',
            'role' => $role,
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);
    }

    private function makePartnerWithVenue(string $profileStatus = 'approved'): array
    {
        $user = $this->makeUser('partner');
        $profile = PartnerProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Venue Group ' . $user->id,
            'whatsapp_number' => '081234567890',
            'district' => 'Banyuwangi Kota',
            'status' => $profileStatus,
            'submitted_at' => now(),
        ]);

        $cat = SportCategory::firstOrCreate(
            ['slug' => 'futsal'],
            ['name' => 'Futsal', 'booking_model' => 'hourly_court', 'is_active' => true]
        );

        $venue = Venue::create([
            'partner_id' => $profile->id,
            'name' => 'Venue ' . $user->id,
            'slug' => 'venue-' . $user->id,
            'district' => 'Banyuwangi Kota',
            'address' => 'Jl. Ahmad Yani, Banyuwangi',
            'description' => 'Venue uji coba Banyuwangi.',
            'facilities' => ['Parkir'],
            'starting_price' => 120000,
            'status' => 'approved',
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'sport_category_id' => $cat->id,
            'name' => 'Lapangan A',
            'surface_type' => 'Vinyl',
            'hourly_price' => 120000,
            'status' => 'active',
        ]);

        return [$user, $profile, $venue, $court];
    }

    public function test_public_pages_remain_accessible_by_guests(): void
    {
        [, , $venue] = $this->makePartnerWithVenue('approved');

        $this->get('/')->assertOk();
        $this->get('/venues')->assertOk();
        $this->get('/venues/' . $venue->slug)->assertOk();
        $this->get('/cara-kerja')->assertOk();
        $this->get('/mitra')->assertOk();
    }

    public function test_user_can_login_successfully_and_session_is_regenerated(): void
    {
        $customer = $this->makeUser('customer', 'raka@sportspace.test');
        $oldToken = csrf_token();

        $response = $this->post('/login', [
            'email' => 'raka@sportspace.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('customer.overview'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        $this->makeUser('customer', 'raka@sportspace.test');

        $response = $this->from('/login')->post('/login', [
            'email' => 'raka@sportspace.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_customer_can_register_with_hashed_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@sportspace.test',
            'whatsapp_number' => '081234567899',
            'password' => 'sport12345',
            'password_confirmation' => 'sport12345',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('customer.overview'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@sportspace.test')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('sport12345', $user->password));
    }

    public function test_authenticated_user_can_logout_and_session_is_invalidated(): void
    {
        $customer = $this->makeUser('customer');

        $this->actingAs($customer);
        $response = $this->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_protected_dashboards(): void
    {
        $this->get('/customer')->assertRedirect('/login');
        $this->get('/partner')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_customer_cannot_access_partner_or_admin_dashboards(): void
    {
        $customer = $this->makeUser('customer');

        $this->actingAs($customer)->get('/partner')->assertForbidden();
        $this->actingAs($customer)->get('/partner/venues')->assertForbidden();
        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_partner_cannot_access_super_admin_dashboard(): void
    {
        [$partner] = $this->makePartnerWithVenue('approved');

        $this->actingAs($partner)->get('/admin')->assertForbidden();
        $this->actingAs($partner)->get('/admin/payments')->assertForbidden();
    }

    public function test_pending_and_rejected_partners_cannot_access_partner_approved_routes(): void
    {
        [$pendingPartner] = $this->makePartnerWithVenue('pending');
        [$rejectedPartner] = $this->makePartnerWithVenue('rejected');

        $this->actingAs($pendingPartner)->get('/partner')->assertOk();
        $this->actingAs($pendingPartner)->get('/partner/venues')->assertForbidden();
        $this->actingAs($pendingPartner)->get('/partner/courts')->assertForbidden();

        $this->actingAs($rejectedPartner)->get('/partner/venues')->assertForbidden();
    }

    public function test_approved_partner_can_access_partner_dashboard_and_operational_routes(): void
    {
        [$approvedPartner] = $this->makePartnerWithVenue('approved');

        $this->actingAs($approvedPartner)->get('/partner')->assertOk();
        $this->actingAs($approvedPartner)->get('/partner/venues')->assertOk();
        $this->actingAs($approvedPartner)->get('/partner/courts')->assertOk();
    }

    public function test_customer_cannot_access_or_review_another_customers_booking(): void
    {
        $customerA = $this->makeUser('customer');
        $customerB = $this->makeUser('customer');
        [, , $venue, $court] = $this->makePartnerWithVenue('approved');

        $bookingA = Booking::create([
            'booking_code' => 'SS-AUTH-001',
            'customer_id' => $customerA->id,
            'venue_id' => $venue->id,
            'booking_type' => 'court_hourly',
            'court_id' => $court->id,
            'booking_date' => '2026-12-20',
            'start_time' => '18:00:00',
            'end_time' => '19:00:00',
            'duration_hours' => 1,
            'item_name_snapshot' => 'Lapangan A',
            'unit_price_snapshot' => 120000,
            'subtotal' => 120000,
            'service_fee' => 5000,
            'total_amount' => 125000,
            'status' => 'completed',
        ]);

        $this->assertTrue(Gate::forUser($customerA)->allows('view', $bookingA));
        $this->assertTrue(Gate::forUser($customerA)->allows('create', [\App\Models\Review::class, $bookingA]));

        $this->assertFalse(Gate::forUser($customerB)->allows('view', $bookingA));
        $this->assertFalse(Gate::forUser($customerB)->allows('uploadProof', $bookingA));
        $this->assertFalse(Gate::forUser($customerB)->allows('cancel', $bookingA));
        $this->assertFalse(Gate::forUser($customerB)->allows('create', [\App\Models\Review::class, $bookingA]));
    }

    public function test_partner_cannot_manage_venue_owned_by_another_partner(): void
    {
        [$partnerA, , $venueA] = $this->makePartnerWithVenue('approved');
        [$partnerB] = $this->makePartnerWithVenue('approved');

        $this->assertTrue(Gate::forUser($partnerA)->allows('update', $venueA));
        $this->assertTrue(Gate::forUser($partnerA)->allows('manageImages', $venueA));

        $this->assertFalse(Gate::forUser($partnerB)->allows('view', $venueA));
        $this->assertFalse(Gate::forUser($partnerB)->allows('update', $venueA));
        $this->assertFalse(Gate::forUser($partnerB)->allows('manageImages', $venueA));
    }

    public function test_only_super_admin_can_verify_payments(): void
    {
        $admin = $this->makeUser('super_admin');
        $customer = $this->makeUser('customer');
        [$partner, , $venue, $court] = $this->makePartnerWithVenue('approved');

        $booking = Booking::create([
            'booking_code' => 'SS-PAY-001',
            'customer_id' => $customer->id,
            'venue_id' => $venue->id,
            'booking_type' => 'court_hourly',
            'court_id' => $court->id,
            'booking_date' => '2026-12-21',
            'start_time' => '19:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 1,
            'item_name_snapshot' => 'Lapangan A',
            'unit_price_snapshot' => 120000,
            'subtotal' => 120000,
            'service_fee' => 5000,
            'total_amount' => 125000,
            'status' => 'pending_verification',
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'bank_name_snapshot' => 'BCA',
            'account_number_snapshot' => '1234567890',
            'account_holder_snapshot' => 'Venue Test',
            'amount' => 125000,
            'status' => 'pending_verification',
        ]);

        $this->assertTrue(Gate::forUser($admin)->allows('verify', $payment));
        $this->assertFalse(Gate::forUser($partner)->allows('verify', $payment));
        $this->assertFalse(Gate::forUser($customer)->allows('verify', $payment));

        $this->actingAs($admin)->get('/admin/payments')->assertOk();
        $this->actingAs($partner)->get('/admin/payments')->assertForbidden();
        $this->actingAs($customer)->get('/admin/payments')->assertForbidden();
    }
}
