@extends('admin.layouts.app')

@section('title', 'Laporan Pemesanan')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Laporan Pemesanan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <strong>Daftar Laporan Pemesanan</strong>
        </div>

        <div class="card-body">
            @if($laporans->count() == 0)
                <div class="text-center py-4">
                    <h5>Belum ada data laporan.</h5>
                </div>
            @else
                <div class="table-responsive">
                    <table class="text-center table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nama Penumpang</th>
                                <th>No HP</th>
                                <th>Jadwal</th>
                                <th>Tanggal Pesan</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($laporans as $index => $laporan)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                {{-- Nama User --}}
                                <td>{{ $laporan->user->name ?? '-' }}</td>

                                {{-- No HP User --}}
                                <td>{{ $laporan->user->no_hp ?? '-' }}</td>

                                {{-- Informasi Jadwal --}}
                                <td>
                                    {{ $laporan->jadwal->asal }} → {{ $laporan->jadwal->tujuan }}
                                    <br>
                                    <small>
                                        {{ $laporan->jadwal->tanggal_berangkat }} - 
                                        {{ $laporan->jadwal->jam_berangkat }}
                                    </small>
                                </td>

                                {{-- Tanggal Pemesanan --}}
                                <td>{{ $laporan->created_at->format('d M Y') }}</td>

                                {{-- Status Pembayaran --}}
                                <td>
                                    <span class="badge 
                                        @if($laporan->status_bayar == 1) bg-success
                                        @else bg-warning @endif">
                                        {{ $laporan->status_bayar == 1 ? 'Lunas' : 'Belum Bayar' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
