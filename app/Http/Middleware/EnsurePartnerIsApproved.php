<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePartnerIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isPartner()) {
            abort(403, 'Akses khusus mitra venue.');
        }

        $profile = $user->partnerProfile;

        if (! $profile) {
            abort(403, 'Profil mitra belum tersedia.');
        }

        if ($profile->status !== 'approved') {
            $message = match ($profile->status) {
                'pending' => 'Pengajuan akun mitra Anda masih menunggu persetujuan Super Admin.',
                'rejected' => 'Pengajuan akun mitra Anda ditolak. Silakan periksa alasan penolakan dan ajukan ulang.',
                'suspended' => 'Akun mitra Anda sedang ditangguhkan oleh Super Admin.',
                default => 'Akun mitra belum disetujui.',
            };

            abort(403, $message);
        }

        return $next($request);
    }
}
