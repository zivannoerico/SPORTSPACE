<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Partner\Concerns\ResolvesPartnerVenue;
use App\Http\Requests\Partner\UpdateOperatingHoursRequest;
use App\Models\Venue;
use App\Services\VenueOperationsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperatingHourController extends Controller
{
    use ResolvesPartnerVenue;

    public const DAY_LABELS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        0 => 'Minggu',
    ];

    public function index(Request $request): View
    {
        ['venues' => $venues, 'activeVenue' => $activeVenue] = $this->resolvePartnerVenues($request, [
            'operatingHours',
            'courts',
            'courtBlocks.court',
        ]);

        $hoursByDay = $activeVenue
            ? $activeVenue->operatingHours->keyBy('day_of_week')
            : collect();

        $blocks = $activeVenue
            ? $activeVenue->courtBlocks()->with('court')->orderBy('block_date')->orderBy('start_time')->get()
            : collect();

        return view('pages.partner.schedules', [
            'venues' => $venues,
            'activeVenue' => $activeVenue,
            'dayLabels' => self::DAY_LABELS,
            'hoursByDay' => $hoursByDay,
            'courts' => $activeVenue ? $activeVenue->courts : collect(),
            'blocks' => $blocks,
        ]);
    }

    public function update(UpdateOperatingHoursRequest $request, Venue $venue, VenueOperationsService $service): RedirectResponse
    {
        $this->authorize('update', $venue);

        $service->syncOperatingHours($venue, $request->validated('hours'));

        return redirect()
            ->route('partner.schedules', ['venue_id' => $venue->id])
            ->with('status', 'Jam operasional venue berhasil diperbarui.');
    }
}
