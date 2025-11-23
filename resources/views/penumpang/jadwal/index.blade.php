@extends('layouts.app')

@section('title','Daftar Jadwal Travel')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- KIRI: Teks + Filter + Tabel --}}
        <div class="w-full lg:w-1/2 flex flex-col gap-6">

            {{-- Judul Motivasi --}}
            <div class="m-8 text-center">
                <h1 class="text-5xl font-bold text-blue-800" style="font-family: 'Titillium Web', sans-serif;">
                    Ayo liburan
                </h1>
                <p class="text-2xl text-gray-600" style="font-family: 'Titillium Web', sans-serif;">
                    Mumpung masih muda!
                </p>
            </div>

            {{-- Filter --}}
            <form action="{{ route('penumpang.jadwal.index') }}" method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Asal</label>
                    <select name="asal" class="w-full border border-gray-300 rounded px-3 py-2"
                            onchange="document.getElementById('filterForm').submit()">
                        <option value="">Semua Asal</option>
                        @foreach ($asalList as $asal)
                            <option value="{{ $asal }}" {{ request('asal') == $asal ? 'selected' : '' }}>
                                {{ $asal }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Tujuan</label>
                    <select name="tujuan" class="w-full border border-gray-300 rounded px-3 py-2"
                            onchange="document.getElementById('filterForm').submit()">
                        <option value="">Semua Tujuan</option>
                        @foreach ($tujuanList as $tujuan)
                            <option value="{{ $tujuan }}" {{ request('tujuan') == $tujuan ? 'selected' : '' }}>
                                {{ $tujuan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            {{-- Tabel --}}
            <div class="overflow-x-auto max-h-[600px]">
                <table class="table-auto w-full border-collapse border border-gray-300 text-center">
                    <thead class="bg-gray-200 sticky top-0">
                        <tr>
                            <th class="border px-2 py-1">Nama Travel</th>
                            <th class="border px-2 py-1">Asal</th>
                            <th class="border px-2 py-1">Tujuan</th>
                            <th class="border px-2 py-1">Jam Berangkat</th>
                            <th class="border px-2 py-1">Kapasitas</th>
                            <th class="border px-2 py-1">Kursi Tersedia</th>
                            <th class="border px-2 py-1">Harga Tiket</th>
                            <th class="border px-2 py-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwal as $item)
                            @php
                                $terisi = $item->pemesanans->count();
                                $tersedia = $item->kapasitas - $terisi;
                            @endphp
                            <tr class="@if($tersedia == 0) bg-red-100 @endif">
                                <td class="border px-2 py-1">{{ $item->nama_travel }}</td>
                                <td class="border px-2 py-1">{{ $item->asal }}</td>
                                <td class="border px-2 py-1">{{ $item->tujuan }}</td>
                                <td class="border px-2 py-1">{{ \Carbon\Carbon::parse($item->jam_berangkat)->format('H:i') }}</td>
                                <td class="border px-2 py-1">{{ $item->kapasitas }}</td>
                                <td class="border px-2 py-1">
                                    @if($tersedia > 0)
                                        <span class="px-2 py-1 rounded bg-green-200 text-green-800 font-semibold">
                                            {{ $tersedia }}
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded bg-red-200 text-red-800 font-semibold">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="border px-2 py-1">Rp {{ number_format($item->harga_tiket,0,',','.') }}</td>
                                <td class="border px-2 py-1">
                                    @if($tersedia > 0)
                                        <form action="{{ route('penumpang.jadwal.pesan', $item->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success btn-sm px-3">Pesan</button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>Habis</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-gray-500 py-3">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- KANAN: Gambar --}}
        <div class="w-full lg:w-1/2 flex justify-center items-center">
            <img src="{{ asset('images/travel.jpg') }}" alt="Travel" class="rounded shadow-lg object-cover w-full max-h-[800px]">
        </div>

    </div>
</div>
@endsection
