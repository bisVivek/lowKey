<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(BadgeSeeder::class);

        User::updateOrCreate(
            ['email' => 'admin@aura.app'],
            [
                'name' => 'Aura Admin',
                'username' => 'admin',
                'full_name' => 'Aura Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'demo@aura.app'],
            [
                'name' => 'Demo User',
                'username' => 'demouser',
                'full_name' => 'Demo User',
                'password' => Hash::make('password'),
                'bio' => 'Sharing good vibes daily ✨',
                'email_verified_at' => now(),
            ]
        );
    }
}
