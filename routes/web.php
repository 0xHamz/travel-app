<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\ProfileController;



Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.index');
    }

    return redirect()->route('penumpang.jadwal.index');
});

// =======================
// LOGIN ROUTES
// =======================
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah',
    ]);
})->name('login.post');

// =======================
// ADMIN ROUTES
// =======================

// Route::middleware(['auth','admin'])
//     ->prefix('admin')
//     ->name('admin.')
//     ->group(function () {
//         Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
//     });

// routes/web.php


Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        
        Route::get('/index', [DashboardController::class, 'index'])
            ->name('index');

        // Jadwal
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
        Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
        Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
        
        // Riwayat penumpang
        Route::get('/jadwal/{id}/riwayat-penumpang', [JadwalController::class, 'riwayatPenumpang'])
            ->name('jadwal.riwayat.penumpang');

        // 🔥 Laporan (TAMBAHKAN INI)
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/jumlah-penumpang', [\App\Http\Controllers\Admin\LaporanController::class, 'jumlahPenumpang'])
        ->name('laporan.jumlah-penumpang');
    });


// =======================
// PENUMPANG ROUTES
// =======================
Route::middleware('auth')->prefix('penumpang')->name('penumpang.')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    
    Route::get('/riwayat-pemesanan', [PemesananController::class, 'riwayat'])->name('riwayat-pemesanan');
    
    Route::get('/dashboard', [PemesananController::class, 'dashboard'])->name('dashboard');

    // Daftar jadwal travel
    Route::get('jadwal', [PemesananController::class, 'index'])->name('jadwal.index');

    // Pesan tiket
    Route::post('jadwal/{jadwal}/pesan', [PemesananController::class, 'pesan'])->name('jadwal.pesan');

    // Riwayat pemesanan
    Route::get('riwayat', [PemesananController::class, 'riwayatIndex'])->name('riwayat.index');

    // Konfirmasi pembayaran
    Route::post('penumpang/riwayat/{pemesanan}/konfirmasi-bayar', [PemesananController::class, 'konfirmasiPembayaran'])
    ->name('pembayaran.konfirmasi');

    // Cetak invoice
    Route::get('riwayat/{pemesanan}/invoice', [PemesananController::class, 'cetakInvoice'])
        ->name('pembayaran.invoice');
});

// =======================
// PROFILE ROUTES
// =======================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =======================
// AUTH ROUTES
// =======================
// Login form
// Login action
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // CEK ROLE
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.jadwal.index');
        }

        // Penumpang redirect ke jadwal
        return redirect()->route('penumpang.jadwal.index');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah',
    ]);
})->name('login.post');



// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');
