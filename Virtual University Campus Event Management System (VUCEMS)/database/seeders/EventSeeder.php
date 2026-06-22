<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use App\Models\Category;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get organizer IDs (role = 'organizer')
        $organizers = User::where('role', 'organizer')->pluck('id');
        $categories = Category::pluck('id');

        $events = [
            // Upcoming events
            [
                'title' => 'Introduction to Machine Learning',
                'description' => 'A comprehensive webinar covering the basics of machine learning and its applications in real-world scenarios.',
                'date' => now()->addDays(7)->format('Y-m-d'),
                'time' => '10:00:00',
                'location' => 'Online via Zoom',
                'online_link' => 'https://zoom.us/meeting/example1',
                'capacity' => 100,
                'status' => 'upcoming',
                'category_id' => $categories[0], // Webinar
                'organizer_id' => $organizers->first(),
            ],
            [
                'title' => 'Web Development Workshop',
                'description' => 'Hands-on workshop on modern web development using Laravel and Vue.js.',
                'date' => now()->addDays(14)->format('Y-m-d'),
                'time' => '09:00:00',
                'location' => 'Computer Lab 1, IT Building',
                'online_link' => null,
                'capacity' => 30,
                'status' => 'upcoming',
                'category_id' => $categories[1], // Workshop
                'organizer_id' => $organizers->last(),
            ],
            [
                'title' => 'Research Methodology Seminar',
                'description' => 'Seminar on advanced research methodologies for graduate students.',
                'date' => now()->addDays(21)->format('Y-m-d'),
                'time' => '14:00:00',
                'location' => 'Seminar Hall, Library Building',
                'online_link' => null,
                'capacity' => 50,
                'status' => 'upcoming',
                'category_id' => $categories[2], // Seminar
                'organizer_id' => $organizers->first(),
            ],
            [
                'title' => 'Annual Sports Gala',
                'description' => 'Annual sports competition featuring cricket, football, and athletics.',
                'date' => now()->addDays(30)->format('Y-m-d'),
                'time' => '08:00:00',
                'location' => 'University Sports Complex',
                'online_link' => null,
                'capacity' => 200,
                'status' => 'upcoming',
                'category_id' => $categories[3], // Sports
                'organizer_id' => $organizers->last(),
            ],
            // Ongoing events
            [
                'title' => 'Cultural Festival 2024',
                'description' => 'Week-long cultural festival celebrating diversity with music, dance, and food.',
                'date' => now()->format('Y-m-d'),
                'time' => '18:00:00',
                'location' => 'Main Auditorium',
                'online_link' => null,
                'capacity' => 300,
                'status' => 'ongoing',
                'category_id' => $categories[4], // Cultural
                'organizer_id' => $organizers->first(),
            ],
            [
                'title' => 'Academic Conference on AI',
                'description' => 'International conference on artificial intelligence and its future implications.',
                'date' => now()->format('Y-m-d'),
                'time' => '09:00:00',
                'location' => 'Conference Center',
                'online_link' => 'https://zoom.us/meeting/example2',
                'capacity' => 150,
                'status' => 'ongoing',
                'category_id' => $categories[5], // Academic
                'organizer_id' => $organizers->last(),
            ],
            // Completed events
            [
                'title' => 'Python Programming Bootcamp',
                'description' => 'Intensive 3-day bootcamp on Python programming for beginners.',
                'date' => now()->subDays(7)->format('Y-m-d'),
                'time' => '10:00:00',
                'location' => 'Computer Lab 2, IT Building',
                'online_link' => null,
                'capacity' => 25,
                'status' => 'completed',
                'category_id' => $categories[1], // Workshop
                'organizer_id' => $organizers->first(),
            ],
            [
                'title' => 'Career Fair 2024',
                'description' => 'Annual career fair connecting students with top employers.',
                'date' => now()->subDays(14)->format('Y-m-d'),
                'time' => '10:00:00',
                'location' => 'Main Hall',
                'online_link' => null,
                'capacity' => 500,
                'status' => 'completed',
                'category_id' => $categories[5], // Academic
                'organizer_id' => $organizers->last(),
            ],
            // Cancelled event
            [
                'title' => 'Music Concert',
                'description' => 'Live music concert featuring local bands.',
                'date' => now()->addDays(5)->format('Y-m-d'),
                'time' => '19:00:00',
                'location' => 'Open Air Theater',
                'online_link' => null,
                'capacity' => 400,
                'status' => 'cancelled',
                'category_id' => $categories[4], // Cultural
                'organizer_id' => $organizers->first(),
            ],
            // Another upcoming event
            [
                'title' => 'Data Science Webinar Series',
                'description' => 'Three-part webinar series on data science fundamentals.',
                'date' => now()->addDays(10)->format('Y-m-d'),
                'time' => '15:00:00',
                'location' => 'Online via Microsoft Teams',
                'online_link' => 'https://teams.microsoft.com/meeting/example',
                'capacity' => 80,
                'status' => 'upcoming',
                'category_id' => $categories[0], // Webinar
                'organizer_id' => $organizers->last(),
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        $this->command->info('10 events created with varied statuses (upcoming, ongoing, completed, cancelled)');
    }
}
