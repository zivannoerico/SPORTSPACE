<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\PartnerProfile;
use App\Models\Payment;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePaymentAccount;
use App\Services\BookingService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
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

    private function createBookingFixture(User $customer): array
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

        $venue = Venue::create([
            'partner_id' => $partner->id,
            'name' => 'Arena Banyuwangi',
            'slug' => 'arena-banyuwangi-' . uniqid(),
            'district' => 'Banyuwangi',
            'address' => 'Jl. Jenderal Sudirman No. 10',
            'description' => 'Arena futsal lengkap.',
            'facilities' => ['Parkir'],
            'starting_price' => 100000,
            'status' => 'approved',
        ]);
        $venue->sportCategories()->attach($futsal->id);

        $court = Court::create([
            'venue_id' => $venue->id,
            'sport_category_id' => $futsal->id,
            'name' => 'Lapangan Utama',
            'surface_type' => 'Sintetis',
            'hourly_price' => 100000,
            'status' => 'active',
        ]);

        VenuePaymentAccount::create([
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

        $booking = app(BookingService::class)->createCourtBooking($customer, [
            'venue_id' => $venue->id,
            'court_id' => $court->id,
            'booking_date' => $targetDate->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
        ]);

        return [$booking, $partnerUser];
    }

    public function test_customer_upload_private_proof_access_and_rejection_reupload_flow(): void
    {
        Storage::fake('local');

        $customerA = $this->createUser('customer');
        $customerB = $this->createUser('customer');
        $otherPartner = $this->createUser('partner');
        $admin = $this->createUser('super_admin');

        [$booking, $ownerPartner] = $this->createBookingFixture($customerA);
        $payment = $booking->payment;

        // Customer B cannot upload proof
        $this->actingAs($customerB)->post(route('customer.bookings.payment-proof.store', $booking->booking_code), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertForbidden();

        // Invalid mime type rejected
        $this->actingAs($customerA)->post(route('customer.bookings.payment-proof.store', $booking->booking_code), [
            'proof' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('proof');

        // Valid upload by owner customer
        $this->actingAs($customerA)->post(route('customer.bookings.payment-proof.store', $booking->booking_code), [
            'proof' => UploadedFile::fake()->image('bukti1.png'),
        ])->assertRedirect(route('customer.bookings.show', $booking->booking_code));

        $booking->refresh();
        $payment->refresh();

        $this->assertSame('pending_verification', $booking->status);
        $this->assertSame('pending_verification', $payment->status);
        $this->assertNotNull($payment->proof_path);
        Storage::disk('local')->assertExists($payment->proof_path);

        // Private proof route authorization
        \Illuminate\Support\Facades\Auth::logout();
        $this->get(route('payments.proof', $payment))->assertRedirect(route('login'));
        $this->actingAs($customerB)->get(route('payments.proof', $payment))->assertForbidden();
        $this->actingAs($otherPartner)->get(route('payments.proof', $payment))->assertForbidden();
        $this->actingAs($customerA)->get(route('payments.proof', $payment))->assertOk();
        $this->actingAs($ownerPartner)->get(route('payments.proof', $payment))->assertOk();
        $this->actingAs($admin)->get(route('payments.proof', $payment))->assertOk();

        // Non-admin cannot reject or approve
        $this->actingAs($customerA)->post(route('admin.payments.approve', $payment))->assertForbidden();

        // Admin rejects without reason fails validation
        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'reason' => 'abc',
        ])->assertSessionHasErrors('reason');

        // Admin rejects with reason
        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'reason' => 'Nominal transfer tidak sesuai tagihan.',
        ])->assertRedirect(route('admin.payments'));

        $booking->refresh();
        $payment->refresh();
        $this->assertSame('rejected', $booking->status);
        $this->assertSame('rejected', $payment->status);
        $this->assertSame('Nominal transfer tidak sesuai tagihan.', $payment->rejection_reason);
        $this->assertSame($admin->id, $payment->verified_by);

        $oldPath = $payment->proof_path;

        // Customer re-uploads corrected proof
        $this->actingAs($customerA)->post(route('customer.bookings.payment-proof.store', $booking->booking_code), [
            'proof' => UploadedFile::fake()->image('bukti2.webp'),
        ])->assertRedirect();

        $payment->refresh();
        $booking->refresh();
        $this->assertSame('pending_verification', $payment->status);
        $this->assertSame('pending_verification', $booking->status);
        $this->assertNull($payment->rejection_reason);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($payment->proof_path);

        // Admin approves payment
        $this->actingAs($admin)->get(route('admin.payments'))->assertOk();
        $this->actingAs($admin)->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments'));

        $booking->refresh();
        $payment->refresh();
        $this->assertSame('verified', $payment->status);
        $this->assertSame('confirmed', $booking->status);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);
    }

    public function test_expired_pending_payment_cannot_upload_proof(): void
    {
        Storage::fake('local');
        $customer = $this->createUser('customer');
        [$booking] = $this->createBookingFixture($customer);

        $booking->update(['expires_at' => now()->subMinute()]);

        $this->actingAs($customer)->post(route('customer.bookings.payment-proof.store', $booking->booking_code), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHasErrors('proof');
    }
}
