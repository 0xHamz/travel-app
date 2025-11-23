@extends('admin.layouts.app')
@section('title','Riwayat Penumpang')

@section('content')
<div class="container">
    <h2>Riwayat Penumpang - {{ $jadwal->nama_travel }}</h2>
    <p>Rute: {{ $jadwal->asal }} → {{ $jadwal->tujuan }} | Tanggal: {{ $jadwal->tanggal_berangkat }}</p>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered text-center">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Penumpang</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Jumlah Tiket</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal->pemesanans as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->user->phone }}</td>
                    <td>{{ $p->user->email }}</td>
                    <td>{{ $p->jumlah }}</td>
                    <td>Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">Belum ada pemesanan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
