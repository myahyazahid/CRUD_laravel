@extends('layouts.app')

@section('title', 'Tambah Dosen')

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6 max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('dosen.index') }}" class="text-green-600 hover:underline text-sm">
            ← Kembali ke daftar
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Tambah Dosen</h1>
        <p class="text-sm text-gray-500 mt-1">Lengkapi formulir di bawah untuk menambahkan data dosen baru.</p>
    </div>

    <form action="{{ route('dosen.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Partial form --}}
        @include('dosen._form')

        {{-- Tombol --}}
        <div class="flex items-center gap-3 pt-6 mt-6 border-t">
            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2 rounded-md transition">
                Simpan Data
            </button>
            <a href="{{ route('dosen.index') }}"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-6 py-2 rounded-md transition">
                Batal
            </a>
        </div>
    </form>

</div>

@endsection