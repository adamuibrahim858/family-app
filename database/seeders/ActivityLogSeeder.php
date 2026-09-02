<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Person;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        if (ActivityLog::count() > 0) return;

        $admin = User::first();
        $persons = Person::limit(5)->get();

        $actions = ['Person Created', 'Marriage Added', 'Gallery Uploaded', 'Documentary Published', 'Event Scheduled'];

        foreach ($persons as $index => $person) {
            ActivityLog::create([
                'user_id' => $admin?->id,
                'action' => $actions[$index % count($actions)],
                'subject_type' => Person::class,
                'subject_id' => $person->id,
                'properties' => ['ip' => '127.0.0.1', 'user_agent' => 'Mozilla/5.0'],
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
