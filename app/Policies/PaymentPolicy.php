<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewProof(User $user, Payment $payment): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isCustomer()) {
            return $payment->booking?->customer_id === $user->id;
        }

        if ($user->isPartner()) {
            return $payment->booking?->venue?->partner?->user_id === $user->id;
        }

        return false;
    }

    public function verify(User $user, Payment $payment): bool
    {
        return $user->isSuperAdmin() && $payment->status === 'pending_verification';
    }
}
