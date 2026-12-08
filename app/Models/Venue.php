<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Venue extends Model
{
    protected $fillable = [
        'partner_id',
        'name',
        'slug',
        'district',
        'address',
        'description',
        'facilities',
        'starting_price',
        'latitude',
        'longitude',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'starting_price' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'reviewed_at' => 'datetime',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(PartnerProfile::class, 'partner_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(VenueImage::class, 'venue_id')->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(VenueImage::class, 'venue_id')->where('is_primary', true);
    }

    public function sportCategories(): BelongsToMany
    {
        return $this->belongsToMany(SportCategory::class, 'venue_sport_category', 'venue_id', 'sport_category_id')
            ->using(VenueSportCategory::class);
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class, 'venue_id');
    }

    public function gymPackages(): HasMany
    {
        return $this->hasMany(GymPackage::class, 'venue_id');
    }

    public function operatingHours(): HasMany
    {
        return $this->hasMany(OperatingHour::class, 'venue_id')->orderBy('day_of_week');
    }

    public function courtBlocks(): HasMany
    {
        return $this->hasMany(CourtBlock::class, 'venue_id');
    }

    public function paymentAccounts(): HasMany
    {
        return $this->hasMany(VenuePaymentAccount::class, 'venue_id');
    }

    public function primaryPaymentAccount(): HasOne
    {
        return $this->hasOne(VenuePaymentAccount::class, 'venue_id')
            ->where('status', 'active')
            ->where('is_primary', true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'venue_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'venue_id');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('status', 'approved')
            ->whereHas('partner', fn (Builder $q) => $q->where('status', 'approved'));
    }
}
