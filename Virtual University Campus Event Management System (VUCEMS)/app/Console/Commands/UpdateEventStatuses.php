<?php

namespace App\Console\Commands;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateEventStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically update event statuses based on date and time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting event status update...');
        
        $now = Carbon::now();
        $today = $now->format('Y-m-d');
        $currentTime = $now->format('H:i:s');
        
        $updatedOngoing = 0;
        $updatedCompleted = 0;
        $skippedCancelled = 0;
        
        // Get all events that are not cancelled
        $events = Event::where('status', '!=', 'cancelled')->get();
        
        foreach ($events as $event) {
            $eventDate = $event->date->format('Y-m-d');
            $eventTime = Carbon::parse($event->time)->format('H:i:s');
            
            // Skip cancelled events (shouldn't happen due to query, but just in case)
            if ($event->status === 'cancelled') {
                $skippedCancelled++;
                continue;
            }
            
            // Check if event should be marked as completed
            // Event date is before today
            if ($eventDate < $today) {
                if ($event->status !== 'completed') {
                    $event->status = 'completed';
                    $event->save();
                    $updatedCompleted++;
                    $this->line("Event ID {$event->id} ({$event->title}) marked as COMPLETED");
                }
                continue;
            }
            
            // Check if event should be marked as ongoing
            // Event date is today AND current time >= event time
            if ($eventDate === $today && $currentTime >= $eventTime) {
                if ($event->status === 'upcoming') {
                    $event->status = 'ongoing';
                    $event->save();
                    $updatedOngoing++;
                    $this->line("Event ID {$event->id} ({$event->title}) marked as ONGOING");
                }
                continue;
            }
        }
        
        // Summary output
        $this->newLine();
        $this->info("Event status update completed!");
        $this->info("=====================================");
        $this->info("Events marked as ONGOING: {$updatedOngoing}");
        $this->info("Events marked as COMPLETED: {$updatedCompleted}");
        $this->info("Cancelled events skipped: {$skippedCancelled}");
        
        // Log the update
        Log::info('Event status update completed', [
            'ongoing' => $updatedOngoing,
            'completed' => $updatedCompleted,
            'skipped' => $skippedCancelled,
            'timestamp' => $now->toDateTimeString(),
        ]);
        
        return Command::SUCCESS;
    }
}
