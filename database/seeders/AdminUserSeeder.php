<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@chakribazar.com',
            ],
            [
                'name' => 'Super Admin',
                'password' => 'password123',
                'role' => Role::Admin->value,
                'email_verified_at' => now(),
            ]
        );
    }
}
