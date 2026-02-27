<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@montaguemedical.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'must_change_password' => true,
            ]
        );
    }
}
