<?php

namespace App\Livewire;

use App\Models\Schedule;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public $currentWeekStart;
    public $weekSchedules = [];
    public $mySchedule;
    
    public function mount()
    {
        $this->currentWeekStart = Carbon::now()->startOfWeek()->format('Y-m-d');
        $this->loadSchedules();
    }
    
    public function loadSchedules()
    {
        $scheduleService = app(ScheduleService::class);
        $weekStart = Carbon::parse($this->currentWeekStart);
        
        // Generate jadwal jika belum ada
        $scheduleService->generateWeekSchedule($weekStart);
        
        // Load semua jadwal minggu ini
        $this->weekSchedules = $scheduleService->getWeekSchedule($weekStart);
        
        // Load jadwal user yang login
        $this->mySchedule = $scheduleService->getUserWeekSchedule(
            auth()->id(),
            $weekStart
        );
    }
    
    public function previousWeek()
    {
        $this->currentWeekStart = Carbon::parse($this->currentWeekStart)
            ->subWeek()
            ->startOfWeek()
            ->format('Y-m-d');
        $this->loadSchedules();
    }
    
    public function nextWeek()
    {
        $this->currentWeekStart = Carbon::parse($this->currentWeekStart)
            ->addWeek()
            ->startOfWeek()
            ->format('Y-m-d');
        $this->loadSchedules();
    }
    
    public function currentWeek()
    {
        $this->currentWeekStart = Carbon::now()->startOfWeek()->format('Y-m-d');
        $this->loadSchedules();
    }
    
    public function toggleComplete()
    {
        if ($this->mySchedule) {
            $schedule = Schedule::find($this->mySchedule->id);
            
            if ($schedule) {
                $schedule->is_completed = !$schedule->is_completed;
                $schedule->completed_at = $schedule->is_completed ? now() : null;
                $schedule->save();
                
                $this->loadSchedules();
                
                $message = $schedule->is_completed ? 
                    'Piket berhasil diselesaikan! ✅' : 
                    'Piket dibatalkan.';
                    
                $this->dispatch('schedule-updated', message: $message);
                session()->flash('message', $message);
            }
        }
    }
    
    public function render()
    {
        return view('livewire.dashboard')->layout('layouts.app');
    }
}