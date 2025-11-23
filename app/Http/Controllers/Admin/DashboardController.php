<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Pemesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJadwal = Jadwal::count();
        $totalPemesanan = Pemesanan::count();
        $pendapatan = Pemesanan::sum('total_harga');

        // Ambil semua jadwal untuk ditampilkan di dashboard
        $jadwals = Jadwal::all();
        // Ambil semua jadwal
        $jadwals = Jadwal::with('pemesanans')->get();

        // Data chart: pembelian per bulan
        $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $dataPemesanan = [];

        foreach(range(1,12) as $m){
            $dataPemesanan[] = Pemesanan::whereMonth('created_at', $m)->count();
        }

        // Ambil 5 pemesanan terakhir
        $lastPemesanan = Pemesanan::with(['user','jadwal'])->latest()->take(5)->get();

        return view('admin.jadwal.index', compact('totalJadwal','totalPemesanan','pendapatan','jadwals', 'lastPemesanan', 'bulan','dataPemesanan'));
    }
    

}
