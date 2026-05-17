@extends('layouts.app')

@section('title', 'Detail - ' . $mata_kuliah->nama_mk)

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6 max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('mata_kuliah.index') }}" class="text-purple-600 hover:underline text-sm">
            ← Kembali ke daftar
        </a>
    </div>

    {{-- Header --}}
    <div class="pb-6 border-b">
        <div class="flex items-start justify-between">
            <div>
                <span class="inline-block font-mono text-purple-700 font-bold text-lg bg-purple-50 px-3 py-1 rounded mb-2">
                    {{ $mata_kuliah->kode_mk }}
                </span>
                <h1 class="text-2xl font-bold text-gray-800">{{ $mata_kuliah->nama_mk }}</h1>
                <p class="text-gray-500 mt-1">{{ $mata_kuliah->prodi }} · Semester {{ $mata_kuliah->semester }}</p>
            </div>
            <span class="px-3 py-1 text-xs font-medium rounded-full
                {{ $mata_kuliah->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $mata_kuliah->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
            </span>
        </div>
    </div>

    {{-- Detail --}}
    <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <dt class="text-sm text-gray-400">SKS</dt>
            <dd class="font-semibold text-gray-800 text-xl">{{ $mata_kuliah->sks }} SKS</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-400">Jenis</dt>
            <dd class="font-medium text-gray-800">{{ $mata_kuliah->jenis }}</dd>
        </div>
        <div class="md:col-span-2">
            <dt class="text-sm text-gray-400">Dosen Pengampu</dt>
            @if ($mata_kuliah->dosen)
            <dd class="font-medium text-gray-800">
                {{ $mata_kuliah->dosen->nama }}
                <span class="text-sm text-gray-400 font-mono ml-1">({{ $mata_kuliah->dosen->nidn }})</span>
            </dd>
            @else
            <dd class="text-gray-400 italic">Belum ada dosen pengampu</dd>
            @endif
        </div>
        <div>
            <dt class="text-sm text-gray-400">Dibuat</dt>
            <dd class="font-medium text-gray-800">{{ $mata_kuliah->created_at->format('d F Y') }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-400">Diperbarui</dt>
            <dd class="font-medium text-gray-800">{{ $mata_kuliah->updated_at->format('d F Y') }}</dd>
        </div>
    </dl>

    {{-- Tombol Aksi --}}
    <div class="mt-8 pt-4 border-t flex items-center gap-3">
        <a href="{{ route('mata_kuliah.edit', $mata_kuliah) }}"
            class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium px-5 py-2 rounded-md transition">
            Edit Data
        </a>
        <form action="{{ route('mata_kuliah.destroy', $mata_kuliah) }}" method="POST"
            onsubmit="return confirm('Yakin ingin menghapus {{ $mata_kuliah->nama_mk }}?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white font-medium px-5 py-2 rounded-md transition">
                Hapus Data
            </button>
        </form>
        <a href="{{ route('mata_kuliah.index') }}"
            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-5 py-2 rounded-md transition">
            Kembali
        </a>
    </div>

</div>

@endsection