<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateProductionAdmin extends Command
{
    protected $signature = 'app:create-admin
        {--name= : Full name of the administrator}
        {--email= : Administrator email address}
        {--password= : Strong password (min 12 chars); prompted interactively if omitted}
        {--role=super_admin : Role (super_admin or admin)}';

    protected $description = 'Safely create or promote a production administrator account without running demo seeders';

    public function handle(): int
    {
        $name = (string) ($this->option('name') ?: $this->ask('Admin full name'));
        $email = (string) ($this->option('email') ?: $this->ask('Admin email address'));
        $password = (string) ($this->option('password') ?: $this->secret('Admin password (min 12 characters)'));
        $role = (string) $this->option('role');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:12',
            'role' => 'required|in:super_admin,admin',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => strtolower(trim($email))],
            [
                'name' => trim($name),
                'password' => Hash::make($password),
                'role' => $role,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->info("Production admin ready: {$user->name} <{$user->email}> (role: {$user->role}).");

        return self::SUCCESS;
    }
}
