<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@startupindia.test'],
            [
                'name' => 'Startup India Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'founder@startupindia.test'],
            [
                'name' => 'Demo Founder',
                'password' => Hash::make('password'),
                'role' => User::ROLE_FOUNDER,
                'is_admin' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'investor@startupindia.test'],
            [
                'name' => 'Demo Investor',
                'password' => Hash::make('password'),
                'role' => User::ROLE_INVESTOR,
                'is_admin' => false,
            ]
        );
    }
}
