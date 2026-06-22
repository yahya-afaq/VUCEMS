<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            ['name' => 'Ahmed Khan', 'email' => 'ahmed.khan@vucems.com', 'password' => bcrypt('password'), 'role' => 'student', 'is_active' => true],
            ['name' => 'Sara Ali', 'email' => 'sara.ali@vucems.com', 'password' => bcrypt('password'), 'role' => 'student', 'is_active' => true],
            ['name' => 'Muhammad Hassan', 'email' => 'hassan@vucems.com', 'password' => bcrypt('password'), 'role' => 'student', 'is_active' => true],
            ['name' => 'Fatima Zahra', 'email' => 'fatima@vucems.com', 'password' => bcrypt('password'), 'role' => 'student', 'is_active' => true],
            ['name' => 'Usman Malik', 'email' => 'usman@vucems.com', 'password' => bcrypt('password'), 'role' => 'student', 'is_active' => true],
        ];

        foreach ($students as $student) {
            User::create($student);
        }

        $this->command->info('5 student users created');
    }
}
