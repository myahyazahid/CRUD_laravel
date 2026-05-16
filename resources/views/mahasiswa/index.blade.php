@extends('layouts.app')

@section('title', 'Dashboard - CRUD Mahasiswa')

@section('content')

<h1 class="text-3xl font-bold text-center mb-8">CRUD Tabel Mahasiswa</h1>

{{-- Tombol Tambah --}}
<div class="mb-6 flex justify-end">
    <a href="{{ route('mahasiswa.create') }}">
        <button class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-200">
            + Tambah Data Baru
        </button>
    </a>
</div>

{{-- Tabel Mahasiswa --}}
<div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="w-full table-auto">
        <thead>
            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <th class="py-3 px-6 text-left">No</th>
                <th class="py-3 px-6 text-left">Nama</th>
                <th class="py-3 px-6 text-left">NIM</th>
                <th class="py-3 px-6 text-left">Jurusan</th>
                <th class="py-3 px-6 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm">

            @forelse($mahasiswas as $index => $mhs)
            <tr class="border-b border-gray-200 hover:bg-gray-100">
                <td class="py-3 px-6 text-left">{{ $index + 1 }}</td>
                <td class="py-3 px-6 text-left">{{ $mhs->nama }}</td>
                <td class="py-3 px-6 text-left">{{ $mhs->nim }}</td>
                <td class="py-3 px-6 text-left">{{ $mhs->jurusan }}</td>
                <td class="py-3 px-6 text-center">
                    <div class="flex items-center justify-center gap-3">

                        {{-- Tombol Edit --}}
                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                            class="text-blue-500 hover:text-blue-700 hover:scale-110 transform transition"
                            title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </a>

                        {{-- Tombol Delete --}}
                        <form method="POST" action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-500 hover:text-red-700 hover:scale-110 transform transition"
                                title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-6 text-center text-gray-400 italic">
                    Belum ada data mahasiswa.
                </td>
            </tr>
            @endforelse

        </tbody>
    </table>
</div>

@endsection