@extends('layouts.app')

@section('title', 'Detail - ' . $dosen->nama)

@section('content')

<div class="bg-white rounded-lg shadow-sm p-6 max-w-3xl mx-auto">

    {{-- Back --}}
    <div class="mb-6">
        <a href="{{ route('dosen.index') }}" class="text-green-600 hover:underline text-sm">
            ← Kembali ke daftar
        </a>
    </div>

    {{-- Header foto + info utama --}}
    <div class="flex items-start gap-6 pb-6 border-b">
        <img src="{{ $dosen->foto_url }}" alt="{{ $dosen->nama }}"
            class="w-24 h-24 rounded-full object-cover ring-4 ring-green-400">
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-gray-800">{{ $dosen->nama }}</h1>
            <p class="text-gray-500 mt-1">NIDN: <span class="font-mono">{{ $dosen->nidn }}</span></p>
            <p class="text-gray-500">{{ $dosen->jabatan_fungsional }} · {{ $dosen->prodi }}</p>
            <span class="inline-block mt-2 px-3 py-1 text-xs font-medium rounded-full
                {{ $dosen->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $dosen->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
            </span>
        </div>
    </div>

    {{-- Detail data --}}
    <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <dt class="text-sm text-gray-400">Email</dt>
            <dd class="font-medium text-gray-800">{{ $dosen->email }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-400">No HP</dt>
            <dd class="font-medium text-gray-800">{{ $dosen->no_hp ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-400">Jenis Kelamin</dt>
            <dd class="font-medium text-gray-800">{{ $dosen->jenis_kelamin_label }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-400">Pendidikan Terakhir</dt>
            <dd class="font-medium text-gray-800">{{ $dosen->pendidikan_terakhir }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-400">Terdaftar Sejak</dt>
            <dd class="font-medium text-gray-800">{{ $dosen->created_at->format('d F Y') }}</dd>
        </div>
    </dl>

    {{-- Daftar Mata Kuliah yang Diampu --}}
    <div class="mt-8">
        <h2 class="text-base font-semibold text-gray-700 mb-3">
            Mata Kuliah yang Diampu
            <span class="text-sm font-normal text-gray-400">({{ $dosen->mataKuliahs->count() }} MK)</span>
        </h2>

        @if ($dosen->mataKuliahs->isEmpty())
        <p class="text-sm text-gray-400 italic">Belum mengampu mata kuliah.</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm border rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Kode MK</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Nama MK</th>
                        <th class="px-4 py-2 text-center text-xs font-semibold text-gray-600 uppercase">SKS</th>
                        <th class="px-4 py-2 text-center text-xs font-semibold text-gray-600 uppercase">Semester</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Jenis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($dosen->mataKuliahs as $mk)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-gray-700">{{ $mk->kode_mk }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ $mk->nama_mk }}</td>
                        <td class="px-4 py-2 text-center text-gray-600">{{ $mk->sks }}</td>
                        <td class="px-4 py-2 text-center text-gray-600">{{ $mk->semester }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $mk->jenis }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Tombol Aksi --}}
    <div class="mt-8 pt-4 border-t flex items-center gap-3">
        <a href="{{ route('dosen.edit', $dosen) }}"
            class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium px-5 py-2 rounded-md transition">
            Edit Data
        </a>
        <form action="{{ route('dosen.destroy', $dosen) }}" method="POST"
            onsubmit="return confirm('Yakin ingin menghapus {{ $dosen->nama }}?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white font-medium px-5 py-2 rounded-md transition">
                Hapus Data
            </button>
        </form>
        <a href="{{ route('dosen.index') }}"
            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-5 py-2 rounded-md transition">
            Kembali
        </a>
    </div>

</div>

@endsection