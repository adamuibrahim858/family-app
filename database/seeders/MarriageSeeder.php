<?php

namespace Database\Seeders;

use App\Models\Husband;
use App\Models\Wife;
use App\Models\Marriage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MarriageSeeder extends Seeder
{
    public function run(): void
    {
        if (Marriage::count() > 0) {
            return;
        }

        $husbands = Husband::with('person')->get();
        $wives = Wife::with('person')->get();
        $adminId = User::first()?->id;

        if ($husbands->isEmpty() || $wives->isEmpty()) {
            return;
        }

        $wifeIndex = 0;
        $marriageTypes = ['traditional', 'court', 'religious', 'customary'];
        $statuses = ['in_marriage', 'in_marriage', 'in_marriage', 'in_divorce', 'widowed'];

        foreach ($husbands as $husbandIndex => $husband) {
            if ($wifeIndex >= $wives->count()) break;

            // Primary wife
            $wife = $wives[$wifeIndex++];
            $marriageDate = Carbon::parse($husband->person->date_of_birth ?? '1970-01-01')->addYears(22);

            Marriage::create([
                'husband_id' => $husband->id,
                'wife_id' => $wife->id,
                'marriage_type' => $marriageTypes[$husbandIndex % count($marriageTypes)],
                'status' => $statuses[$husbandIndex % count($statuses)],
                'marriage_date' => $marriageDate->format('Y-m-d'),
                'marriage_place' => $husband->person->state ?? 'Lagos',
                'dowry' => rand(50000, 500000),
                'marriage_certificate' => 'CERT-' . rand(10000, 99999),
                'remarks' => 'Traditional & Court ceremony celebrated with extended family.',
                'created_by' => $adminId,
            ]);

            // Polygamous marriage for every 4th husband if wives available
            if ($husbandIndex % 4 === 0 && $wifeIndex < $wives->count()) {
                $secondWife = $wives[$wifeIndex++];
                Marriage::create([
                    'husband_id' => $husband->id,
                    'wife_id' => $secondWife->id,
                    'marriage_type' => 'traditional',
                    'status' => 'in_marriage',
                    'marriage_date' => (clone $marriageDate)->addYears(5)->format('Y-m-d'),
                    'marriage_place' => $husband->person->state ?? 'Oyo',
                    'dowry' => rand(100000, 750000),
                    'remarks' => 'Traditional customary union.',
                    'created_by' => $adminId,
                ]);
            }
        }
    }
}
