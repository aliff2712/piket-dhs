<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            ['name' => 'Ruang Tamu', 'description' => 'Bersihkan ruang tamu, rapikan kursi dan meja', 'order' => 1],
            ['name' => 'Dapur', 'description' => 'Cuci piring, bersihkan kompor dan meja dapur', 'order' => 2],
            ['name' => 'Kamar Mandi', 'description' => 'Bersihkan toilet, wastafel, dan lantai', 'order' => 3],
            ['name' => 'Halaman', 'description' => 'Sapu halaman dan buang sampah', 'order' => 4],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
