<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BanyuwangiSampleVenueSeeder extends Seeder
{
    public function run(): void
    {
        $demoPassword = config('sportspace.demo_password');
        if (empty($demoPassword)) {
            $demoPassword = Str::random(24);
        }

        $now = now();
        $adminId = DB::table('users')->where('role', 'super_admin')->value('id');
        $categoryIds = DB::table('sport_categories')->pluck('id', 'slug');

        // 1. Sample Partner Account (Kabupaten Banyuwangi)
        DB::table('users')->updateOrInsert(
            ['email' => 'mitra.banyuwangi@sportspace.local'],
            [
                'name' => 'Hendra Wijaya',
                'whatsapp_number' => '081234567890',
                'role' => 'partner',
                'status' => 'active',
                'email_verified_at' => $now,
                'password' => Hash::make($demoPassword),
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $partnerUserId = DB::table('users')->where('email', 'mitra.banyuwangi@sportspace.local')->value('id');

        DB::table('partner_profiles')->updateOrInsert(
            ['user_id' => $partnerUserId],
            [
                'business_name' => 'Blambangan Sport Group',
                'whatsapp_number' => '081234567890',
                'district' => 'Banyuwangi Kota',
                'status' => 'approved',
                'rejection_reason' => null,
                'reviewed_by' => $adminId,
                'reviewed_at' => $now,
                'submitted_at' => $now,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $partnerProfileId = DB::table('partner_profiles')->where('user_id', $partnerUserId)->value('id');

        // 2. Sample Banyuwangi Venues (5 Sport Categories)
        $venues = [
            [
                'slug' => 'arena-garuda-futsal',
                'name' => 'Arena Garuda Futsal',
                'district' => 'Banyuwangi Kota',
                'address' => 'Jl. Ahmad Yani No. 48, Tukangkayu, Kecamatan Banyuwangi, Kabupaten Banyuwangi',
                'description' => 'Lapangan futsal indoor berlantai vinyl standar di pusat Banyuwangi Kota dengan pencahayaan LED merata.',
                'facilities' => ['Parkir luas', 'Ruang ganti & shower', 'Musala', 'Kantin', 'Wi-Fi'],
                'starting_price' => 120000.00,
                'latitude' => -8.2135000,
                'longitude' => 114.3672000,
                'categories' => ['futsal'],
                'image' => ['path' => 'images/venues/venue-a.jpg', 'name' => 'venue-a.jpg', 'size' => 985000],
                'bank' => ['bank_name' => 'BCA', 'account_number' => '5210884190', 'account_holder' => 'Arena Garuda Banyuwangi'],
                'courts' => [
                    ['category' => 'futsal', 'name' => 'Lapangan A (Vinyl Pro)', 'surface' => 'Lantai Vinyl', 'dimensions' => '25m x 15m', 'price' => 120000.00],
                    ['category' => 'futsal', 'name' => 'Lapangan B (Vinyl Standard)', 'surface' => 'Lantai Vinyl', 'dimensions' => '25m x 15m', 'price' => 135000.00],
                ],
                'gym_packages' => [],
            ],
            [
                'slug' => 'blambangan-mini-soccer-park',
                'name' => 'Blambangan Mini Soccer Park',
                'district' => 'Rogojampi',
                'address' => 'Jl. Raya Rogojampi No. 112, Kecamatan Rogojampi, Kabupaten Banyuwangi',
                'description' => 'Lapangan mini soccer rumput sintetis 7v7 di Rogojampi lengkap dengan lampu sorot malam dan tribun tunggu.',
                'facilities' => ['Parkir luas', 'Tribun penonton', 'Ruang ganti tim', 'Shower air hangat', 'Kafe'],
                'starting_price' => 350000.00,
                'latitude' => -8.3052000,
                'longitude' => 114.2960000,
                'categories' => ['mini-soccer'],
                'image' => ['path' => 'images/venues/mini-soccer.jpg', 'name' => 'mini-soccer.jpg', 'size' => 921000],
                'bank' => ['bank_name' => 'Mandiri', 'account_number' => '122000914412', 'account_holder' => 'Blambangan Sport Park'],
                'courts' => [
                    ['category' => 'mini-soccer', 'name' => 'Pitch 1 — Utama (7v7)', 'surface' => 'Rumput Sintetis', 'dimensions' => '50m x 30m', 'price' => 350000.00],
                ],
                'gym_packages' => [],
            ],
            [
                'slug' => 'smash-point-badminton-hall',
                'name' => 'Smash Point Badminton Hall',
                'district' => 'Genteng',
                'address' => 'Jl. Gajah Mada No. 21, Genteng Kulon, Kecamatan Genteng, Kabupaten Banyuwangi',
                'description' => 'Hall badminton indoor di Kecamatan Genteng dengan lantai karpet standar dan pencahayaan samping bebas silau.',
                'facilities' => ['Parkir gratis', 'Kantin', 'Musala', 'Sewa raket & shuttlecock', 'Ruang bilas'],
                'starting_price' => 50000.00,
                'latitude' => -8.3642000,
                'longitude' => 114.1535000,
                'categories' => ['badminton'],
                'image' => ['path' => 'images/venues/venue-b.jpg', 'name' => 'venue-b.jpg', 'size' => 738000],
                'bank' => ['bank_name' => 'BNI', 'account_number' => '0455981201', 'account_holder' => 'Smash Point Genteng'],
                'courts' => [
                    ['category' => 'badminton', 'name' => 'Court 1 (Karpet Standar)', 'surface' => 'Karpet Hijau', 'dimensions' => '13.4m x 6.1m', 'price' => 50000.00],
                    ['category' => 'badminton', 'name' => 'Court 2 (Karpet Premium)', 'surface' => 'Karpet Hijau', 'dimensions' => '13.4m x 6.1m', 'price' => 65000.00],
                ],
                'gym_packages' => [],
            ],
            [
                'slug' => 'hoops-central-court',
                'name' => 'Hoops Central Court',
                'district' => 'Banyuwangi Kota',
                'address' => 'Jl. Adi Sucipto No. 88, Sobo, Kecamatan Banyuwangi, Kabupaten Banyuwangi',
                'description' => 'Lapangan basket indoor berlantai kayu maple di Sobo, Banyuwangi Kota dengan shot clock dan tribun penonton.',
                'facilities' => ['Full court kayu maple', 'Shot clock & scoreboard', 'Tribun penonton', 'Ruang ganti AC', 'Parkir luas'],
                'starting_price' => 160000.00,
                'latitude' => -8.2304000,
                'longitude' => 114.3640000,
                'categories' => ['basketball'],
                'image' => ['path' => 'images/venues/basketball.jpg', 'name' => 'basketball.jpg', 'size' => 923000],
                'bank' => ['bank_name' => 'BCA', 'account_number' => '5210884191', 'account_holder' => 'Hoops Central Banyuwangi'],
                'courts' => [
                    ['category' => 'basketball', 'name' => 'Main Full Court', 'surface' => 'Kayu Maple', 'dimensions' => '28m x 15m', 'price' => 160000.00],
                ],
                'gym_packages' => [],
            ],
            [
                'slug' => 'verve-performance-gym',
                'name' => 'Verve Performance Gym',
                'district' => 'Kalipuro',
                'address' => 'Jl. Basuki Rahmat No. 15, Bulusan, Kecamatan Kalipuro, Kabupaten Banyuwangi',
                'description' => 'Pusat kebugaran modern di Kecamatan Kalipuro dengan pilihan akses harian, paket sesi, dan membership bulanan.',
                'facilities' => ['Free weights & squat rack', 'Cardio zone', 'Functional turf', 'Loker & shower', 'Sauna kering'],
                'starting_price' => 60000.00,
                'latitude' => -8.1720000,
                'longitude' => 114.3812000,
                'categories' => ['gym'],
                'image' => ['path' => 'images/venues/gym.jpg', 'name' => 'gym.jpg', 'size' => 827000],
                'bank' => ['bank_name' => 'BCA', 'account_number' => '7011229014', 'account_holder' => 'Verve Wellness Banyuwangi'],
                'courts' => [],
                'gym_packages' => [
                    ['name' => 'Daily Pass (Akses Harian)', 'type' => 'daily_pass', 'days' => 1, 'quota' => null, 'price' => 60000.00, 'perks' => ['Semua area beban & kardio', 'Loker & shower', 'Handuk latihan']],
                    ['name' => 'Monthly All-Access', 'type' => 'membership', 'days' => 30, 'quota' => null, 'price' => 350000.00, 'perks' => ['Akses tanpa batas setiap hari', '1x body composition check', 'Akses sauna & loker']],
                    ['name' => 'Personal Training (4 Sesi)', 'type' => 'session_pack', 'days' => 30, 'quota' => 4, 'price' => 750000.00, 'perks' => ['Program latihan personal', 'Pendampingan coach bersertifikat']],
                ],
            ],
        ];

        foreach ($venues as $v) {
            DB::table('venues')->updateOrInsert(
                ['slug' => $v['slug']],
                [
                    'partner_id' => $partnerProfileId,
                    'name' => $v['name'],
                    'district' => $v['district'],
                    'address' => $v['address'],
                    'description' => $v['description'],
                    'facilities' => json_encode($v['facilities']),
                    'starting_price' => $v['starting_price'],
                    'latitude' => $v['latitude'],
                    'longitude' => $v['longitude'],
                    'status' => 'approved',
                    'rejection_reason' => null,
                    'reviewed_by' => $adminId,
                    'reviewed_at' => $now,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $venueId = DB::table('venues')->where('slug', $v['slug'])->value('id');

            // Categories pivot
            foreach ($v['categories'] as $catSlug) {
                if (isset($categoryIds[$catSlug])) {
                    DB::table('venue_sport_category')->updateOrInsert(
                        ['venue_id' => $venueId, 'sport_category_id' => $categoryIds[$catSlug]],
                        []
                    );
                }
            }

            // Primary image
            DB::table('venue_images')->updateOrInsert(
                ['venue_id' => $venueId, 'path' => $v['image']['path']],
                [
                    'disk' => 'public',
                    'original_name' => $v['image']['name'],
                    'mime_type' => 'image/jpeg',
                    'size_bytes' => $v['image']['size'],
                    'is_primary' => true,
                    'sort_order' => 1,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            // Payment account
            DB::table('venue_payment_accounts')->updateOrInsert(
                ['venue_id' => $venueId, 'account_number' => $v['bank']['account_number']],
                [
                    'bank_name' => $v['bank']['bank_name'],
                    'account_holder' => $v['bank']['account_holder'],
                    'status' => 'active',
                    'is_primary' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            // 7-day operating hours (07:00 - 22:00)
            for ($day = 0; $day <= 6; $day++) {
                DB::table('operating_hours')->updateOrInsert(
                    ['venue_id' => $venueId, 'day_of_week' => $day],
                    [
                        'open_time' => '07:00:00',
                        'close_time' => '22:00:00',
                        'is_closed' => false,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            // Courts
            foreach ($v['courts'] as $court) {
                DB::table('courts')->updateOrInsert(
                    ['venue_id' => $venueId, 'name' => $court['name']],
                    [
                        'sport_category_id' => $categoryIds[$court['category']],
                        'surface_type' => $court['surface'],
                        'dimensions' => $court['dimensions'],
                        'hourly_price' => $court['price'],
                        'status' => 'active',
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            // Gym packages
            foreach ($v['gym_packages'] as $pkg) {
                DB::table('gym_packages')->updateOrInsert(
                    ['venue_id' => $venueId, 'name' => $pkg['name']],
                    [
                        'access_type' => $pkg['type'],
                        'duration_days' => $pkg['days'],
                        'session_quota' => $pkg['quota'],
                        'price' => $pkg['price'],
                        'perks' => json_encode($pkg['perks']),
                        'status' => 'active',
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        }
    }
}
