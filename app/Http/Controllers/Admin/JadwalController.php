<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Pemesanan;

class JadwalController extends Controller
{
    // LIST DATA JADWAL
    public function index()
    {
        $jadwals = Jadwal::with('pemesanans')->get();

        // Ambil 5 pemesanan terakhir dengan relasi user dan jadwal
        $lastPemesanan = Pemesanan::with('user','jadwal')
                            ->orderBy('created_at','desc')
                            ->take(5)
                            ->get();

        // Data chart
        $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $dataPemesanan = [];
        foreach(range(1,12) as $m){
            $dataPemesanan[] = Pemesanan::whereMonth('created_at',$m)->count();
        }

        return view('admin.jadwal.index', compact('jadwals','lastPemesanan','bulan','dataPemesanan'));
    }

    // FORM EDIT
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $request->validate([
            'nama_travel' => 'required|string',
            'asal' => 'required|string',
            'tujuan' => 'required|string',
            'tanggal_berangkat' => 'required|date',
            'jam_berangkat' => 'required',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $jadwal->update([
            'nama_travel' => $request->nama_travel,
            'asal' => $request->asal,
            'tujuan' => $request->tujuan,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'jam_berangkat' => $request->jam_berangkat,
            'kapasitas' => $request->kapasitas,
        ]);

        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Data jadwal berhasil diperbarui.');
    }

    public function create()
    {
        return view('admin.jadwal.create');
    }
    // SIMPAN DATA JADWAL
    public function store(Request $request)
    {
        $request->validate([
            'nama_travel' => 'required|string',
            'asal' => 'required|string',
            'tujuan' => 'required|string',
            'tanggal_berangkat' => 'required|date',
            'jam_berangkat' => 'required',
            'kapasitas' => 'required|integer|min:1',
            'harga_tiket' => 'required|integer|min:0',
        ]);

        Jadwal::create([
            'nama_travel' => $request->nama_travel,
            'asal' => $request->asal,
            'tujuan' => $request->tujuan,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'jam_berangkat' => $request->jam_berangkat,
            'kapasitas' => $request->kapasitas,
            'harga_tiket' => $request->harga_tiket,
        ]);

        return redirect()->route('admin.jadwal.index')
                        ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    // Method riwayatPenumpang
    public function riwayatPenumpang($id)
    {
        // Ambil jadwal beserta pemesanannya
        $jadwal = Jadwal::with('pemesanans.user')->findOrFail($id);

        return view('admin.jadwal.riwayat', compact('jadwal'));
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        // Hapus jadwal beserta pemesanan jika perlu
        // $jadwal->pemesanans()->delete(); // opsional, jika mau hapus pemesanan terkait

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal berhasil dihapus.');
    }
}
