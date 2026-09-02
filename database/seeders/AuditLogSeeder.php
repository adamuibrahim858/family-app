<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\Person;
use Illuminate\Database\Seeder;

class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        if (AuditLog::count() > 0) return;

        $admin = User::first();
        $persons = Person::limit(5)->get();

        foreach ($persons as $person) {
            AuditLog::create([
                'user_id' => $admin?->id,
                'auditable_type' => Person::class,
                'auditable_id' => $person->id,
                'event' => 'created',
                'old_values' => null,
                'new_values' => ['first_name' => $person->first_name, 'last_name' => $person->last_name],
            ]);

            AuditLog::create([
                'user_id' => $admin?->id,
                'auditable_type' => Person::class,
                'auditable_id' => $person->id,
                'event' => 'updated',
                'old_values' => ['marital_status' => 'single'],
                'new_values' => ['marital_status' => 'married'],
            ]);
        }
    }
}
