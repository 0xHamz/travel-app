<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil seeder untuk membuat user admin dan penumpang
        $this->call(UserSeeder::class);
        $this->call(JadwalSeeder::class);
        // Jika ada seeder lain, bisa ditambahkan di sini
        // $this->call(JadwalSeeder::class);
        // $this->call(PemesananSeeder::class);
    }
}
