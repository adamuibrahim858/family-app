<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        if (Gallery::count() > 0) return;

        $persons = Person::limit(20)->get();
        $adminId = User::first()?->id;

        $titles = [
            'Annual Family Gathering Photos',
            'Childhood Memories',
            'University Graduation Ceremony',
            'Traditional Wedding Album',
            'Chieftaincy Title Celebration',
            'Golden Jubilee Birthday'
        ];

        foreach ($persons as $index => $person) {
            Gallery::create([
                'person_id' => $person->id,
                'title' => $titles[$index % count($titles)],
                'description' => "Vibrant photos highlighting milestones in {$person->first_name}'s life.",
                'photos' => [
                    'https://images.unsplash.com/photo-1511895426328-dc8714191300',
                    'https://images.unsplash.com/photo-1542038784456-1ea8e935640e',
                    'https://images.unsplash.com/photo-1529156069898-49953e39b3ac',
                ],
                'cover_photo' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300',
                'created_by' => $adminId,
            ]);
        }
    }
}
