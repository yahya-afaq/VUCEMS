<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class OrganizerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizers = [
            ['name' => 'Dr. Aisha Rahman', 'email' => 'aisha.rahman@vucems.com', 'password' => bcrypt('password'), 'role' => 'organizer', 'is_active' => true],
            ['name' => 'Prof. Imran Ahmed', 'email' => 'imran.ahmed@vucems.com', 'password' => bcrypt('password'), 'role' => 'organizer', 'is_active' => true],
        ];

        foreach ($organizers as $organizer) {
            User::create($organizer);
        }

        $this->command->info('2 organizer users created');
    }
}
