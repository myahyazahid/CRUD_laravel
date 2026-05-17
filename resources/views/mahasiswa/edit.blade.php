@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6 max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('mahasiswa.index') }}" class="text-blue-600 hover:underline text-sm">
            ← Kembali ke daftar
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Mahasiswa</h1>
        <p class="text-sm text-gray-500 mt-1">Ubah data mahasiswa di bawah ini.</p>
    </div>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('mahasiswa._form')

        <div class="flex items-center gap-3 pt-6 mt-6 border-t">
            <button type="submit"
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium px-6 py-2 rounded-md transition">
                Perbarui Data
            </button>
            <a href="{{ route('mahasiswa.index') }}"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-6 py-2 rounded-md transition">
                Batal
            </a>
        </div>
    </form>

</div>

@endsection