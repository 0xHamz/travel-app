@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Riwayat Pemesanan Tiket</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Travel</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Jam Berangkat</th>
                    <th>Status Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $pemesanan)
                <tr>
                    <td>{{ $pemesanan->id }}</td>
                    <td>{{ $pemesanan->jadwal->nama_travel }}</td>
                    <td>{{ $pemesanan->jadwal->asal }}</td>
                    <td>{{ $pemesanan->jadwal->tujuan }}</td>
                    <td>{{ $pemesanan->jadwal->tanggal_berangkat }}</td>
                    <td>{{ $pemesanan->jadwal->jam_berangkat }}</td>
                    <td>
                        @if($pemesanan->status_bayar === 'Lunas')
                            <span class="badge badge-success">Lunas</span>
                        @else
                            <span class="badge badge-warning">Belum Lunas</span>
                        @endif
                    </td>
                    <td>
                        @if($pemesanan->status_bayar !== 'Lunas')
                            <form action="{{ route('penumpang.pembayaran.konfirmasi', $pemesanan->id) }}" method="POST" class="mb-1">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm btn-block">Konfirmasi Bayar</button>
                            </form>
                        @endif
                        <a href="{{ route('penumpang.pembayaran.invoice', $pemesanan->id) }}" class="btn btn-info btn-sm btn-block" target="_blank">Cetak Invoice</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada pemesanan tiket</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
