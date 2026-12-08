<?php

namespace Tests\Feature;

use App\Models\PartnerProfile;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueImage;
use App\Services\PartnerOnboardingService;
use App\Services\VenueImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class PartnerOnboardingAndVenueTest extends TestCase
{
    use RefreshDatabase;

    private SportCategory $futsalCategory;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->futsalCategory = SportCategory::create([
            'name' => 'Futsal',
            'slug' => 'futsal',
            'booking_model' => 'hourly_court',
            'is_active' => true,
        ]);
    }

    private function validOnboardingPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Hendra Wijaya',
            'email' => 'hendra@banyuwangi.test',
            'whatsapp_number' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
            'venue_name' => 'Garuda Futsal Banyuwangi',
            'sport_categories' => [$this->futsalCategory->id],
            'description' => 'Lapangan futsal indoor berlantai vinyl di Banyuwangi Kota.',
            'facilities' => 'Parkir luas, Musala, Kantin',
            'starting_price' => 120000,
            'address' => 'Jl. Ahmad Yani No. 48, Kecamatan Banyuwangi, Kabupaten Banyuwangi',
            'district' => 'Banyuwangi Kota',
            'latitude' => -8.2135,
            'longitude' => 114.3672,
            'images' => [
                UploadedFile::fake()->image('court1.jpg', 800, 600)->size(500),
            ],
        ], $overrides);
    }

    private function createPartner(string $status = 'approved'): array
    {
        $user = User::create([
            'name' => 'Partner ' . uniqid(),
            'email' => 'partner_' . uniqid() . '@sportspace.test',
            'whatsapp_number' => '081234567890',
            'role' => 'partner',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $profile = PartnerProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Sport Group ' . $user->id,
            'whatsapp_number' => '081234567890',
            'district' => 'Banyuwangi Kota',
            'status' => $status,
            'submitted_at' => now(),
        ]);

        $venue = Venue::create([
            'partner_id' => $profile->id,
            'name' => 'Venue ' . $user->id,
            'slug' => 'venue-' . $user->id,
            'district' => 'Banyuwangi Kota',
            'address' => 'Jl. Ahmad Yani No. 1, Banyuwangi',
            'description' => 'Venue olahraga standar di Banyuwangi.',
            'facilities' => ['Parkir'],
            'starting_price' => 100000,
            'status' => 'pending',
        ]);

        $venue->sportCategories()->attach($this->futsalCategory->id);

        VenueImage::create([
            'venue_id' => $venue->id,
            'disk' => 'public',
            'path' => 'venues/' . $venue->id . '/seed.jpg',
            'original_name' => 'seed.jpg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => 1024,
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        return [$user, $profile, $venue];
    }

    private function createSuperAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'email' => 'admin_' . uniqid() . '@sportspace.test',
            'whatsapp_number' => '081200000001',
            'role' => 'super_admin',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_partner_can_register_with_pending_profile_pending_venue_and_valid_photos(): void
    {
        $response = $this->post('/register/mitra', $this->validOnboardingPayload([
            'images' => [
                UploadedFile::fake()->image('foto1.jpg', 800, 600)->size(400),
                UploadedFile::fake()->image('foto2.png', 800, 600)->size(400),
            ],
        ]));

        $response->assertRedirect(route('partner.overview'));
        $this->assertAuthenticated();

        $user = User::where('email', 'hendra@banyuwangi.test')->firstOrFail();
        $this->assertSame('partner', $user->role);

        $profile = $user->partnerProfile;
        $this->assertNotNull($profile);
        $this->assertSame('pending', $profile->status);

        $venue = $profile->venues()->first();
        $this->assertNotNull($venue);
        $this->assertSame('pending', $venue->status);
        $this->assertSame('Banyuwangi Kota', $venue->district);

        $images = $venue->images;
        $this->assertCount(2, $images);
        $this->assertTrue($images[0]->is_primary);
        $this->assertNotSame('foto1.jpg', basename($images[0]->path));
        Storage::disk('public')->assertExists($images[0]->path);
        Storage::disk('public')->assertExists($images[1]->path);
    }

    public function test_onboarding_rejects_more_than_8_images(): void
    {
        $images = [];
        for ($i = 0; $i < 9; $i++) {
            $images[] = UploadedFile::fake()->image("img{$i}.jpg")->size(200);
        }

        $response = $this->from('/register/mitra')->post('/register/mitra', $this->validOnboardingPayload([
            'images' => $images,
        ]));

        $response->assertSessionHasErrors('images');
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('venues', 0);
    }

    public function test_onboarding_rejects_image_larger_than_2mb(): void
    {
        $response = $this->from('/register/mitra')->post('/register/mitra', $this->validOnboardingPayload([
            'images' => [
                UploadedFile::fake()->image('huge.jpg')->size(2500),
            ],
        ]));

        $response->assertSessionHasErrors('images.0');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_onboarding_rejects_invalid_image_format(): void
    {
        $response = $this->from('/register/mitra')->post('/register/mitra', $this->validOnboardingPayload([
            'images' => [
                UploadedFile::fake()->create('document.pdf', 200, 'application/pdf'),
            ],
        ]));

        $response->assertSessionHasErrors('images.0');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_onboarding_rejects_venue_outside_banyuwangi_district_or_coordinates(): void
    {
        $responseDistrict = $this->from('/register/mitra')->post('/register/mitra', $this->validOnboardingPayload([
            'district' => 'Jakarta Selatan',
        ]));
        $responseDistrict->assertSessionHasErrors('district');

        $responseCoords = $this->from('/register/mitra')->post('/register/mitra', $this->validOnboardingPayload([
            'latitude' => -6.2088, // Jakarta
            'longitude' => 106.8456,
        ]));
        $responseCoords->assertSessionHasErrors(['latitude', 'longitude']);
        $this->assertDatabaseCount('venues', 0);
    }

    public function test_onboarding_failure_cleans_up_uploaded_files_and_rolls_back_records(): void
    {
        $mockImageService = Mockery::mock(VenueImageService::class)->makePartial();
        $mockImageService->shouldReceive('storeMany')->once()->andThrow(new \RuntimeException('Simulated failure'));
        $mockImageService->shouldReceive('deletePaths')->once();

        $service = new PartnerOnboardingService($mockImageService);

        $this->expectException(\RuntimeException::class);

        try {
            $service->register(
                $this->validOnboardingPayload(),
                [UploadedFile::fake()->image('test.jpg')->size(200)]
            );
        } finally {
            $this->assertDatabaseCount('users', 0);
            $this->assertDatabaseCount('partner_profiles', 0);
            $this->assertDatabaseCount('venues', 0);
            $this->assertDatabaseCount('venue_images', 0);
        }
    }

    public function test_pending_partner_cannot_access_operational_venue_management(): void
    {
        [$pendingPartner] = $this->createPartner('pending');

        $this->actingAs($pendingPartner)->get('/partner')->assertOk();
        $this->actingAs($pendingPartner)->get('/partner/venues')->assertForbidden();
        $this->actingAs($pendingPartner)->post('/partner/venues', [])->assertForbidden();
    }

    public function test_approved_partner_can_manage_own_venue_and_cannot_self_approve(): void
    {
        [$partner, , $venue] = $this->createPartner('approved');

        $this->actingAs($partner)->get('/partner/venues')->assertOk();
        $this->actingAs($partner)->get(route('partner.venues.show', $venue))->assertOk();

        // Attempt to self-approve a pending venue
        $this->actingAs($partner)->put(route('partner.venues.update', $venue), [
            'name' => 'Updated Name',
            'sport_categories' => [$this->futsalCategory->id],
            'description' => 'Deskripsi venue yang sudah diperbarui dengan lengkap.',
            'facilities' => 'Parkir, Musala',
            'starting_price' => 130000,
            'address' => 'Jl. Ahmad Yani No. 99, Kabupaten Banyuwangi',
            'district' => 'Rogojampi',
            'status' => 'approved',
        ])->assertRedirect(route('partner.venues'));

        $venue->refresh();
        $this->assertSame('Updated Name', $venue->name);
        $this->assertSame('pending', $venue->status);
    }

    public function test_partner_cannot_access_or_update_another_partners_venue(): void
    {
        [$partnerA] = $this->createPartner('approved');
        [, , $venueB] = $this->createPartner('approved');

        $this->actingAs($partnerA)->get(route('partner.venues.show', $venueB))->assertForbidden();
        $this->actingAs($partnerA)->put(route('partner.venues.update', $venueB), [
            'name' => 'Hijacked',
            'sport_categories' => [$this->futsalCategory->id],
            'description' => 'Deskripsi minimal 20 karakter untuk test.',
            'starting_price' => 100000,
            'address' => 'Jl. Test, Banyuwangi',
            'district' => 'Banyuwangi Kota',
        ])->assertForbidden();
    }

    public function test_customer_cannot_access_partner_venue_management(): void
    {
        $customer = User::create([
            'name' => 'Customer',
            'email' => 'cust@sportspace.test',
            'whatsapp_number' => '081234567899',
            'role' => 'customer',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($customer)->get('/partner/venues')->assertForbidden();
    }

    public function test_only_super_admin_can_approve_partner_and_partner_approval_does_not_auto_approve_venue(): void
    {
        $admin = $this->createSuperAdmin();
        [$partner, $profile, $venue] = $this->createPartner('pending');

        $this->actingAs($partner)->post(route('admin.partners.approve', $profile))->assertForbidden();

        $this->actingAs($admin)->post(route('admin.partners.approve', $profile))->assertRedirect();

        $this->assertSame('approved', $profile->fresh()->status);
        $this->assertSame('pending', $venue->fresh()->status);
    }

    public function test_only_super_admin_can_approve_venue_and_pending_venue_is_hidden_from_public(): void
    {
        $admin = $this->createSuperAdmin();
        [$partner, , $venue] = $this->createPartner('approved');

        // Pending venue must NOT appear on public /venues or /venues/{slug}
        $this->get('/venues')->assertDontSee($venue->name);
        $this->get('/venues/' . $venue->slug)->assertNotFound();

        // Partner cannot approve own venue via admin route
        $this->actingAs($partner)->post(route('admin.venues.approve', $venue))->assertForbidden();

        // Super Admin approves venue -> now publicly visible
        $this->actingAs($admin)->post(route('admin.venues.approve', $venue))->assertRedirect();
        $this->assertSame('approved', $venue->fresh()->status);

        $this->get('/venues')->assertSee($venue->name);
        $this->get('/venues/' . $venue->slug)->assertOk()->assertSee($venue->name);
    }
}
