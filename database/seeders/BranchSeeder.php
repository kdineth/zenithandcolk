<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('branches')->insert([
            [
                'name' => 'Zenith & Co - Kandy',
                'city' => 'Kandy',
                'address' => 'Kotugodella St, Kandy',
                'phone' => '+94 81 234 5678',
                'image_url' => 'http://127.0.0.1:8000/branches/kandy.jpg',
                'lat' => 7.2905725,
                'lng' => 80.6337262,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Zenith & Co - Colombo',
                'city' => 'Colombo',
                'address' => 'Galle Rd, Colombo 03',
                'phone' => '+94 11 212 3456',
                'image_url' => 'http://127.0.0.1:8000/branches/colombo.jpg',
                'lat' => 6.9270786,
                'lng' => 79.8612430,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Zenith & Co - Matara',
                'city' => 'Matara',
                'address' => 'Anagarika Dharmapala Mw, Matara',
                'phone' => '+94 41 234 5678',
                'image_url' => 'http://127.0.0.1:8000/branches/matara.jpg',
                'lat' => 5.9549200,
                'lng' => 80.5549550,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
