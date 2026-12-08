<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SportCategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            ['name' => 'Futsal', 'slug' => 'futsal', 'booking_model' => 'hourly_court'],
            ['name' => 'Mini Soccer', 'slug' => 'mini-soccer', 'booking_model' => 'hourly_court'],
            ['name' => 'Badminton', 'slug' => 'badminton', 'booking_model' => 'hourly_court'],
            ['name' => 'Basketball', 'slug' => 'basketball', 'booking_model' => 'hourly_court'],
            ['name' => 'Gym', 'slug' => 'gym', 'booking_model' => 'gym_access'],
        ];

        foreach ($categories as $category) {
            DB::table('sport_categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'booking_model' => $category['booking_model'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
