<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use App\Models\Venue;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function __construct(private readonly AvailabilityService $availabilityService)
    {
    }

    public function home(): View
    {
        $sample = require resource_path('data/sample.php');
        $dbVenues = Schema::hasTable('venues')
            ? Venue::publiclyVisible()
                ->with(['images', 'sportCategories'])
                ->latest()
                ->take(9)
                ->get()
            : collect();

        $venues = $dbVenues->isNotEmpty()
            ? $dbVenues->map(fn (Venue $v): array => $this->mapVenueCard($v))->all()
            : $sample['venues'];

        return view('pages.home', [
            'sports' => $sample['sports'],
            'venues' => $venues,
            'cities' => config('sportspace.banyuwangi_districts', $sample['cities']),
            'areaCoords' => $sample['areaCoords'],
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $sport = (string) $request->query('sport', 'semua');
        $city = (string) $request->query('city', 'semua');
        $price = (string) $request->query('price', 'semua');
        $sort = (string) $request->query('sort', 'rekomendasi');

        $query = Venue::publiclyVisible()
            ->with(['images', 'sportCategories']);

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $like = '%' . $search . '%';
                $builder->where('name', 'like', $like)
                    ->orWhere('district', 'like', $like)
                    ->orWhere('address', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        if ($sport !== '' && $sport !== 'semua') {
            $sportSlug = $sport === 'basket' ? 'basketball' : $sport;
            $query->whereHas('sportCategories', function (Builder $builder) use ($sportSlug): void {
                $builder->where('slug', $sportSlug);
            });
        }

        if ($city !== '' && $city !== 'semua') {
            $query->where('district', $city);
        }

        if ($price === 'under100') {
            $query->where('starting_price', '<', 100000);
        } elseif ($price === '100to200') {
            $query->whereBetween('starting_price', [100000, 200000]);
        } elseif ($price === 'over200') {
            $query->where('starting_price', '>', 200000);
        }

        if ($sort === 'termurah') {
            $query->orderBy('starting_price');
        } elseif ($sort === 'termahal') {
            $query->orderByDesc('starting_price');
        } else {
            $query->latest();
        }

        $paginator = $query->paginate(9)->withQueryString();

        $sample = require resource_path('data/sample.php');
        $sports = $sample['sports'];

        $venues = $paginator->getCollection()
            ->map(fn (Venue $v): array => $this->mapVenueCard($v))
            ->all();

        return view('pages.venues.index', [
            'sports' => $sports,
            'venues' => $venues,
            'paginator' => $paginator,
            'filters' => [
                'q' => $search,
                'sport' => $sport,
                'city' => $city,
                'price' => $price,
                'sort' => $sort,
            ],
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
            'id' => $dbVenue->id,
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
                'id' => $c->id,
                'name' => $c->name,
                'spec' => $c->surface_type . ($c->dimensions ? ' · ' . $c->dimensions : ''),
                'price' => (float) $c->hourly_price,
                'status' => $c->status === 'active' ? 'Tersedia' : ucfirst($c->status),
            ])->all(),
            'gym_packages' => $dbVenue->gymPackages->map(fn ($p) => [
                'id' => $p->id,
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

        $today = CarbonImmutable::now(config('app.timezone', 'Asia/Jakarta'));
        $firstCourt = $dbVenue->courts->firstWhere('status', 'active') ?? $dbVenue->courts->first();
        $initialAvailability = $firstCourt
            ? $this->availabilityService->getCourtSlotsForDate($dbVenue, $firstCourt, $today)
            : ['is_closed' => true, 'slots' => []];

        return view('pages.venues.show', [
            'venue' => $venue,
            'sports' => $sample['sports'],
            'related' => $related,
            'reviews' => $reviews,
            'defaultDate' => $today->toDateString(),
            'initialAvailability' => $initialAvailability,
        ]);
    }

    public function availability(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'court_id' => ['required', 'integer'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $venue = Venue::publiclyVisible()
            ->where('slug', $slug)
            ->firstOrFail();

        $court = $venue->courts()
            ->whereKey((int) $validated['court_id'])
            ->firstOrFail();

        $date = CarbonImmutable::parse($validated['date'], config('app.timezone', 'Asia/Jakarta'));
        $availability = $this->availabilityService->getCourtSlotsForDate($venue, $court, $date);

        return response()->json($availability);
    }

    /**
     * @return array<string, mixed>
     */
    private function mapVenueCard(Venue $v): array
    {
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
    }
}
