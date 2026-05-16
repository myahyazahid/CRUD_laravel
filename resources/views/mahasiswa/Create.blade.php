@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

<div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-8">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Tambah Data Mahasiswa Baru
    </h2>

    <form class="space-y-4" method="POST" action="{{ route('mahasiswa.store') }}">
        @csrf

        {{-- Nama --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Nama kamu..."
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none
                       {{ $errors->has('nama') ? 'border-red-400' : 'border-gray-300' }}"
                required>
            @error('nama')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- NIM --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
            <input type="text"
                name="nim"
                value="{{ old('nim') }}"
                placeholder="NIM kamu..."
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none
                       {{ $errors->has('nim') ? 'border-red-400' : 'border-gray-300' }}"
                required>
            @error('nim')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Jurusan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
            <input type="text"
                name="jurusan"
                value="{{ old('jurusan') }}"
                placeholder="Jurusan kamu..."
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none
                       {{ $errors->has('jurusan') ? 'border-red-400' : 'border-gray-300' }}"
                required>
            @error('jurusan')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex gap-2">
            <a href="{{ route('dashboard') }}"
                class="w-1/2 text-center bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded-lg transition duration-200">
                Kembali
            </a>
            <button type="submit"
                class="w-1/2 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-lg transition duration-200">
                Tambah
            </button>
        </div>

    </form>
</div>

@endsection