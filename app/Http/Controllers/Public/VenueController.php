<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use App\Models\Venue;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(): View
    {
        $dbVenues = Venue::publiclyVisible()
            ->with(['images', 'sportCategories'])
            ->latest()
            ->get();

        $sample = require resource_path('data/sample.php');
        $sports = $sample['sports'];

        $venues = $dbVenues->map(function (Venue $v) {
            $primaryCat = $v->sportCategories->first();
            $sportKey = match ($primaryCat?->slug) {
                'basketball' => 'basket',
                default => $primaryCat?->slug ?? 'futsal',
            };
            $primaryImg = $v->images->firstWhere('is_primary', true) ?? $v->images->first();
            $imgPath = $primaryImg
                ? (str_starts_with($primaryImg->path, 'images/') ? $primaryImg->path : 'storage/' . $primaryImg->path)
                : 'images/venues/futsal.jpg';

            return [
                'slug' => $v->slug,
                'name' => $v->name,
                'sport' => $sportKey,
                'sports' => $v->sportCategories->map(fn (SportCategory $c) => $c->slug === 'basketball' ? 'basket' : $c->slug)->all(),
                'city' => $v->district,
                'location' => 'Kecamatan ' . $v->district . ', Kabupaten Banyuwangi',
                'address' => $v->address,
                'price' => (float) $v->starting_price,
                'price_unit' => $sportKey === 'gym' ? 'kunjungan' : 'jam',
                'rating' => 4.8,
                'info' => array_slice($v->facilities ?? [], 0, 3),
                'image' => $imgPath,
                'alt' => $v->name,
            ];
        })->all();

        return view('pages.venues.index', [
            'sports' => $sports,
            'venues' => $venues,
            'cities' => config('sportspace.banyuwangi_districts', []),
        ]);
    }

    public function show(string $slug): View
    {
        $dbVenue = Venue::publiclyVisible()
            ->where('slug', $slug)
            ->with(['images', 'sportCategories', 'courts', 'gymPackages', 'operatingHours'])
            ->firstOrFail();

        $sample = require resource_path('data/sample.php');
        $primaryCat = $dbVenue->sportCategories->first();
        $sportKey = match ($primaryCat?->slug) {
            'basketball' => 'basket',
            default => $primaryCat?->slug ?? 'futsal',
        };

        $gallery = $dbVenue->images->map(fn ($img) => str_starts_with($img->path, 'images/') ? $img->path : 'storage/' . $img->path)->all();
        if (empty($gallery)) {
            $gallery = ['images/venues/futsal.jpg'];
        }

        $firstOpen = $dbVenue->operatingHours->firstWhere('is_closed', false);
        $hoursLabel = $firstOpen
            ? substr((string) $firstOpen->open_time, 0, 5) . ' - ' . substr((string) $firstOpen->close_time, 0, 5) . ' WIB'
            : '07.00 - 22.00 WIB';

        $venue = [
            'slug' => $dbVenue->slug,
            'name' => $dbVenue->name,
            'sport' => $sportKey,
            'sports' => $dbVenue->sportCategories->map(fn (SportCategory $c) => $c->slug === 'basketball' ? 'basket' : $c->slug)->all(),
            'city' => $dbVenue->district,
            'location' => 'Kecamatan ' . $dbVenue->district . ', Kabupaten Banyuwangi',
            'address' => $dbVenue->address,
            'price' => (float) $dbVenue->starting_price,
            'price_unit' => $sportKey === 'gym' ? 'kunjungan' : 'jam',
            'rating' => 4.8,
            'info' => array_slice($dbVenue->facilities ?? [], 0, 3),
            'facilities' => $dbVenue->facilities ?? [],
            'hours' => $hoursLabel,
            'image' => $gallery[0],
            'gallery' => $gallery,
            'alt' => $dbVenue->name,
            'description' => $dbVenue->description,
            'courts' => $dbVenue->courts->map(fn ($c) => [
                'name' => $c->name,
                'spec' => $c->surface_type . ($c->dimensions ? ' · ' . $c->dimensions : ''),
                'price' => (float) $c->hourly_price,
                'status' => $c->status === 'active' ? 'Tersedia' : ucfirst($c->status),
            ])->all(),
            'gym_packages' => $dbVenue->gymPackages->map(fn ($p) => [
                'name' => $p->name,
                'type' => match ($p->access_type) {
                    'daily_pass' => 'Akses Harian',
                    'session_pack' => 'Paket Sesi',
                    default => 'Membership',
                },
                'duration' => $p->duration_days . ' hari',
                'price' => (float) $p->price,
                'perks' => $p->perks ?? [],
            ])->all(),
        ];

        $relatedDb = Venue::publiclyVisible()
            ->where('id', '!=', $dbVenue->id)
            ->with(['images', 'sportCategories'])
            ->take(3)
            ->get();

        $related = $relatedDb->map(function (Venue $v) {
            $c = $v->sportCategories->first();
            $sk = $c?->slug === 'basketball' ? 'basket' : ($c?->slug ?? 'futsal');
            $img = $v->images->firstWhere('is_primary', true) ?? $v->images->first();
            return [
                'slug' => $v->slug,
                'name' => $v->name,
                'sport' => $sk,
                'city' => $v->district,
                'location' => 'Kecamatan ' . $v->district . ', Kabupaten Banyuwangi',
                'price' => (float) $v->starting_price,
                'price_unit' => $sk === 'gym' ? 'kunjungan' : 'jam',
                'rating' => 4.8,
                'info' => array_slice($v->facilities ?? [], 0, 3),
                'image' => $img ? (str_starts_with($img->path, 'images/') ? $img->path : 'storage/' . $img->path) : 'images/venues/futsal.jpg',
                'alt' => $v->name,
            ];
        })->all();

        $reviews = $sample['venueReviews'][$sportKey] ?? $sample['venueReviews']['futsal'];

        return view('pages.venues.show', [
            'venue' => $venue,
            'sports' => $sample['sports'],
            'related' => $related,
            'reviews' => $reviews,
        ]);
    }
}
