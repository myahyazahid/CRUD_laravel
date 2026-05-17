@extends('layouts.app')

@section('title', 'Daftar Mata Kuliah')

@section('content')

<div class="space-y-6">

    {{-- SKS Total per Prodi --}}
    @if ($sksTotalPerProdi->isNotEmpty())
    <div class="bg-white rounded-lg shadow-sm p-5">
        <h2 class="text-sm font-semibold text-gray-600 uppercase mb-3">Total SKS per Program Studi</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach ($sksTotalPerProdi as $item)
            <div class="bg-purple-50 border border-purple-100 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500">{{ $item->prodi }}</p>
                <p class="text-2xl font-bold text-purple-700">{{ $item->total_sks }}</p>
                <p class="text-xs text-gray-400">SKS</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Tabel Utama --}}
    <div class="bg-white rounded-lg shadow-sm p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Daftar Mata Kuliah</h1>
                <p class="text-sm text-gray-500 mt-1">Total: {{ $mataKuliah->total() }} mata kuliah</p>
            </div>
            <a href="{{ route('mata_kuliah.create') }}"
                class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-4 py-2 rounded-md transition flex items-center gap-2">
                <span>+</span> Tambah Mata Kuliah
            </a>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('mata_kuliah.index') }}"
            class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-3">

            {{-- Pertahankan sorting --}}
            <input type="hidden" name="sort_by"  value="{{ $sortBy }}">
            <input type="hidden" name="sort_dir" value="{{ $sortDir }}">

            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari kode atau nama MK..."
                class="md:col-span-2 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">

            <select name="prodi"
                class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none">
                <option value="">Semua Prodi</option>
                @foreach (['Informatika', 'Sistem Informasi', 'Sains Data', 'Bisnis Digital'] as $p)
                <option value="{{ $p }}" {{ request('prodi') === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>

            <select name="semester"
                class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none">
                <option value="">Semua Semester</option>
                @for ($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}" {{ request('semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                @endfor
            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-md transition">
                    Cari
                </button>
                @if (request()->hasAny(['search', 'prodi', 'semester', 'status']))
                <a href="{{ route('mata_kuliah.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md transition">
                    Reset
                </a>
                @endif
            </div>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>

                        @php
                            $cols = [
                                'kode_mk'  => 'Kode MK',
                                'nama_mk'  => 'Nama MK',
                                'prodi'    => 'Prodi',
                                'semester' => 'Smt',
                                'sks'      => 'SKS',
                                'status'   => 'Status',
                            ];
                        @endphp

                        @foreach ($cols as $col => $label)
                        @php
                            $newDir = ($sortBy === $col && $sortDir === 'asc') ? 'desc' : 'asc';
                            $icon   = $sortBy === $col ? ($sortDir === 'asc' ? ' ↑' : ' ↓') : ' ↕';
                            $url    = request()->fullUrlWithQuery(['sort_by' => $col, 'sort_dir' => $newDir, 'page' => 1]);
                        @endphp
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                            <a href="{{ $url }}"
                                class="{{ $sortBy === $col ? 'text-purple-600' : 'hover:text-purple-500' }}">
                                {{ $label }}{{ $icon }}
                            </a>
                        </th>
                        @endforeach

                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Dosen</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jenis</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($mataKuliah as $index => $mk)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600">
                            {{ $mataKuliah->firstItem() + $index }}
                        </td>
                        <td class="px-4 py-3 font-mono font-semibold text-purple-700">{{ $mk->kode_mk }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $mk->nama_mk }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $mk->prodi }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $mk->semester }}</td>
                        <td class="px-4 py-3 text-center font-semibold text-gray-800">{{ $mk->sks }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $mk->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $mk->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600 text-sm">
                            {{ $mk->dosen->nama ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-gray-600 text-sm">{{ $mk->jenis }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('mata_kuliah.show', $mk) }}"
                                    class="text-purple-600 hover:text-purple-800 font-medium">Detail</a>
                                <a href="{{ route('mata_kuliah.edit', $mk) }}"
                                    class="text-yellow-600 hover:text-yellow-800 font-medium">Edit</a>
                                <form action="{{ route('mata_kuliah.destroy', $mk) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus {{ $mk->nama_mk }}?')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center text-gray-400">
                            <div class="flex flex-col items-center gap-2">
                                <span class="text-4xl">📚</span>
                                <p>Belum ada data mata kuliah.</p>
                                <a href="{{ route('mata_kuliah.create') }}" class="text-purple-600 hover:underline text-sm">
                                    Tambah mata kuliah pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $mataKuliah->links() }}
        </div>

    </div>
</div>

@endsection