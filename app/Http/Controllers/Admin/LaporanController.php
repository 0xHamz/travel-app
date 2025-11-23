<?php

// app/Http/Controllers/Admin/LaporanController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function jumlahPenumpang()
    {
        // Ambil semua jadwal beserta jumlah pemesan
        $jadwals = Jadwal::withCount('pemesanans')->get();

        return view('admin.laporan.jumlah_penumpang', compact('jadwals'));
    }
}

