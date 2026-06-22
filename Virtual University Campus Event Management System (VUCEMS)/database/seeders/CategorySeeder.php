<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Webinar', 'description' => 'Online seminars and virtual presentations', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Workshop', 'description' => 'Hands-on training and practical sessions', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Seminar', 'description' => 'Academic seminars and expert talks', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sports', 'description' => 'Sports events and athletic competitions', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cultural', 'description' => 'Cultural festivals and artistic performances', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Academic', 'description' => 'Academic conferences and educational events', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categories')->insert($categories);

        $this->command->info('6 categories created: Webinar, Workshop, Seminar, Sports, Cultural, Academic');
    }
}
