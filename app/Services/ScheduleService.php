<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;

class ScheduleService
{
    /**
     * Generate jadwal untuk minggu tertentu
     */
    public function generateWeekSchedule(Carbon $weekStart): void
    {
        $weekEnd = $weekStart->copy()->endOfWeek();
        
        // Cek apakah jadwal minggu ini sudah ada
        $existingSchedules = Schedule::where('week_start', $weekStart->toDateString())->count();
        
        if ($existingSchedules > 0) {
            return; // Jadwal sudah ada
        }
        
        $users = User::orderBy('id')->get();
        $locations = Location::orderBy('order')->get();
        
        // Hitung minggu ke berapa sejak awal tahun untuk rotasi
        $weekNumber = $weekStart->weekOfYear;
        
        foreach ($users as $index => $user) {
            // Rumus rolling berdasarkan minggu
            $locationIndex = ($index + $weekNumber) % $locations->count();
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
    
    /**
     * Generate jadwal untuk beberapa minggu ke depan
     */
    public function generateFutureSchedules(int $weeks = 4): void
    {
        $currentWeekStart = Carbon::now()->startOfWeek();
        
        for ($i = 0; $i < $weeks; $i++) {
            $weekStart = $currentWeekStart->copy()->addWeeks($i);
            $this->generateWeekSchedule($weekStart);
        }
    }
    
    /**
     * Get jadwal untuk minggu tertentu
     */
    public function getWeekSchedule(Carbon $weekStart)
    {
        return Schedule::with(['user', 'location'])
            ->where('week_start', $weekStart->toDateString())
            ->orderBy('location_id')
            ->get();
    }
    
    /**
     * Get jadwal user untuk minggu tertentu
     */
    public function getUserWeekSchedule(int $userId, Carbon $weekStart)
    {
        return Schedule::with('location')
            ->where('user_id', $userId)
            ->where('week_start', $weekStart->toDateString())
            ->first();
    }
}
