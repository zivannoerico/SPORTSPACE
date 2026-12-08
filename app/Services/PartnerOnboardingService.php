<?php

namespace App\Services;

use App\Models\PartnerProfile;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PartnerOnboardingService
{
    public function __construct(private readonly VenueImageService $imageService)
    {
    }

    /**
     * Atomically register partner user, pending partner profile, pending venue, and venue photos.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $images
     * @return array{user: User, profile: PartnerProfile, venue: Venue}
     */
    public function register(array $data, array $images): array
    {
        $storedPaths = [];

        try {
            return DB::transaction(function () use ($data, $images, &$storedPaths): array {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'whatsapp_number' => $data['whatsapp_number'],
                    'role' => 'partner',
                    'status' => 'active',
                    'password' => Hash::make($data['password']),
                ]);

                $profile = PartnerProfile::create([
                    'user_id' => $user->id,
                    'business_name' => $data['venue_name'],
                    'whatsapp_number' => $data['whatsapp_number'],
                    'district' => $data['district'],
                    'status' => 'pending',
                    'submitted_at' => now(),
                ]);

                $venue = Venue::create([
                    'partner_id' => $profile->id,
                    'name' => $data['venue_name'],
                    'slug' => $this->generateUniqueSlug($data['venue_name']),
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

                return compact('user', 'profile', 'venue');
            });
        } catch (\Throwable $e) {
            $this->imageService->deletePaths($storedPaths);
            throw $e;
        }
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'venue';

        return $base . '-' . Str::lower(Str::random(6));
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
