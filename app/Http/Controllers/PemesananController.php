<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Pemesanan;

class PemesananController extends Controller
{
    // Menampilkan daftar jadwal travel
    public function index(Request $request)
    {
        // dropdown ambil dari database (distinct)
        $asalList = Jadwal::select('asal')->distinct()->pluck('asal');
        $tujuanList = Jadwal::select('tujuan')->distinct()->pluck('tujuan');

        // query data
        $jadwal = Jadwal::query();

        if ($request->asal) {
            $jadwal->where('asal', $request->asal);
        }

        if ($request->tujuan) {
            $jadwal->where('tujuan', $request->tujuan);
        }

        return view('penumpang.jadwal.index', [
            'jadwal'     => $jadwal->get(),
            'asalList'   => $asalList,
            'tujuanList' => $tujuanList
        ]);
    }


    // Menangani pemesanan tiket
    public function pesan(Jadwal $jadwal)
    {
        // Cek apakah user sudah login
        $userId = auth()->id();
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // Cek kuota seat
        if ($jadwal->pemesanans()->count() >= $jadwal->kapasitas) {
            return back()->with('error', 'Kuota tiket sudah habis!');
        }

        // Simpan pemesanan
        $jadwal->pemesanans()->create([
            'user_id' => $userId
        ]);

        return redirect()->route('penumpang.riwayat.index')
            ->with('success', 'Tiket berhasil dipesan!');
    }

    public function dashboard()
    {
        $jadwals = Jadwal::with('pemesanans')->get();
        return view('penumpang.jadwal.index', compact('jadwals'));
    }


    // Riwayat pemesanan penumpang
    public function riwayatIndex()
    {
        $riwayats = Pemesanan::with('jadwal')->where('user_id', auth()->id())->get();
        return view('penumpang.riwayat.index', compact('riwayats'));
    }

    public function konfirmasiPembayaran($pemesananId)
    {
        $pemesanan = Pemesanan::findOrFail($pemesananId);
        $pemesanan->status_bayar = 1;
        $pemesanan->save();

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }


    public function cetakInvoice($pemesananId)
    {
        $pemesanan = auth()->user()->pemesanans()->with('jadwal')->findOrFail($pemesananId);
        return view('penumpang.invoice.show', compact('pemesanan'));
    }
}
