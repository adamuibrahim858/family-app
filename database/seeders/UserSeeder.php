<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Super Admin
        User::firstOrCreate(
            ['email' => 'superadmin@familyheritage.com'],
            [
                'name' => 'Dr. Babatunde Adeleke',
                'password' => Hash::make('SuperSecurePassword123!'),
                'passport' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d',
                'phone' => '+2348031234567',
                'role' => 'super_admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 3 Admins
        $admins = [
            [
                'name' => 'Chief Chukwuma Okonkwo',
                'email' => 'chukwuma.okonkwo@familyheritage.com',
                'passport' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e',
                'phone' => '+2348029876543',
                'role' => 'admin',
                'status' => 'active',
            ],
            [
                'name' => 'Hajiya Amina Abubakar',
                'email' => 'amina.abubakar@familyheritage.com',
                'passport' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2',
                'phone' => '+2348055551234',
                'role' => 'admin',
                'status' => 'active',
            ],
            [
                'name' => 'Barr. Olumide Fayemi',
                'email' => 'olumide.fayemi@familyheritage.com',
                'passport' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e',
                'phone' => '+2348077778899',
                'role' => 'admin',
                'status' => 'active',
            ]
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                array_merge($admin, [
                    'password' => Hash::make('AdminPassword123!'),
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
