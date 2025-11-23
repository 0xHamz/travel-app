<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run()
    {
        DB::table('jadwals')->insert([
            [
                'nama_travel' => 'Travel A',
                'asal' => 'Jakarta',
                'tujuan' => 'Bandung',
                'tanggal_berangkat' => '2025-11-25',
                'jam_berangkat' => '08:00:00',
                'kapasitas' => 10,
                'harga_tiket' => 150000,
            ],
            [
                'nama_travel' => 'Travel B',
                'asal' => 'Jakarta',
                'tujuan' => 'Semarang',
                'tanggal_berangkat' => '2025-11-25',
                'jam_berangkat' => '09:00:00',
                'kapasitas' => 15,
                'harga_tiket' => 200000,
            ],
            [
                'nama_travel' => 'Travel C',
                'asal' => 'Bandung',
                'tujuan' => 'Jakarta',
                'tanggal_berangkat' => '2025-11-26',
                'jam_berangkat' => '07:30:00',
                'kapasitas' => 12,
                'harga_tiket' => 150000,
            ],
            [
                'nama_travel' => 'Travel D',
                'asal' => 'Semarang',
                'tujuan' => 'Jakarta',
                'tanggal_berangkat' => '2025-11-26',
                'jam_berangkat' => '10:00:00',
                'kapasitas' => 20,
                'harga_tiket' => 180000,
            ],
        ]);
    }
}
