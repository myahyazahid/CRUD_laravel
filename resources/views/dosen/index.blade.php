@extends('layouts.app')

@section('title', 'Daftar Dosen')

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Dosen</h1>
            <p class="text-sm text-gray-500 mt-1">Total: {{ $dosen->total() }} dosen</p>
        </div>
        <a href="{{ route('dosen.create') }}"
            class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-md transition flex items-center gap-2">
            <span>+</span> Tambah Dosen
        </a>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('dosen.index') }}"
        class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">

        {{-- Pertahankan sorting saat search --}}
        <input type="hidden" name="sort_by"  value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">

        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari NIDN atau nama..."
            class="md:col-span-2 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">

        <select name="jabatan"
            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none">
            <option value="">Semua Jabatan</option>
            @foreach (['Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Profesor'] as $j)
            <option value="{{ $j }}" {{ request('jabatan') === $j ? 'selected' : '' }}>{{ $j }}</option>
            @endforeach
        </select>

        <div class="flex gap-2">
            <button type="submit"
                class="flex-1 bg-green-300 hover:bg-green-400 text-black px-4 py-2 rounded-md transition">
                Cari
            </button>
            @if (request()->hasAny(['search', 'jabatan', 'status']))
            <a href="{{ route('dosen.index') }}"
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

                    {{-- Header sortable --}}
                    @php
                        function sortLink($label, $column, $sortBy, $sortDir) {
                            $newDir = ($sortBy === $column && $sortDir === 'asc') ? 'desc' : 'asc';
                            $icon   = '';
                            if ($sortBy === $column) {
                                $icon = $sortDir === 'asc' ? ' ↑' : ' ↓';
                            } else {
                                $icon = ' ↕';
                            }
                            $url = request()->fullUrlWithQuery(['sort_by' => $column, 'sort_dir' => $newDir]);
                            return "<a href=\"{$url}\" class=\"hover:text-blue-600\">{$label}{$icon}</a>";
                        }
                    @endphp

                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                        {!! sortLink('NIDN', 'nidn', $sortBy, $sortDir) !!}
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                        {!! sortLink('Nama', 'nama', $sortBy, $sortDir) !!}
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                        {!! sortLink('Jabatan', 'jabatan_fungsional', $sortBy, $sortDir) !!}
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                        {!! sortLink('Prodi', 'prodi', $sortBy, $sortDir) !!}
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                        {!! sortLink('Status', 'status', $sortBy, $sortDir) !!}
                    </th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($dosen as $index => $dsn)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-600">
                        {{ $dosen->firstItem() + $index }}
                    </td>
                    <td class="px-4 py-3">
                        <img src="{{ $dsn->foto_url }}" alt="{{ $dsn->nama }}"
                            class="w-10 h-10 rounded-full object-cover">
                    </td>
                    <td class="px-4 py-3 font-mono text-gray-700">{{ $dsn->nidn }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $dsn->nama }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $dsn->jabatan_fungsional }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $dsn->prodi }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            {{ $dsn->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $dsn->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('dosen.show', $dsn) }}"
                                class="text-green-600 hover:text-green-800 font-medium">Detail</a>
                            <a href="{{ route('dosen.edit', $dsn) }}"
                                class="text-yellow-600 hover:text-yellow-800 font-medium">Edit</a>
                            <form action="{{ route('dosen.destroy', $dsn) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus {{ $dsn->nama }}?')"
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
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                        <div class="flex flex-col items-center gap-2">
                            <span class="text-4xl">📭</span>
                            <p>Belum ada data dosen.</p>
                            <a href="{{ route('dosen.create') }}" class="text-green-600 hover:underline text-sm">
                                Tambah dosen pertama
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
        {{ $dosen->links() }}
    </div>

</div>

@endsection