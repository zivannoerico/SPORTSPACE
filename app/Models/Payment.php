<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'payment_account_id',
        'bank_name_snapshot',
        'account_number_snapshot',
        'account_holder_snapshot',
        'amount',
        'proof_disk',
        'proof_path',
        'status',
        'rejection_reason',
        'verified_by',
        'verified_at',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
            'uploaded_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(VenuePaymentAccount::class, 'payment_account_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
