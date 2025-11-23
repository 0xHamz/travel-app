@extends('layouts.app')

@section('title', 'Profile Penumpang')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow-md">
    <h2 class="text-2xl font-bold mb-4">Profile Penumpang</h2>

    <div class="mb-4">
        <label class="font-semibold">Nama:</label>
        <p>{{ $user->name }}</p>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Email:</label>
        <p>{{ $user->email }}</p>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Tanggal Daftar:</label>
        <p>{{ $user->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Home</a>
    </div>
</div>
@endsection
