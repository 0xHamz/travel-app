@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h3>Edit Jadwal</h3>

    <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Travel</label>
            <input type="text" name="nama_travel" class="form-control" value="{{ $jadwal->nama_travel }}">
        </div>

        <div class="mb-3">
            <label>Asal</label>
            <input type="text" name="asal" class="form-control" value="{{ $jadwal->asal }}">
        </div>

        <div class="mb-3">
            <label>Tujuan</label>
            <input type="text" name="tujuan" class="form-control" value="{{ $jadwal->tujuan }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" class="form-control" value="{{ $jadwal->tanggal_berangkat }}">
        </div>

        <div class="mb-3">
            <label>Jam Berangkat</label>
            <input type="time" name="jam_berangkat" class="form-control" value="{{ $jadwal->jam_berangkat }}">
        </div>

        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control" value="{{ $jadwal->kapasitas }}">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
