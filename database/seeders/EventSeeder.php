<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::create([
            'title' => 'Alumni Networking Night',
            'description' => 'An event to connect graduates and industry professionals.',
            'event_date' => '2025-08-15',
            'start_time' => '18:00:00',
            'end_time' => '21:00:00',
            'location' => 'Faculty Hall, Main Campus',
            'poster' => 'events/poster1.jpg', // Path in /storage or /public
            'created_by' => 1, // Ensure a user with ID 1 exists
        ]);

        // More events can be added here
    }
}

