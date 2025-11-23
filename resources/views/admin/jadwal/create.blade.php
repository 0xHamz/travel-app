@extends('admin.layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Jadwal Travel</h2>

    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label>Nama Travel</label>
            <input type="text" name="nama_travel" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Asal</label>
            <input type="text" name="asal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tujuan</label>
            <input type="text" name="tujuan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jam Berangkat</label>
            <input type="time" name="jam_berangkat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Tiket</label>
            <input type="number" name="harga_tiket" class="form-control" required>
        </div>


        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
