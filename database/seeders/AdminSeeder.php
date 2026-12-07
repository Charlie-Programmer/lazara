<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'first_name' => 'Store',
            'last_name'  => 'Admin',
            'username'   => 'admin',
            'email'      => 'admin@lazara.test',
            'role'       => 'admin',
            'password'   => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
    }
}