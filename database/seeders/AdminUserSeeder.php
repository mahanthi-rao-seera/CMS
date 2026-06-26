<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed a default admin user for local development.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cms.local'],
            [
                'name' => 'CMS Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
