@extends('admin.layouts.app')
@section('title', 'Travel App')
@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Jadwal Travel</h2>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Travel</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Kuota</th>
                    <th>Terisi</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jadwal->nama_travel }}</td>
                    <td>{{ $jadwal->asal }}</td>
                    <td>{{ $jadwal->tujuan }}</td>
                    <td>{{ $jadwal->tanggal_berangkat }}</td>
                    <td>{{ $jadwal->jam_berangkat }}</td>
                    <td>{{ $jadwal->kapasitas }}</td>
                    <td>{{ $jadwal->pemesanans->count() }}</td>
                    <td>Rp {{ number_format($jadwal->harga_tiket,0,',','.') }}</td>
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
                @empty
                <tr>
                    <td colspan="10" class="text-center">Belum ada jadwal tersedia</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
