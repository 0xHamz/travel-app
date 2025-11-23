<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalTravel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_travel',
        'asal',
        'tujuan',
        'jam_berangkat',
        'kapasitas', // jumlah maksimal penumpang
    ];

    // Relasi ke pemesanan
    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }

    // Hitung sisa kursi
    public function sisaKursi()
    {
        return $this->kapasitas - $this->pemesanans()->count();
    }

    // Cek hampir penuh (misal < 5 kursi tersisa)
    public function hampirPenuh()
    {
        return $this->sisaKursi() <= 5;
    }
}
