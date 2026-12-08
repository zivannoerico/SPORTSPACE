<?php

namespace App\Services;

use App\Models\PartnerProfile;
use App\Models\Venue;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VenueManagementService
{
    public function __construct(private readonly VenueImageService $imageService)
    {
    }

    /**
     * Create an additional venue for an approved partner (starts as pending).
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $images
     */
    public function createForPartner(PartnerProfile $partner, array $data, array $images): Venue
    {
        $storedPaths = [];

        try {
            return DB::transaction(function () use ($partner, $data, $images, &$storedPaths): Venue {
                $venue = Venue::create([
                    'partner_id' => $partner->id,
                    'name' => $data['name'],
                    'slug' => (Str::slug($data['name']) ?: 'venue') . '-' . Str::lower(Str::random(6)),
                    'district' => $data['district'],
                    'address' => $data['address'],
                    'description' => $data['description'],
                    'facilities' => $this->normalizeFacilities($data['facilities'] ?? []),
                    'starting_price' => $data['starting_price'],
                    'latitude' => $data['latitude'] ?? null,
                    'longitude' => $data['longitude'] ?? null,
                    'status' => 'pending',
                ]);

                $venue->sportCategories()->sync($data['sport_categories']);
                $storedPaths = $this->imageService->storeMany($venue, $images);

                return $venue;
            });
        } catch (\Throwable $e) {
            $this->imageService->deletePaths($storedPaths);
            throw $e;
        }
    }

    /**
     * Update partner-owned venue. Never allows partner to self-approve.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateForPartner(Venue $venue, array $data): Venue
    {
        return DB::transaction(function () use ($venue, $data): Venue {
            $nextStatus = $venue->status;

            // Rejected venue returns to pending upon partner resubmission
            if ($venue->status === 'rejected') {
                $nextStatus = 'pending';
            } elseif (isset($data['status']) && in_array($data['status'], ['approved', 'inactive'], true)) {
                // Partner can only toggle approved <-> inactive if already approved
                if (in_array($venue->status, ['approved', 'inactive'], true)) {
                    $nextStatus = $data['status'];
                }
            }

            $venue->update([
                'name' => $data['name'],
                'district' => $data['district'],
                'address' => $data['address'],
                'description' => $data['description'],
                'facilities' => $this->normalizeFacilities($data['facilities'] ?? []),
                'starting_price' => $data['starting_price'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'status' => $nextStatus,
                'rejection_reason' => $nextStatus === 'pending' ? null : $venue->rejection_reason,
            ]);

            if (isset($data['sport_categories'])) {
                $venue->sportCategories()->sync($data['sport_categories']);
            }

            return $venue->fresh();
        });
    }

    /**
     * @param  array<int, string>|string  $facilities
     * @return array<int, string>
     */
    private function normalizeFacilities(array|string $facilities): array
    {
        if (is_string($facilities)) {
            return array_values(array_filter(array_map('trim', explode(',', $facilities))));
        }

        return array_values(array_filter(array_map('trim', $facilities)));
    }
}
