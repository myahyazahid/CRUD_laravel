@extends('layouts.app')

@section('title', 'Dashboard - SIAKAD')

@section('content')

{{-- Header --}}
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-sm text-gray-500 mt-1">Selamat datang di Sistem Informasi Akademik</p>
</div>

{{-- Kartu Statistik --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    {{-- Card Mahasiswa --}}
    <a href="{{ route('mahasiswa.index') }}"
        class="bg-white rounded-lg shadow-sm p-6 flex items-center gap-5 hover:shadow-md transition group">
        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center text-2xl group-hover:bg-blue-200 transition">
            🎓
        </div>
        <div>
            <p class="text-sm text-gray-500">Total Mahasiswa</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalMahasiswa }}</p>
            <p class="text-xs text-blue-600 mt-1 group-hover:underline">Lihat semua →</p>
        </div>
    </a>

    {{-- Card Dosen --}}
    <a href="{{ route('dosen.index') }}"
        class="bg-white rounded-lg shadow-sm p-6 flex items-center gap-5 hover:shadow-md transition group">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center text-2xl group-hover:bg-green-200 transition">
            👨‍🏫
        </div>
        <div>
            <p class="text-sm text-gray-500">Total Dosen</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalDosen }}</p>
            <p class="text-xs text-green-600 mt-1 group-hover:underline">Lihat semua →</p>
        </div>
    </a>

    {{-- Card Mata Kuliah --}}
    <a href="{{ route('mata_kuliah.index') }}"
        class="bg-white rounded-lg shadow-sm p-6 flex items-center gap-5 hover:shadow-md transition group">
        <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center text-2xl group-hover:bg-purple-200 transition">
            📚
        </div>
        <div>
            <p class="text-sm text-gray-500">Total Mata Kuliah</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalMataKuliah }}</p>
            <p class="text-xs text-purple-600 mt-1 group-hover:underline">Lihat semua →</p>
        </div>
    </a>

</div>

{{-- Tabel Ringkasan Mahasiswa per Prodi --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Mahasiswa per Prodi --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-base font-semibold text-gray-700 mb-4">Mahasiswa per Prodi</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="px-3 py-2 text-left text-gray-600">Prodi</th>
                    <th class="px-3 py-2 text-center text-gray-600">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($mahasiswaPerProdi as $row)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-gray-700">{{ $row->prodi }}</td>
                    <td class="px-3 py-2 text-center font-semibold text-gray-800">{{ $row->total }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="px-3 py-4 text-center text-gray-400">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- SKS per Prodi --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-base font-semibold text-gray-700 mb-4">Total SKS per Prodi</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="px-3 py-2 text-left text-gray-600">Prodi</th>
                    <th class="px-3 py-2 text-center text-gray-600">Total SKS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($sksPerProdi as $row)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-gray-700">{{ $row->prodi }}</td>
                    <td class="px-3 py-2 text-center font-semibold text-gray-800">{{ $row->total_sks }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="px-3 py-4 text-center text-gray-400">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection