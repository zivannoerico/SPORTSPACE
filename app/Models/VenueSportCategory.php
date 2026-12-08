<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class VenueSportCategory extends Pivot
{
    protected $table = 'venue_sport_category';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'venue_id',
        'sport_category_id',
    ];

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function sportCategory(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class, 'sport_category_id');
    }
}
