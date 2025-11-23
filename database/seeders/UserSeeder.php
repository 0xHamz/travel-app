<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Travel',
            'email' => 'admin@travel.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'Penumpang Satu',
            'email' => 'user@travel.com',
            'password' => Hash::make('password'),
            'role' => 'penumpang',
            'phone' => '081234567891',
        ]);
    }
}
