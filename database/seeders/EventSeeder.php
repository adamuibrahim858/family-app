<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        if (Event::count() > 0) return;

        $adminId = User::first()?->id;

        $sampleEvents = [
            [
                'title' => 'Annual Family Reunion & Cultural Day',
                'type' => 'reunion',
                'description' => 'Gathering of all descendants for networking, cultural performances, and family meeting.',
                'starts_at' => now()->addDays(30),
                'ends_at' => now()->addDays(32),
                'location' => 'Heritage Event Center, Ibadan, Oyo State',
                'status' => 'scheduled',
            ],
            [
                'title' => 'Traditional Naming Ceremony',
                'type' => 'birth',
                'description' => 'Celebration of the newborn infant in accordance with native customs.',
                'starts_at' => now()->addDays(10),
                'ends_at' => now()->addDays(10)->addHours(4),
                'location' => 'Bodija Estate, Ibadan',
                'status' => 'scheduled',
            ],
            [
                'title' => 'Matriarch Memorial & Thanksgiving Service',
                'type' => 'burial',
                'description' => 'Remembrance service honoring our beloved matriarch.',
                'starts_at' => now()->subMonths(3),
                'ends_at' => now()->subMonths(3)->addHours(6),
                'location' => 'St. Paul Cathedral, Lagos',
                'status' => 'completed',
            ],
            [
                'title' => 'Grand Golden Wedding Anniversary',
                'type' => 'anniversary',
                'description' => '50 years of marriage celebration for Chief & Mrs. Adeyemi.',
                'starts_at' => now()->addDays(60),
                'ends_at' => now()->addDays(60)->addHours(8),
                'location' => 'Oriental Hotel, Victoria Island, Lagos',
                'status' => 'scheduled',
            ]
        ];

        foreach ($sampleEvents as $event) {
            Event::create(array_merge($event, ['created_by' => $adminId]));
        }
    }
}
