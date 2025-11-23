@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">Invoice Pemesanan Tiket Travel</h3>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <h5>Penumpang:</h5>
                    <p>{{ $pemesanan->user->name }}</p>
                    <p>No. HP: {{ $pemesanan->user->phone }}</p>
                    <p>Email: {{ $pemesanan->user->email }}</p>
                </div>
                <div>
                    <h5>Tanggal Pesan:</h5>
                    <p>{{ $pemesanan->created_at->format('d-m-Y H:i') }}</p>
                </div>
            </div>

            <table class="table text-center table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Nama Travel</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Tanggal Keberangkatan</th>
                        <th>Jam Berangkat</th>
                        <th>Harga Tiket</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $pemesanan->jadwal->nama_travel }}</td>
                        <td>{{ $pemesanan->jadwal->asal }}</td>
                        <td>{{ $pemesanan->jadwal->tujuan }}</td>
                        <td>{{ $pemesanan->jadwal->tanggal_berangkat }}</td>
                        <td>{{ $pemesanan->jadwal->jam_berangkat }}</td>
                        <td>Rp {{ number_format($pemesanan->jadwal->harga_tiket, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="text-right mt-3">
                <h5>Total: Rp {{ number_format($pemesanan->jadwal->harga_tiket, 0, ',', '.') }}</h5>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <button onclick="window.print()" class="btn btn-primary">Cetak Invoice</button>
                <a href="{{ route('penumpang.riwayat.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
