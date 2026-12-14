<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\OperatingHour;
use App\Models\PartnerProfile;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PublicCatalogAndAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private function createPartner(string $status = 'approved'): PartnerProfile
    {
        $user = User::create([
            'name' => 'Partner ' . uniqid(),
            'email' => 'partner_' . uniqid() . '@sportspace.test',
            'whatsapp_number' => '081234567890',
            'role' => 'partner',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        return PartnerProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Bisnis ' . $user->id,
            'whatsapp_number' => '081234567890',
            'district' => 'Banyuwangi',
            'status' => $status,
            'submitted_at' => now(),
        ]);
    }

    private function createCustomer(): User
    {
        return User::create([
            'name' => 'Customer ' . uniqid(),
            'email' => 'customer_' . uniqid() . '@sportspace.test',
            'whatsapp_number' => '081234567891',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);
    }

    private function createVenue(
        PartnerProfile $partner,
        string $name,
        string $district,
        float $price,
        string $sportSlug = 'futsal',
        string $status = 'approved'
    ): Venue {
        $cat = SportCategory::firstOrCreate(
            ['slug' => $sportSlug],
            ['name' => ucfirst($sportSlug), 'booking_model' => $sportSlug === 'gym' ? 'gym_access' : 'hourly_court', 'is_active' => true]
        );

        $venue = Venue::create([
            'partner_id' => $partner->id,
            'name' => $name,
            'slug' => str($name)->slug() . '-' . uniqid(),
            'district' => $district,
            'address' => 'Jl. Raya ' . $district,
            'description' => 'Deskripsi ' . $name,
            'facilities' => ['Parkir', 'Toilet'],
            'starting_price' => $price,
            'status' => $status,
        ]);

        $venue->sportCategories()->attach($cat->id);

        return $venue;
    }

    public function test_public_catalog_filters_searches_sorts_and_paginates(): void
    {
        $approvedPartner = $this->createPartner('approved');
        $pendingPartner = $this->createPartner('pending');

        $this->createVenue($approvedPartner, 'Arena Futsal Kota', 'Banyuwangi', 90000, 'futsal', 'approved');
        $this->createVenue($approvedPartner, 'GOR Badminton Rogojampi', 'Rogojampi', 150000, 'badminton', 'approved');
        $this->createVenue($approvedPartner, 'Hall Basket Genteng', 'Genteng', 250000, 'basketball', 'approved');
        $this->createVenue($approvedPartner, 'Hidden Pending Venue', 'Banyuwangi', 80000, 'futsal', 'pending');
        $this->createVenue($pendingPartner, 'Unapproved Partner Venue', 'Banyuwangi', 80000, 'futsal', 'approved');

        $this->get('/venues')
            ->assertOk()
            ->assertSee('Arena Futsal Kota')
            ->assertSee('GOR Badminton Rogojampi')
            ->assertSee('Hall Basket Genteng')
            ->assertDontSee('Hidden Pending Venue')
            ->assertDontSee('Unapproved Partner Venue');

        $this->get('/venues?q=Rogojampi')
            ->assertOk()
            ->assertSee('GOR Badminton Rogojampi')
            ->assertDontSee('Arena Futsal Kota');

        $this->get('/venues?sport=basket')
            ->assertOk()
            ->assertSee('Hall Basket Genteng')
            ->assertDontSee('Arena Futsal Kota');

        $this->get('/venues?price=under100')
            ->assertOk()
            ->assertSee('Arena Futsal Kota')
            ->assertDontSee('GOR Badminton Rogojampi');

        // Pagination: add 8 more approved venues (total 11 approved)
        for ($i = 1; $i <= 8; $i++) {
            $this->createVenue($approvedPartner, 'Venue Tambahan ' . $i, 'Banyuwangi', 110000, 'futsal', 'approved');
        }

        $page1 = $this->get('/venues');
        $page1->assertOk();
        $this->assertCount(9, $page1->viewData('venues'));

        $page2 = $this->get('/venues?page=2');
        $page2->assertOk();
        $this->assertCount(2, $page2->viewData('venues'));
    }

    public function test_availability_endpoint_respects_operating_hours_blocks_and_bookings(): void
    {
        $partner = $this->createPartner('approved');
        $customer = $this->createCustomer();
        $venue = $this->createVenue($partner, 'SportSpace Arena', 'Banyuwangi', 120000, 'futsal', 'approved');
        $cat = SportCategory::where('slug', 'futsal')->firstOrFail();

        $court = Court::create([
            'venue_id' => $venue->id,
            'sport_category_id' => $cat->id,
            'name' => 'Lapangan A',
            'surface_type' => 'Sintetis',
            'hourly_price' => 120000,
            'status' => 'active',
        ]);

        $targetDate = CarbonImmutable::now('Asia/Jakarta')->addDays(2);

        OperatingHour::create([
            'venue_id' => $venue->id,
            'day_of_week' => $targetDate->dayOfWeek,
            'open_time' => '08:00:00',
            'close_time' => '13:00:00',
            'is_closed' => false,
        ]);

        // Block 09:00 - 10:00
        CourtBlock::create([
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'block_date' => $targetDate->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'reason' => 'Perawatan rumput',
        ]);

        // Confirmed booking 10:00 - 11:00
        Booking::create([
            'booking_code' => 'BK-CONFIRMED-1',
            'customer_id' => $customer->id,
            'venue_id' => $venue->id,
            'booking_type' => 'court_hourly',
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'item_name_snapshot' => 'Lapangan A',
            'unit_price_snapshot' => 120000,
            'subtotal' => 120000,
            'service_fee' => 0,
            'total_amount' => 120000,
            'status' => 'confirmed',
        ]);

        // Expired pending_payment at 11:00 - 12:00 should NOT block
        Booking::create([
            'booking_code' => 'BK-EXPIRED-1',
            'customer_id' => $customer->id,
            'venue_id' => $venue->id,
            'booking_type' => 'court_hourly',
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 1,
            'item_name_snapshot' => 'Lapangan A',
            'unit_price_snapshot' => 120000,
            'subtotal' => 120000,
            'service_fee' => 0,
            'total_amount' => 120000,
            'status' => 'pending_payment',
            'expires_at' => now()->subMinutes(5),
        ]);

        // Active pending_payment at 12:00 - 13:00 SHOULD block
        Booking::create([
            'booking_code' => 'BK-PENDING-1',
            'customer_id' => $customer->id,
            'venue_id' => $venue->id,
            'booking_type' => 'court_hourly',
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '12:00:00',
            'end_time' => '13:00:00',
            'duration_hours' => 1,
            'item_name_snapshot' => 'Lapangan A',
            'unit_price_snapshot' => 120000,
            'subtotal' => 120000,
            'service_fee' => 0,
            'total_amount' => 120000,
            'status' => 'pending_payment',
            'expires_at' => now()->addMinutes(20),
        ]);

        $response = $this->getJson(route('venues.availability', [
            'slug' => $venue->slug,
            'court_id' => $court->id,
            'date' => $targetDate->toDateString(),
        ]));

        $response->assertOk()
            ->assertJsonPath('is_closed', false)
            ->assertJsonCount(5, 'slots');

        $slots = collect($response->json('slots'))->keyBy('start_time');

        $this->assertTrue($slots['08:00']['available']);
        $this->assertSame('available', $slots['08:00']['reason']);

        $this->assertFalse($slots['09:00']['available']);
        $this->assertSame('blocked', $slots['09:00']['reason']);

        $this->assertFalse($slots['10:00']['available']);
        $this->assertSame('booked', $slots['10:00']['reason']);

        $this->assertTrue($slots['11:00']['available']);
        $this->assertSame('available', $slots['11:00']['reason']);

        $this->assertFalse($slots['12:00']['available']);
        $this->assertSame('booked', $slots['12:00']['reason']);
    }
}
