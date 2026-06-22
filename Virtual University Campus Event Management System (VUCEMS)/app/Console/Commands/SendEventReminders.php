<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Registration;
use App\Mail\EventReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendEventReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails to students for events scheduled tomorrow';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to send event reminders...');

        // Get tomorrow's date
        $tomorrow = Carbon::tomorrow()->format('Y-m-d');

        // Find all events scheduled for tomorrow
        $events = Event::with(['category', 'organizer'])
            ->where('date', $tomorrow)
            ->where('status', 'upcoming')
            ->get();

        if ($events->isEmpty()) {
            $this->info('No events scheduled for tomorrow. No reminders sent.');
            return Command::SUCCESS;
        }

        $this->info("Found {$events->count()} event(s) scheduled for tomorrow.");

        $totalRemindersSent = 0;

        foreach ($events as $event) {
            // Get all registered students for this event
            $registrations = Registration::with('user')
                ->where('event_id', $event->id)
                ->where('status', 'registered')
                ->get();

            if ($registrations->isEmpty()) {
                $this->line("No registrations found for event: {$event->title}");
                continue;
            }

            $this->info("Processing event: {$event->title} ({$registrations->count()} registrations)");

            foreach ($registrations as $registration) {
                $user = $registration->user;

                if (!$user || !$user->email) {
                    $this->warn("Skipping registration ID {$registration->id} - No valid user/email");
                    continue;
                }

                try {
                    // Send reminder email
                    Mail::to($user->email)->send(new EventReminderMail($event, $user));
                    
                    $totalRemindersSent++;
                    $this->line("  ✓ Reminder sent to: {$user->email}");
                } catch (\Exception $e) {
                    $this->error("  ✗ Failed to send to {$user->email}: {$e->getMessage()}");
                }
            }
        }

        $this->newLine();
        $this->info("Completed! Total reminders sent: {$totalRemindersSent}");

        return Command::SUCCESS;
    }
}
