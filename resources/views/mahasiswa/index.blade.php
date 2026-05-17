@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6">

    {{-- Laporan hasil import (Tugas 5) --}}
    @if (session('import_result'))
    @php $result = session('import_result'); @endphp
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-blue-600 text-white px-4 py-3 font-semibold">
            Laporan Hasil Import CSV
        </div>
        <div class="p-4 bg-blue-50 flex gap-6 text-sm">
            <div class="text-center">
                <p class="text-2xl font-bold text-green-600">{{ $result['berhasil'] }}</p>
                <p class="text-gray-600">Data Berhasil</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-red-600">{{ count($result['gagal']) }}</p>
                <p class="text-gray-600">Data Gagal</p>
            </div>
        </div>
        @if (!empty($result['gagal']))
        <div class="p-4 border-t">
            <p class="text-sm font-semibold text-red-700 mb-2">Detail Data Gagal:</p>
            <div class="overflow-x-auto">
                <table class="w-full text-xs border rounded">
                    <thead class="bg-red-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-red-700">Baris</th>
                            <th class="px-3 py-2 text-left text-red-700">NIM</th>
                            <th class="px-3 py-2 text-left text-red-700">Nama</th>
                            <th class="px-3 py-2 text-left text-red-700">Alasan Gagal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($result['gagal'] as $g)
                        <tr class="hover:bg-red-50">
                            <td class="px-3 py-2 text-gray-600">{{ $g['baris'] }}</td>
                            <td class="px-3 py-2 font-mono text-gray-700">{{ $g['nim'] }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $g['nama'] }}</td>
                            <td class="px-3 py-2 text-red-600">{{ $g['alasan'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Mahasiswa</h1>
            <p class="text-sm text-gray-500 mt-1">Total: {{ $mahasiswa->total() }} mahasiswa</p>
        </div>
        <div class="flex items-center gap-2">
            {{-- Tombol Import CSV (Tugas 5) --}}
            <a href="{{ route('mahasiswa.import.form') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white font-medium px-4 py-2 rounded-md transition flex items-center gap-1 text-sm">
                ⬆ Import CSV
            </a>
            {{-- Tombol Export CSV (Tugas 4) --}}
            <a href="{{ route('mahasiswa.export') }}?{{ http_build_query(request()->only(['search','prodi','status'])) }}"
                class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-md transition flex items-center gap-1 text-sm">
                ⬇ Export CSV
            </a>
            {{-- Tombol Tambah --}}
            <a href="{{ route('mahasiswa.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md transition flex items-center gap-1 text-sm">
                + Tambah
            </a>
        </div>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('mahasiswa.index') }}"
        class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-3">

        <input type="hidden" name="sort_by"  value="{{ $sortBy }}">
        <input type="hidden" name="sort_dir" value="{{ $sortDir }}">

        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari NIM, nama, atau email..."
            class="md:col-span-2 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">

        <select name="prodi"
            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none">
            <option value="">Semua Prodi</option>
            @foreach (['Informatika', 'Sistem Informasi', 'Sains Data', 'Bisnis Digital'] as $p)
            <option value="{{ $p }}" {{ request('prodi') === $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select>

        <select name="status"
            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none">
            <option value="">Semua Status</option>
            <option value="aktif"  {{ request('status') === 'aktif'  ? 'selected' : '' }}>Aktif</option>
            <option value="cuti"   {{ request('status') === 'cuti'   ? 'selected' : '' }}>Cuti</option>
            <option value="lulus"  {{ request('status') === 'lulus'  ? 'selected' : '' }}>Lulus</option>
            <option value="do"     {{ request('status') === 'do'     ? 'selected' : '' }}>Drop Out</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition">
                Cari
            </button>
            @if (request()->hasAny(['search', 'prodi', 'status']))
            <a href="{{ route('mahasiswa.index') }}"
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
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Foto</th>

                    @php
                        $cols = [
                            'nim'      => 'NIM',
                            'nama'     => 'Nama',
                            'prodi'    => 'Prodi',
                            'angkatan' => 'Angkatan',
                            'ipk'      => 'IPK',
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
                            class="{{ $sortBy === $col ? 'text-blue-600' : 'hover:text-blue-500' }}">
                            {{ $label }}{{ $icon }}
                        </a>
                    </th>
                    @endforeach

                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($mahasiswa as $index => $mhs)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-600">
                        {{ $mahasiswa->firstItem() + $index }}
                    </td>
                    <td class="px-4 py-3">
                        <img src="{{ $mhs->foto_url }}" alt="{{ $mhs->nama }}"
                            class="w-10 h-10 rounded-full object-cover">
                    </td>
                    <td class="px-4 py-3 font-mono text-gray-700">{{ $mhs->nim }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $mhs->nama }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $mhs->prodi }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $mhs->angkatan }}</td>
                    <td class="px-4 py-3 font-semibold text-gray-800">{{ number_format($mhs->ipk, 2) }}</td>
                    <td class="px-4 py-3">
                        @php
                            $statusColor = [
                                'aktif' => 'bg-green-100 text-green-700',
                                'cuti'  => 'bg-yellow-100 text-yellow-700',
                                'lulus' => 'bg-blue-100 text-blue-700',
                                'do'    => 'bg-red-100 text-red-700',
                            ][$mhs->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusColor }}">
                            {{ ucfirst($mhs->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('mahasiswa.show', $mhs) }}"
                                class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                            <a href="{{ route('mahasiswa.edit', $mhs) }}"
                                class="text-yellow-600 hover:text-yellow-800 font-medium">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mhs) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus {{ $mhs->nama }}?')"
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
                    <td colspan="9" class="px-4 py-8 text-center text-gray-400">
                        <div class="flex flex-col items-center gap-2">
                            <span class="text-4xl">📭</span>
                            <p>Belum ada data mahasiswa.</p>
                            <a href="{{ route('mahasiswa.create') }}" class="text-blue-600 hover:underline text-sm">
                                Tambah mahasiswa pertama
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
        {{ $mahasiswa->links() }}
    </div>

</div>

@endsection