<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Location;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $users = User::orderBy('id')->get();
        $locations = Location::orderBy('order')->get();
        
        // Generate jadwal untuk 8 minggu ke depan
        $currentWeekStart = Carbon::now()->startOfWeek();
        
        for ($week = 0; $week < 8; $week++) {
            $weekStart = $currentWeekStart->copy()->addWeeks($week);
            $weekEnd = $weekStart->copy()->endOfWeek();
            
            foreach ($users as $index => $user) {
                // Rumus rolling: (index + week) % jumlah_lokasi
                $locationIndex = ($index + $week) % $locations->count();
                $location = $locations[$locationIndex];
                
                Schedule::create([
                    'user_id' => $user->id,
                    'location_id' => $location->id,
                    'week_start' => $weekStart,
                    'week_end' => $weekEnd,
                    'is_completed' => false,
                ]);
            }
        }
    }
}
