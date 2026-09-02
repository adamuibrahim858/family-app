<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\Documentary;
use App\Models\User;
use Illuminate\Database\Seeder;

class DocumentarySeeder extends Seeder
{
    public function run(): void
    {
        if (Documentary::count() > 0) return;

        $persons = Person::limit(15)->get();
        $adminId = User::first()?->id;

        $topics = [
            [
                'title' => 'Family Migration & Heritage Trail',
                'content' => 'Tracing the historic migration of the lineage from the ancient kingdom to present urban centers. Documenting key settlements, cultural integration, and oral traditions passed down through four generations.',
                'video' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'title' => 'Life & Leadership Legacy',
                'content' => 'An in-depth documentary exploring decades of community service, traditional leadership, and contributions to local education and economic empowerment.',
                'video' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'title' => 'Educational & Career Milestones',
                'content' => 'Chronicling academic journeys, professional achievements, and inspiring the younger generation of family scholars.',
                'video' => null,
            ]
        ];

        foreach ($persons as $index => $person) {
            $topic = $topics[$index % count($topics)];
            Documentary::create([
                'person_id' => $person->id,
                'title' => "{$topic['title']} - {$person->first_name} {$person->last_name}",
                'content' => $topic['content'],
                'photos' => [
                    'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4',
                    'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05'
                ],
                'video_url' => $topic['video'],
                'document' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
                'published_date' => now()->subMonths($index * 2)->format('Y-m-d'),
                'created_by' => $adminId,
                'status' => 'published',
            ]);
        }
    }
}
