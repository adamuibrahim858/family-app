<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\FamilyHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class HistorySeeder extends Seeder
{
    public function run(): void
    {
        if (FamilyHistory::count() > 0) return;

        $persons = Person::limit(25)->get();
        $adminId = User::first()?->id;

        $events = [
            'Birth in Ancestral Homeland',
            'Admission to University of Ibadan',
            'Conferment of Chieftaincy Title',
            'Establishment of Family Business Enterprise',
            'House Warming of Family Country Home',
            'National Merit Award Recognition'
        ];

        foreach ($persons as $index => $person) {
            FamilyHistory::create([
                'person_id' => $person->id,
                'title' => $events[$index % count($events)] . " - " . $person->first_name,
                'content' => "Historic milestone event recorded for {$person->first_name} {$person->last_name} celebrating significant family achievements.",
                'period_start' => now()->subYears(40 - $index)->format('Y-m-d'),
                'period_end' => now()->subYears(39 - $index)->format('Y-m-d'),
                'created_by' => $adminId,
                'status' => 'published',
            ]);
        }
    }
}
