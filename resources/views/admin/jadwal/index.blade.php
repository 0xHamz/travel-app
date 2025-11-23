@extends('admin.layouts.app')
@section('title', 'Travel App')
@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary mb-2">Tambah Jadwal</a>
    </div>

    {{-- Row Tabel + Grafik --}}
    <div class="row">
        {{-- Tabel Jadwal --}}
        <div class="card shadow ml-3">
                <div class="card-header">
                    <h5 class="text-center font-bold card-title mb-0">Jadwal Travel Terbaru</h5>
                </div>
                <div class="card-body table-responsive overflow-auto">
                <table class="table table-striped table-hover table-bordered table-sm text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nama Travel</th>
                            <th>Rute</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Kapasitas</th>
                            <th>Terisi</th>
                            <th>Harga Tiket</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwals as $jadwal)
                        <tr>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.jadwal.riwayat.penumpang', $jadwal->id) }}" class="text-dark text-decoration-none">
                                    {{ $jadwal->nama_travel ?? '-' }}
                                </a>
                            </td>

                            <td class="text-nowrap">{{ $jadwal->asal ?? '-' }} → {{ $jadwal->tujuan ?? '-' }}</td>
                            <td>{{ $jadwal->tanggal_berangkat ?? '-' }}</td>
                            <td>{{ $jadwal->jam_berangkat ?? '-' }}</td>
                            <td>{{ $jadwal->kapasitas ?? 0 }}</td>
                            <td>{{ $jadwal->pemesanans->count() ?? 0 }}</td>
                            <td class="text-nowrap">Rp {{ number_format($jadwal->harga_tiket ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                    <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="{{ route('admin.jadwal.riwayat.penumpang', $jadwal->id) }}" class="btn btn-info btn-sm">Riwayat</a>
                                    <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST" onsubmit="return confirm('Yakin hapus jadwal?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Grafik Pembelian --}}
        <div class="col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="text-center card-title">Grafik Pembelian per Bulan</h5>
                    <div style="position: relative; height:300px;">
                        <canvas id="chartPemesanan"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Riwayat Pemesanan Terakhir --}}
    <div class="card shadow mt-3 mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Riwayat Pemesanan Terakhir</h5>
        </div>
        <div class="card-body table-responsive overflow-auto">
            <table class="table table-striped table-hover table-bordered table-sm text-center mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Nama Penumpang</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Travel</th>
                        <th>Tanggal Keberangkatan</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lastPemesanan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-nowrap">{{ $p->user->name ?? '-' }}</td>
                        <td>{{ $p->user->phone ?? '-' }}</td>
                        <td>{{ $p->user->email ?? '-' }}</td>
                        <td>{{ $p->jadwal->nama_travel ?? '-' }}</td>
                        <td>{{ $p->jadwal->tanggal_berangkat ?? '-' }}</td>
                        <td>{{ $p->jumlah ?? 0 }}</td>
                        <td class="text-nowrap">Rp {{ number_format($p->jadwal->harga_tiket ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada pemesanan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartPemesanan').getContext('2d');
const chartPemesanan = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($bulan ?? []) !!},
        datasets: [{
            label: 'Jumlah Pemesanan',
            data: {!! json_encode($dataPemesanan ?? []) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, stepSize: 1 } }
    }
});
</script>
@endsection
