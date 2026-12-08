<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\GymPackage;
use App\Models\OperatingHour;
use App\Models\PartnerProfile;
use App\Models\Payment;
use App\Models\Review;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueImage;
use App\Models\VenuePaymentAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_fifteen_sportspace_models_and_relationships_resolve_correctly(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'whatsapp_number' => '081200000001',
            'role' => 'super_admin',
            'status' => 'active',
            'password' => 'secret123',
        ]);

        $partnerUser = User::create([
            'name' => 'Partner Test',
            'email' => 'partner@test.local',
            'whatsapp_number' => '081200000002',
            'role' => 'partner',
            'status' => 'active',
            'password' => 'secret123',
        ]);

        $customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.local',
            'whatsapp_number' => '081200000003',
            'role' => 'customer',
            'status' => 'active',
            'password' => 'secret123',
        ]);

        $profile = PartnerProfile::create([
            'user_id' => $partnerUser->id,
            'business_name' => 'Banyuwangi Sport',
            'whatsapp_number' => '081200000002',
            'district' => 'Banyuwangi Kota',
            'status' => 'approved',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'submitted_at' => now(),
        ]);

        $futsalCat = SportCategory::create([
            'name' => 'Futsal',
            'slug' => 'futsal',
            'booking_model' => 'hourly_court',
            'is_active' => true,
        ]);

        $venue = Venue::create([
            'partner_id' => $profile->id,
            'name' => 'Arena Test Banyuwangi',
            'slug' => 'arena-test-banyuwangi',
            'district' => 'Banyuwangi Kota',
            'address' => 'Jl. Ahmad Yani No. 1, Banyuwangi',
            'description' => 'Venue contoh untuk uji relasi.',
            'facilities' => ['Parkir', 'Musala'],
            'starting_price' => 120000,
            'status' => 'approved',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        $venue->sportCategories()->attach($futsalCat->id);

        $image = VenueImage::create([
            'venue_id' => $venue->id,
            'disk' => 'public',
            'path' => 'images/venues/futsal.jpg',
            'original_name' => 'futsal.jpg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => 500000,
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'sport_category_id' => $futsalCat->id,
            'name' => 'Lapangan A',
            'surface_type' => 'Vinyl',
            'dimensions' => '25m x 15m',
            'hourly_price' => 120000,
            'status' => 'active',
        ]);

        $gymPkg = GymPackage::create([
            'venue_id' => $venue->id,
            'name' => 'Daily Pass',
            'access_type' => 'daily_pass',
            'duration_days' => 1,
            'session_quota' => null,
            'price' => 60000,
            'perks' => ['Loker', 'Shower'],
            'status' => 'active',
        ]);

        $hour = OperatingHour::create([
            'venue_id' => $venue->id,
            'day_of_week' => 1,
            'open_time' => '07:00:00',
            'close_time' => '22:00:00',
            'is_closed' => false,
        ]);

        $block = CourtBlock::create([
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'block_date' => '2026-12-20',
            'start_time' => '12:00:00',
            'end_time' => '14:00:00',
            'reason' => 'Perawatan rutin',
            'created_by' => $partnerUser->id,
        ]);

        $account = VenuePaymentAccount::create([
            'venue_id' => $venue->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Arena Test Banyuwangi',
            'status' => 'active',
            'is_primary' => true,
        ]);

        $booking = Booking::create([
            'booking_code' => 'SS-TEST-0001',
            'customer_id' => $customer->id,
            'venue_id' => $venue->id,
            'booking_type' => 'court_hourly',
            'court_id' => $court->id,
            'booking_date' => '2026-12-10',
            'start_time' => '19:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 1,
            'item_name_snapshot' => 'Lapangan A',
            'unit_price_snapshot' => 120000,
            'subtotal' => 120000,
            'service_fee' => 5000,
            'total_amount' => 125000,
            'status' => 'completed',
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_account_id' => $account->id,
            'bank_name_snapshot' => $account->bank_name,
            'account_number_snapshot' => $account->account_number,
            'account_holder_snapshot' => $account->account_holder,
            'amount' => 125000,
            'status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $history = BookingStatusHistory::create([
            'booking_id' => $booking->id,
            'previous_status' => 'pending_payment',
            'new_status' => 'completed',
            'changed_by' => $admin->id,
            'reason' => 'Selesai',
            'created_at' => now(),
        ]);

        $review = Review::create([
            'booking_id' => $booking->id,
            'venue_id' => $venue->id,
            'customer_id' => $customer->id,
            'rating' => 5,
            'comment' => 'Lapangan bersih dan nyaman.',
            'is_visible' => true,
        ]);

        $this->assertTrue($admin->isSuperAdmin());
        $this->assertTrue($partnerUser->isPartner());
        $this->assertTrue($customer->isCustomer());
        $this->assertSame($profile->id, $partnerUser->partnerProfile->id);
        $this->assertSame($admin->id, $profile->reviewer->id);
        $this->assertCount(1, $profile->venues);
        $this->assertSame($image->id, $venue->primaryImage->id);
        $this->assertCount(1, $venue->sportCategories);
        $this->assertCount(1, $venue->courts);
        $this->assertCount(1, $venue->gymPackages);
        $this->assertSame($hour->id, $venue->operatingHours->first()->id);
        $this->assertSame($block->id, $court->blocks->first()->id);
        $this->assertSame($account->id, $venue->primaryPaymentAccount->id);
        $this->assertSame($payment->id, $booking->payment->id);
        $this->assertSame($history->id, $booking->statusHistories->first()->id);
        $this->assertSame($review->id, $booking->review->id);
        $this->assertCount(1, $venue->reviews);
        $this->assertCount(1, $customer->reviews);
        $this->assertSame(1, $gymPkg->duration_days);
    }
}
