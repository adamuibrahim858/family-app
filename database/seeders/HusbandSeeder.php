<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\Husband;
use Illuminate\Database\Seeder;

class HusbandSeeder extends Seeder
{
    public function run(): void
    {
        // Select adult males (age >= 20 or married status)
        $adultMales = Person::where('gender', 'male')
            ->where(function ($q) {
                $q->where('marital_status', 'married')
                  ->orWhere('marital_status', 'divorced')
                  ->orWhere('marital_status', 'widowed')
                  ->orWhereRaw("TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= 20");
            })
            ->get();

        foreach ($adultMales as $male) {
            Husband::firstOrCreate(
                ['person_id' => $male->id],
                ['status' => 'active']
            );
        }
    }
}
