<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'booking_model',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function venues(): BelongsToMany
    {
        return $this->belongsToMany(Venue::class, 'venue_sport_category', 'sport_category_id', 'venue_id')
            ->using(VenueSportCategory::class);
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class, 'sport_category_id');
    }
}
