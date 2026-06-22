<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Send event reminders daily at 8:00 AM
        $schedule->command('events:send-reminders')
            ->dailyAt('08:00')
            ->appendOutputTo(storage_path('logs/event-reminders.log'));

        // Update event statuses every hour
        $schedule->command('events:update-status')
            ->hourly()
            ->appendOutputTo(storage_path('logs/event-status.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
