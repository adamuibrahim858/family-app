<?php

namespace Database\Seeders;

use App\Models\Marriage;
use App\Models\Person;
use App\Models\Child;
use Illuminate\Database\Seeder;

class ChildrenSeeder extends Seeder
{
    public function run(): void
    {
        if (Child::count() > 0) {
            return;
        }

        $marriages = Marriage::all();
        // Select persons not already assigned as a husband or wife to avoid cycle
        $availablePersons = Person::whereNotIn('id', Child::pluck('person_id'))->get();

        $personIndex = 0;
        foreach ($marriages as $marriage) {
            $numChildren = rand(1, 4);

            for ($order = 1; $order <= $numChildren; $order++) {
                if ($personIndex >= $availablePersons->count()) break 2;

                $person = $availablePersons[$personIndex++];

                Child::create([
                    'marriage_id' => $marriage->id,
                    'person_id' => $person->id,
                    'wedlock' => (rand(1, 10) <= 9), // 90% in wedlock
                    'birth_order' => $order,
                    'adopted' => (rand(1, 20) === 1), // 5% adopted
                    'status' => $person->status === 'dead' ? 'dead' : 'alive',
                ]);
            }
        }
    }
}
