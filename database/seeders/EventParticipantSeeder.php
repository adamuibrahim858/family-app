<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Person;
use App\Models\EventParticipant;
use Illuminate\Database\Seeder;

class EventParticipantSeeder extends Seeder
{
    public function run(): void
    {
        if (EventParticipant::count() > 0) return;

        $events = Event::all();
        $persons = Person::limit(30)->get();

        $roles = ['Host', 'Special Guest', 'Chairperson', 'Coordinator', 'Attendee', 'MC'];

        foreach ($events as $event) {
            foreach ($persons->random(min(8, $persons->count())) as $index => $person) {
                EventParticipant::firstOrCreate([
                    'event_id' => $event->id,
                    'person_id' => $person->id,
                ], [
                    'role' => $roles[$index % count($roles)],
                ]);
            }
        }
    }
}
