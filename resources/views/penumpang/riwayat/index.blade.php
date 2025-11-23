@extends('layouts.app')

@section('title','Daftar Riwayat Pemesanan')

@section('content')
<div class="container mt-4">
    <div class="table-responsive">
        <table class="table text-center table-striped table-hover table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Travel</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Jam Berangkat</th>
                    <th>Kapasitas</th>
                    <th>Terisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $riwayat)
                    <tr @if($riwayat->jadwal->pemesanans->count() >= $riwayat->jadwal->kapasitas) class="table-danger" @endif>
                        <td>{{ $riwayat->id }}</td>
                        <td>{{ $riwayat->jadwal->nama_travel }}</td>
                        <td>{{ $riwayat->jadwal->asal }}</td>
                        <td>{{ $riwayat->jadwal->tujuan }}</td>
                        <td>{{ \Carbon\Carbon::parse($riwayat->jadwal->tanggal_berangkat)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($riwayat->jadwal->jam_berangkat)->format('H:i') }}</td>
                        <td>{{ $riwayat->jadwal->kapasitas }}</td>
                        <td>{{ $riwayat->jadwal->pemesanans->count() }}</td>
                        <td>
                            @if($riwayat->status_bayar)
                                <span class="badge badge-success">Sudah Bayar</span>
                            @else
                                <span class="badge badge-warning">Belum Bayar</span>
                            @endif
                        </td>
                        <td>
                            @if(!$riwayat->status_bayar)
                                <form action="{{ route('penumpang.pembayaran.konfirmasi', $riwayat->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Konfirmasi Bayar</button>
                                </form>
                            @else
                                <a href="{{ route('penumpang.pembayaran.invoice', $riwayat->id) }}" class="btn btn-info btn-sm">Cetak Invoice</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">Belum ada pemesanan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Toast --}}
<div aria-live="polite" aria-atomic="true" style="position: fixed; top: 5rem; right: 15rem; z-index: 1060;">
    <div id="toast-container">
        @if(session('success'))
        <div class="toast text-dark bg-success-subtle border border-success" data-bs-delay="50000">
            <div class="toast-body">
                {{ session('success') }}
            </div>
        </div>
        @endif
        @if(session('error'))
        <div class="toast text-dark bg-danger-subtle border border-danger" data-bs-delay="50000">
            <div class="toast-body">
                {{ session('error') }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function (toastEl) {
            return new bootstrap.Toast(toastEl, { delay: 5000 }).show()
        })
    });

</script>
@endsection
