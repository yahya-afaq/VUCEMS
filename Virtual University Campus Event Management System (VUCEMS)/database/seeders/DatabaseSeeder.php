<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run seeders in correct order (respecting foreign key constraints)
        $this->call([
            // First: Admin user
            AdminSeeder::class,
            
            // Second: Categories (no dependencies)
            CategorySeeder::class,
            
            // Third: Organizers (needed for events)
            OrganizerSeeder::class,
            
            // Fourth: Students
            StudentSeeder::class,
            
            // Fifth: Events (depends on categories and organizers)
            EventSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('=== Database Seeding Complete ===');
        $this->command->info('');
        $this->command->info('Users Created:');
        $this->command->info('  Admin: admin@vucems.com / admin123');
        $this->command->info('  Organizers: aisha.rahman@vucems.com, imran.ahmed@vucems.com');
        $this->command->info('  Students: ahmed.khan@vucems.com, sara.ali@vucems.com, hassan@vucems.com, fatima@vucems.com, usman@vucems.com');
        $this->command->info('  Default password for organizers/students: password');
        $this->command->info('');
        $this->command->info('Categories: 6 (Webinar, Workshop, Seminar, Sports, Cultural, Academic)');
        $this->command->info('Events: 10 (varied statuses: upcoming, ongoing, completed, cancelled)');
    }
}
