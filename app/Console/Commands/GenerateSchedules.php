<?php

namespace App\Console\Commands;

use App\Services\ScheduleService;
use Illuminate\Console\Command;

class GenerateSchedules extends Command
{
    protected $signature = 'schedule:generate {weeks=4}';
    protected $description = 'Generate jadwal piket untuk beberapa minggu ke depan';

    public function handle(ScheduleService $scheduleService): int
    {
        $weeks = (int) $this->argument('weeks');
        
        $this->info("Generating schedules for next {$weeks} weeks...");
        
        $scheduleService->generateFutureSchedules($weeks);
        
        $this->info("Schedules generated successfully!");
        
        return Command::SUCCESS;
    }
}
