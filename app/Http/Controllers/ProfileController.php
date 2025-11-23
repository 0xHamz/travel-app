<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Hanya bisa diakses user login
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampilkan halaman profile
    public function index()
    {
        $user = Auth::user(); // Ambil user yang login

        return view('profile.index', compact('user'));
    }
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $user->update($request->only('name', 'email')); // sederhana
        return redirect()->route('profile.edit')->with('success', 'Profile updated!');
    }

    public function destroy()
    {
        $user = Auth::user();
        Auth::logout();
        $user->delete();
        return redirect('/login');
    }
}
