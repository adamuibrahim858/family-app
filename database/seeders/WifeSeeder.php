<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\Wife;
use Illuminate\Database\Seeder;

class WifeSeeder extends Seeder
{
    public function run(): void
    {
        // Select adult females
        $adultFemales = Person::where('gender', 'female')
            ->where(function ($q) {
                $q->where('marital_status', 'married')
                  ->orWhere('marital_status', 'divorced')
                  ->orWhere('marital_status', 'widowed')
                  ->orWhereRaw("TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= 18");
            })
            ->get();

        foreach ($adultFemales as $female) {
            Wife::firstOrCreate(
                ['person_id' => $female->id],
                ['status' => 'active']
            );
        }
    }
}
