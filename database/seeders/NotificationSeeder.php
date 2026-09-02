<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Person;
use App\Models\SystemNotification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        if (SystemNotification::count() > 0) return;

        $users = User::all();
        $persons = Person::limit(5)->get();

        $notifications = [
            ['title' => 'New Birth Announcement', 'body' => 'A new baby boy has been added to the family registry.'],
            ['title' => 'Upcoming Family Reunion', 'body' => 'Please RSVP for the Annual Family Reunion scheduled next month.'],
            ['title' => 'New Gallery Uploaded', 'body' => '25 new photos were added to the Graduation Album.'],
            ['title' => 'Birthday Reminder', 'body' => 'Today is Chief Adeyemi\'s 70th Birthday! Send your wishes.'],
        ];

        foreach ($users as $user) {
            foreach ($notifications as $index => $notif) {
                SystemNotification::create([
                    'user_id' => $user->id,
                    'person_id' => $persons[$index % count($persons)]->id ?? null,
                    'title' => $notif['title'],
                    'body' => $notif['body'],
                    'data' => ['link' => '/events'],
                    'status' => $index % 2 === 0 ? 'unread' : 'read',
                    'read_at' => $index % 2 === 0 ? null : now(),
                    'created_by' => $user->id,
                ]);
            }
        }
    }
}
