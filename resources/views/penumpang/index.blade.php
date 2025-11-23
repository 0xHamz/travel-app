@extends('layouts.app')

@section('title','Daftar Jadwal Travel')

@section('content')
<h1>Daftar Jadwal Travel</h1>

<table class="text-center table table-bordered">
    <thead>
        <tr>
            <th>Nama Travel</th>
            <th>Asal</th>
            <th>Tujuan</th>
            <th>Jam Berangkat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Travel ABC</td>
            <td>Jakarta</td>
            <td>Surabaya</td>
            <td>08:00</td>
            <td>
                form action="{{ route('penumpang.jadwal.pesan', $jadwal->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-success btn-sm">Pesan Tiket</button>
                </form>
            </td>
        </tr>
    </tbody>
</table>
@endsection
