@extends('admin.layouts.app')

@section('title','Laporan Jumlah Penumpang')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Laporan Jumlah Penumpang per Jadwal Travel</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover text-center">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Travel</th>
                    <th>Tanggal Keberangkatan</th>
                    <th>Jumlah Penumpang</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jadwal->nama_travel }}</td>
                    <td>{{ $jadwal->tanggal_berangkat }}</td>
                    <td>{{ $jadwal->pemesanans_count }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada jadwal atau pemesanan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
