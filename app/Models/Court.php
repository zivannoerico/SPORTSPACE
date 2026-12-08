<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Court extends Model
{
    protected $fillable = [
        'venue_id',
        'sport_category_id',
        'name',
        'surface_type',
        'dimensions',
        'hourly_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'hourly_price' => 'decimal:2',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function sportCategory(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class, 'sport_category_id');
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(CourtBlock::class, 'court_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'court_id');
    }
}
