<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cityquest.com'],
            [
                'name' => 'Admin',
                'email' => 'admin@cityquest.com',
                'password' => Hash::make('Admin@1234'),
                'password_raw' => 'Admin@1234',
                'is_admin' => 1,
            ]
        );
    }
}
