<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GymPackage extends Model
{
    protected $fillable = [
        'venue_id',
        'name',
        'access_type',
        'duration_days',
        'session_quota',
        'price',
        'perks',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'session_quota' => 'integer',
            'price' => 'decimal:2',
            'perks' => 'array',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'gym_package_id');
    }
}
