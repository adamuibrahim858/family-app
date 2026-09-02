<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PersonSeeder extends Seeder
{
    public function run(): void
    {
        if (Person::count() >= 150) {
            return;
        }

        DB::transaction(function () {
            $adminUser = User::first();
            $adminId = $adminUser ? $adminUser->id : null;

            $maleFirstNames = [
                'Adewale', 'Chidi', 'Ibrahim', 'Oluwaseun', 'Emeka', 'Usman', 'Babatunde',
                'Nnamdi', 'Abubakar', 'Tunde', 'Kelechi', 'Sani', 'Folarin', 'Obinna',
                'Musa', 'Damilola', 'Chukwuemeka', 'Kabiru', 'Adebayo', 'Ikenna', 'Garbba',
                'Segun', 'Uche', 'Yakubu', 'Femi', 'Tochukwu', 'Bello', 'Kayode', 'Ifeanyi'
            ];

            $femaleFirstNames = [
                'Nneka', 'Funke', 'Zainab', 'Chiamaka', 'Amina', 'Yetunde', 'Ngozi',
                'Fatima', 'Bisi', 'Ifeoma', 'HadIZA', 'Yewande', 'Chinwe', 'Khadijah',
                'Tolani', 'Adaora', 'Aisha', 'Simisola', 'Amarachi', 'Mariam', 'Bukola',
                'Adanna', 'Hauwa', 'Kemi', 'Chisom', 'Halima', 'Ronke', 'Ebere', 'Zahra'
            ];

            $lastNames = [
                'Adeyemi', 'Okonkwo', 'Danjuma', 'Olawale', 'Eze', 'Bello', 'Balogun',
                'Nnamdi', 'Abubakar', 'Adesina', 'Nwosu', 'Suleiman', 'Ogunleye', 'Okeke',
                'Garba', 'Fashola', 'Anyanwu', 'Usman', 'Popoola', 'Igwe', 'Mohammed',
                'Ajayi', 'Obi', 'Ibrahim', 'Ojewole', 'Okafor', 'Sanusi', 'Bankole', 'Ogu'
            ];

            $occupations = [
                'Software Engineer', 'Medical Doctor', 'Lecturer', 'Civil Servant',
                'Trader', 'Chartered Accountant', 'Legal Practitioner', 'Architect',
                'Mechanical Engineer', 'Business Executive', 'Farmer', 'Teacher',
                'Journalist', 'Banker', 'Consultant', 'Pharmacist'
            ];

            $tribesStatesLgas = [
                ['tribe' => 'Yoruba', 'state' => 'Oyo', 'lga' => 'Ibadan North', 'village' => 'Bodija'],
                ['tribe' => 'Yoruba', 'state' => 'Ogun', 'lga' => 'Abeokuta South', 'village' => 'Ikenne'],
                ['tribe' => 'Yoruba', 'state' => 'Lagos', 'lga' => 'Ikeja', 'village' => 'Alausa'],
                ['tribe' => 'Igbo', 'state' => 'Anambra', 'lga' => 'Nnewi North', 'village' => 'Otolo'],
                ['tribe' => 'Igbo', 'state' => 'Enugu', 'lga' => 'Nsukka', 'village' => 'Obolo-Afor'],
                ['tribe' => 'Igbo', 'state' => 'Imo', 'lga' => 'Owerri Municipal', 'village' => 'Ukwuorji'],
                ['tribe' => 'Hausa', 'state' => 'Kano', 'lga' => 'Kano Municipal', 'village' => 'Fagge'],
                ['tribe' => 'Fulani', 'state' => 'Kaduna', 'lga' => 'Zaria', 'village' => 'Samaru'],
                ['tribe' => 'Efik', 'state' => 'Cross River', 'lga' => 'Calabar Municipal', 'village' => 'Creek Town'],
            ];

            $religions = ['Christianity', 'Islam'];
            $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
            $genotypes = ['AA', 'AS', 'SS', 'AC'];

            // Generation 1: Ancestors (6 people, born 1930 - 1950)
            $gen1Persons = [];
            for ($i = 0; $i < 6; $i++) {
                $isMale = ($i % 2 === 0);
                $gender = $isMale ? 'male' : 'female';
                $firstName = $isMale ? $maleFirstNames[$i] : $femaleFirstNames[$i];
                $lastName = $lastNames[$i % count($lastNames)];
                $dob = Carbon::create(1935 + $i * 3, rand(1, 12), rand(1, 28));
                $isDead = rand(1, 10) <= 7; // Most older generation deceased
                $dod = $isDead ? (clone $dob)->addYears(rand(50, 75)) : null;
                $geo = $tribesStatesLgas[$i % count($tribesStatesLgas)];

                $person = Person::create([
                    'title' => $isMale ? 'Chief' : 'Lolo',
                    'first_name' => $firstName,
                    'middle_name' => $isMale ? 'Akpan' : 'Nkechi',
                    'last_name' => $lastName,
                    'gender' => $gender,
                    'date_of_birth' => $dob->format('Y-m-d'),
                    'date_of_death' => $dod ? $dod->format('Y-m-d') : null,
                    'place_of_birth' => $geo['village'] . ', ' . $geo['state'],
                    'nationality' => 'Nigerian',
                    'state' => $geo['state'],
                    'lga' => $geo['lga'],
                    'village' => $geo['village'],
                    'home_address' => rand(1, 50) . " Heritage Close, " . $geo['village'],
                    'current_address' => rand(1, 50) . " Heritage Close, " . $geo['village'],
                    'occupation' => 'Community Leader / Elder',
                    'company' => 'Traditional Council',
                    'phone' => '+23480' . rand(10000000, 99999999),
                    'email' => strtolower($firstName . '.' . $lastName . '@family.org'),
                    'religion' => $religions[$i % 2],
                    'tribe' => $geo['tribe'],
                    'marital_status' => 'married',
                    'blood_group' => $bloodGroups[$i % count($bloodGroups)],
                    'genotype' => $genotypes[$i % count($genotypes)],
                    'biography' => "Pioneer patriarch/matriarch of the {$lastName} lineage, renowned for community development and legacy building.",
                    'passport' => "https://randomuser.me/api/portraits/" . ($isMale ? 'men' : 'women') . "/{$i}.jpg",
                    'father_id' => null,
                    'mother_id' => null,
                    'created_by' => $adminId,
                    'status' => $isDead ? 'dead' : 'alive',
                ]);
                $gen1Persons[] = $person;
            }

            // Generation 2: Parents (44 people, born 1955 - 1980)
            $gen2Persons = [];
            for ($i = 0; $i < 44; $i++) {
                $isMale = (rand(1, 100) <= 50);
                $gender = $isMale ? 'male' : 'female';
                $firstName = $isMale ? $maleFirstNames[($i + 6) % count($maleFirstNames)] : $femaleFirstNames[($i + 6) % count($femaleFirstNames)];
                $lastName = $lastNames[($i + 2) % count($lastNames)];
                $dob = Carbon::create(1955 + rand(0, 22), rand(1, 12), rand(1, 28));
                $isDead = rand(1, 10) <= 2;
                $dod = $isDead ? (clone $dob)->addYears(rand(40, 60)) : null;
                $geo = $tribesStatesLgas[$i % count($tribesStatesLgas)];

                // Link to Gen1 parent if available
                $father = $gen1Persons[($i * 2) % count($gen1Persons)];
                $mother = $gen1Persons[($i * 2 + 1) % count($gen1Persons)];

                $person = Person::create([
                    'title' => $isMale ? (rand(0, 1) ? 'Dr.' : 'Engr.') : (rand(0, 1) ? 'Prof.' : 'Mrs.'),
                    'first_name' => $firstName,
                    'middle_name' => $isMale ? 'Babajide' : 'Olufunmilayo',
                    'last_name' => $lastName,
                    'gender' => $gender,
                    'date_of_birth' => $dob->format('Y-m-d'),
                    'date_of_death' => $dod ? $dod->format('Y-m-d') : null,
                    'place_of_birth' => $geo['village'],
                    'nationality' => 'Nigerian',
                    'state' => $geo['state'],
                    'lga' => $geo['lga'],
                    'village' => $geo['village'],
                    'home_address' => rand(1, 100) . " Commercial Avenue, " . $geo['state'],
                    'current_address' => rand(1, 100) . " Commercial Avenue, " . $geo['state'],
                    'occupation' => $occupations[$i % count($occupations)],
                    'company' => 'Federal Civil Service',
                    'phone' => '+23480' . rand(10000000, 99999999),
                    'email' => strtolower($firstName . '.' . $lastName . $i . '@family.org'),
                    'religion' => $religions[$i % 2],
                    'tribe' => $geo['tribe'],
                    'marital_status' => 'married',
                    'blood_group' => $bloodGroups[rand(0, count($bloodGroups) - 1)],
                    'genotype' => $genotypes[rand(0, count($genotypes) - 1)],
                    'biography' => "Distinguished professional and devoted family member in the {$lastName} family.",
                    'passport' => "https://randomuser.me/api/portraits/" . ($isMale ? 'men' : 'women') . "/" . ($i + 10) . ".jpg",
                    'father_id' => $father ? $father->id : null,
                    'mother_id' => $mother ? $mother->id : null,
                    'created_by' => $adminId,
                    'status' => $isDead ? 'dead' : 'alive',
                ]);
                $gen2Persons[] = $person;
            }

            // Generation 3: Youth & Children (100 people, born 1985 - 2020)
            for ($i = 0; $i < 100; $i++) {
                $isMale = (rand(1, 100) <= 50);
                $gender = $isMale ? 'male' : 'female';
                $firstName = $isMale ? $maleFirstNames[($i + 10) % count($maleFirstNames)] : $femaleFirstNames[($i + 10) % count($femaleFirstNames)];
                $lastName = $lastNames[($i + 5) % count($lastNames)];
                $dob = Carbon::create(1985 + rand(0, 35), rand(1, 12), rand(1, 28));
                $geo = $tribesStatesLgas[$i % count($tribesStatesLgas)];

                $father = $gen2Persons[($i * 2) % count($gen2Persons)];
                $mother = $gen2Persons[($i * 2 + 1) % count($gen2Persons)];

                Person::create([
                    'title' => $dob->age >= 18 ? ($isMale ? 'Mr.' : 'Ms.') : 'Master/Miss',
                    'first_name' => $firstName,
                    'middle_name' => $isMale ? 'Opeyemi' : 'Chidimma',
                    'last_name' => $lastName,
                    'gender' => $gender,
                    'date_of_birth' => $dob->format('Y-m-d'),
                    'date_of_death' => null,
                    'place_of_birth' => $geo['village'],
                    'nationality' => 'Nigerian',
                    'state' => $geo['state'],
                    'lga' => $geo['lga'],
                    'village' => $geo['village'],
                    'home_address' => rand(1, 200) . " Estate Drive, " . $geo['state'],
                    'current_address' => rand(1, 200) . " Estate Drive, " . $geo['state'],
                    'occupation' => $dob->age >= 22 ? $occupations[$i % count($occupations)] : 'Student',
                    'company' => $dob->age >= 22 ? 'Tech Enterprise' : 'University',
                    'phone' => '+23481' . rand(10000000, 99999999),
                    'email' => strtolower($firstName . '.' . $lastName . $i . '@family.org'),
                    'religion' => $religions[$i % 2],
                    'tribe' => $geo['tribe'],
                    'marital_status' => $dob->age >= 25 ? (rand(0, 1) ? 'married' : 'single') : 'single',
                    'blood_group' => $bloodGroups[rand(0, count($bloodGroups) - 1)],
                    'genotype' => $genotypes[rand(0, count($genotypes) - 1)],
                    'biography' => "Younger generation member pursuing excellence and family values.",
                    'passport' => "https://randomuser.me/api/portraits/" . ($isMale ? 'men' : 'women') . "/" . ($i + 50) . ".jpg",
                    'father_id' => $father ? $father->id : null,
                    'mother_id' => $mother ? $mother->id : null,
                    'created_by' => $adminId,
                    'status' => 'alive',
                ]);
            }
        });
    }
}
