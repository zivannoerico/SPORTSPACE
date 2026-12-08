<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\GymPackage;
use App\Models\OperatingHour;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePaymentAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VenueOperationsService
{
    /*
    |--------------------------------------------------------------------------
    | Court Management
    |--------------------------------------------------------------------------
    */
    public function createCourt(Venue $venue, array $data): Court
    {
        if ($venue->status !== 'approved') {
            throw ValidationException::withMessages([
                'venue' => 'Lapangan hanya dapat ditambahkan pada venue yang sudah disetujui.',
            ]);
        }

        $category = SportCategory::findOrFail($data['sport_category_id']);
        if ($category->booking_model !== 'hourly_court') {
            throw ValidationException::withMessages([
                'sport_category_id' => 'Kategori olahraga ini tidak menggunakan model lapangan per jam.',
            ]);
        }

        if (! $venue->sportCategories()->whereKey($category->id)->exists()) {
            throw ValidationException::withMessages([
                'sport_category_id' => 'Kategori olahraga harus termasuk kategori yang terdaftar pada venue ini.',
            ]);
        }

        return Court::create([
            'venue_id' => $venue->id,
            'sport_category_id' => $category->id,
            'name' => $data['name'],
            'surface_type' => $data['surface_type'],
            'dimensions' => $data['dimensions'] ?? null,
            'hourly_price' => $data['hourly_price'],
            'status' => $data['status'] ?? 'active',
        ]);
    }

    public function updateCourt(Venue $venue, Court $court, array $data): Court
    {
        if ($court->venue_id !== $venue->id) {
            abort(404);
        }

        $category = SportCategory::findOrFail($data['sport_category_id']);
        if ($category->booking_model !== 'hourly_court' || ! $venue->sportCategories()->whereKey($category->id)->exists()) {
            throw ValidationException::withMessages([
                'sport_category_id' => 'Kategori olahraga tidak valid untuk lapangan pada venue ini.',
            ]);
        }

        $court->update([
            'sport_category_id' => $category->id,
            'name' => $data['name'],
            'surface_type' => $data['surface_type'],
            'dimensions' => $data['dimensions'] ?? null,
            'hourly_price' => $data['hourly_price'],
            'status' => $data['status'],
        ]);

        return $court->fresh();
    }

    public function deleteOrDeactivateCourt(Venue $venue, Court $court): string
    {
        if ($court->venue_id !== $venue->id) {
            abort(404);
        }

        if ($court->bookings()->exists()) {
            throw ValidationException::withMessages([
                'court' => 'Lapangan memiliki riwayat booking sehingga tidak dapat dihapus. Silakan ubah statusnya menjadi nonaktif.',
            ]);
        }

        $court->delete();

        return 'Lapangan berhasil dihapus.';
    }

    /*
    |--------------------------------------------------------------------------
    | Gym Package Management
    |--------------------------------------------------------------------------
    */
    public function createGymPackage(Venue $venue, array $data): GymPackage
    {
        if ($venue->status !== 'approved') {
            throw ValidationException::withMessages([
                'venue' => 'Paket gym hanya dapat ditambahkan pada venue yang sudah disetujui.',
            ]);
        }

        if (! $venue->sportCategories()->where('slug', 'gym')->exists()) {
            throw ValidationException::withMessages([
                'venue' => 'Paket Gym hanya dapat dibuat pada venue yang memiliki kategori Gym.',
            ]);
        }

        return GymPackage::create([
            'venue_id' => $venue->id,
            'name' => $data['name'],
            'access_type' => $data['access_type'],
            'duration_days' => $data['duration_days'],
            'session_quota' => $data['access_type'] === 'session_pack' ? ($data['session_quota'] ?? null) : null,
            'price' => $data['price'],
            'perks' => $this->normalizePerks($data['perks'] ?? []),
            'status' => $data['status'] ?? 'active',
        ]);
    }

    public function updateGymPackage(Venue $venue, GymPackage $package, array $data): GymPackage
    {
        if ($package->venue_id !== $venue->id) {
            abort(404);
        }

        $package->update([
            'name' => $data['name'],
            'access_type' => $data['access_type'],
            'duration_days' => $data['duration_days'],
            'session_quota' => $data['access_type'] === 'session_pack' ? ($data['session_quota'] ?? null) : null,
            'price' => $data['price'],
            'perks' => $this->normalizePerks($data['perks'] ?? []),
            'status' => $data['status'],
        ]);

        return $package->fresh();
    }

    public function deleteGymPackage(Venue $venue, GymPackage $package): void
    {
        if ($package->venue_id !== $venue->id) {
            abort(404);
        }

        if ($package->bookings()->exists()) {
            throw ValidationException::withMessages([
                'gym_package' => 'Paket gym memiliki riwayat transaksi sehingga tidak dapat dihapus. Ubah status menjadi nonaktif.',
            ]);
        }

        $package->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | Operating Hours Management (1 interval per day)
    |--------------------------------------------------------------------------
    */
    public function syncOperatingHours(Venue $venue, array $hours): void
    {
        DB::transaction(function () use ($venue, $hours): void {
            foreach ($hours as $day => $row) {
                $isClosed = filter_var($row['is_closed'] ?? false, FILTER_VALIDATE_BOOLEAN);

                OperatingHour::updateOrCreate(
                    [
                        'venue_id' => $venue->id,
                        'day_of_week' => (int) $day,
                    ],
                    [
                        'open_time' => $isClosed ? null : ($row['open_time'] . ':00'),
                        'close_time' => $isClosed ? null : ($row['close_time'] . ':00'),
                        'is_closed' => $isClosed,
                    ]
                );
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Court Blocks Management (Overlap & Active Booking Protection)
    |--------------------------------------------------------------------------
    */
    public function createCourtBlock(Venue $venue, User $actor, array $data): CourtBlock
    {
        return $this->saveCourtBlock($venue, $actor, $data);
    }

    public function updateCourtBlock(Venue $venue, CourtBlock $block, User $actor, array $data): CourtBlock
    {
        if ($block->venue_id !== $venue->id) {
            abort(404);
        }

        return $this->saveCourtBlock($venue, $actor, $data, $block);
    }

    private function saveCourtBlock(Venue $venue, User $actor, array $data, ?CourtBlock $editing = null): CourtBlock
    {
        $courtId = ! empty($data['court_id']) ? (int) $data['court_id'] : null;
        $blockDate = $data['block_date'];
        $startTime = ! empty($data['start_time']) ? $data['start_time'] . ':00' : null;
        $endTime = ! empty($data['end_time']) ? $data['end_time'] . ':00' : null;

        return DB::transaction(function () use ($venue, $actor, $courtId, $blockDate, $startTime, $endTime, $data, $editing): CourtBlock {
            // Lock target court (or venue) to prevent race conditions
            if ($courtId !== null) {
                $court = Court::whereKey($courtId)->where('venue_id', $venue->id)->lockForUpdate()->first();
                if (! $court) {
                    throw ValidationException::withMessages([
                        'court_id' => 'Lapangan tidak ditemukan pada venue ini.',
                    ]);
                }
            } else {
                Venue::whereKey($venue->id)->lockForUpdate()->firstOrFail();
            }

            // 1. Check overlap against existing CourtBlocks
            $blockQuery = CourtBlock::where('venue_id', $venue->id)
                ->whereDate('block_date', $blockDate)
                ->when($editing, fn ($q) => $q->where('id', '!=', $editing->id))
                ->when(
                    $courtId !== null,
                    fn ($q) => $q->where(fn ($sub) => $sub->where('court_id', $courtId)->orWhereNull('court_id')),
                    fn ($q) => $q // Venue-wide block conflicts with any block on that date
                );

            if ($startTime !== null && $endTime !== null) {
                $blockConflict = $blockQuery->where(function ($q) use ($startTime, $endTime): void {
                    $q->whereNull('start_time')
                        ->orWhere(function ($overlap) use ($startTime, $endTime): void {
                            $overlap->where('start_time', '<', $endTime)
                                ->where('end_time', '>', $startTime);
                        });
                })->exists();
            } else {
                $blockConflict = $blockQuery->exists();
            }

            if ($blockConflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal blokir bertabrakan dengan jadwal blokir lain yang sudah ada.',
                ]);
            }

            // 2. Check overlap against active Bookings (do NOT cancel or delete existing bookings)
            $bookingQuery = Booking::where('venue_id', $venue->id)
                ->where('booking_type', 'court_hourly')
                ->whereDate('booking_date', $blockDate)
                ->when($courtId !== null, fn ($q) => $q->where('court_id', $courtId))
                ->where(function ($q): void {
                    $q->whereIn('status', ['pending_verification', 'confirmed'])
                        ->orWhere(function ($pending): void {
                            $pending->where('status', 'pending_payment')
                                ->where(function ($exp): void {
                                    $exp->whereNull('expires_at')->orWhere('expires_at', '>', now());
                                });
                        });
                });

            if ($startTime !== null && $endTime !== null) {
                $bookingConflict = $bookingQuery
                    ->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime)
                    ->exists();
            } else {
                $bookingConflict = $bookingQuery->exists();
            }

            if ($bookingConflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal blokir bertabrakan dengan booking aktif yang sudah ada pada tanggal tersebut.',
                ]);
            }

            if ($editing) {
                $editing->update([
                    'court_id' => $courtId,
                    'block_date' => $blockDate,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'reason' => $data['reason'],
                ]);

                return $editing->fresh();
            }

            return CourtBlock::create([
                'venue_id' => $venue->id,
                'court_id' => $courtId,
                'block_date' => $blockDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'reason' => $data['reason'],
                'created_by' => $actor->id,
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Venue Payment Accounts
    |--------------------------------------------------------------------------
    */
    public function createPaymentAccount(Venue $venue, array $data): VenuePaymentAccount
    {
        return DB::transaction(function () use ($venue, $data): VenuePaymentAccount {
            $status = $data['status'] ?? 'active';
            $isPrimary = ($data['is_primary'] ?? false) && $status === 'active';

            if (! $venue->paymentAccounts()->exists() && $status === 'active') {
                $isPrimary = true;
            }

            if ($isPrimary) {
                $venue->paymentAccounts()->update(['is_primary' => false]);
            }

            return VenuePaymentAccount::create([
                'venue_id' => $venue->id,
                'bank_name' => $data['bank_name'],
                'account_number' => trim($data['account_number']),
                'account_holder' => $data['account_holder'],
                'status' => $status,
                'is_primary' => $isPrimary,
            ]);
        });
    }

    public function updatePaymentAccount(Venue $venue, VenuePaymentAccount $account, array $data): VenuePaymentAccount
    {
        if ($account->venue_id !== $venue->id) {
            abort(404);
        }

        return DB::transaction(function () use ($venue, $account, $data): VenuePaymentAccount {
            $status = $data['status'];
            $isPrimary = ($data['is_primary'] ?? $account->is_primary) && $status === 'active';

            if ($isPrimary) {
                $venue->paymentAccounts()->where('id', '!=', $account->id)->update(['is_primary' => false]);
            }

            $account->update([
                'bank_name' => $data['bank_name'],
                'account_number' => trim($data['account_number']),
                'account_holder' => $data['account_holder'],
                'status' => $status,
                'is_primary' => $isPrimary,
            ]);

            return $account->fresh();
        });
    }

    public function deletePaymentAccount(Venue $venue, VenuePaymentAccount $account): void
    {
        if ($account->venue_id !== $venue->id) {
            abort(404);
        }

        if ($account->payments()->exists()) {
            throw ValidationException::withMessages([
                'payment_account' => 'Rekening ini sudah terkait dengan riwayat pembayaran sehingga tidak dapat dihapus. Ubah statusnya menjadi nonaktif.',
            ]);
        }

        $account->delete();
    }

    /**
     * @param  array<int, string>|string  $perks
     * @return array<int, string>
     */
    private function normalizePerks(array|string $perks): array
    {
        if (is_string($perks)) {
            return array_values(array_filter(array_map('trim', explode(',', $perks))));
        }

        return array_values(array_filter(array_map('trim', $perks)));
    }
}
