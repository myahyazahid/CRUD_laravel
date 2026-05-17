@extends('layouts.app')

@section('title', 'Import Mahasiswa dari CSV')

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('mahasiswa.index') }}" class="text-blue-600 hover:underline text-sm">
            ← Kembali ke daftar
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Import Mahasiswa dari CSV</h1>
        <p class="text-sm text-gray-500 mt-1">Upload file CSV untuk menambahkan banyak data mahasiswa sekaligus.</p>
    </div>

    {{-- Error --}}
    @if (session('error'))
    <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded">
        <p class="text-red-700 font-medium">{{ session('error') }}</p>
    </div>
    @endif

    {{-- Panduan Format --}}
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h2 class="text-sm font-semibold text-blue-800 mb-2">Format CSV yang Diperlukan</h2>
        <p class="text-xs text-blue-700 mb-2">Baris pertama harus berisi header berikut (urutan bebas):</p>
        <code class="block text-xs bg-white border border-blue-200 rounded px-3 py-2 text-blue-900 break-all">
            nim, nama, email, jenis_kelamin, tanggal_lahir, alamat, no_hp, prodi, angkatan, ipk, status
        </code>
        <ul class="mt-3 text-xs text-blue-700 space-y-1">
            <li>• <strong>jenis_kelamin</strong>: L atau P</li>
            <li>• <strong>tanggal_lahir</strong>: format YYYY-MM-DD (boleh kosong)</li>
            <li>• <strong>status</strong>: aktif / cuti / lulus / do</li>
            <li>• <strong>angkatan</strong>: tahun, contoh 2023</li>
            <li>• <strong>ipk</strong>: angka 0.00–4.00 (boleh kosong)</li>
        </ul>

        {{-- Download template --}}
        <a href="{{ route('mahasiswa.template') }}"
            class="inline-block mt-3 text-xs text-blue-700 underline hover:text-blue-900">
            ⬇ Download Template CSV
        </a>
    </div>

    {{-- Form Upload --}}
    <form action="{{ route('mahasiswa.import') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @error('file_csv')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
        @enderror

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Pilih File CSV <span class="text-red-500">*</span>
            </label>
            <input type="file" name="file_csv" accept=".csv,.txt" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none">
            <p class="text-xs text-gray-400 mt-1">Format: CSV · Maksimal 5 MB</p>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2 rounded-md transition">
                Upload & Import
            </button>
            <a href="{{ route('mahasiswa.index') }}"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-6 py-2 rounded-md transition">
                Batal
            </a>
        </div>
    </form>

</div>

@endsection