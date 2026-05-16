<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    /**
     * Dashboard: tampilkan semua data mahasiswa.
     */
    public function index()
    {
        $mahasiswas = DB::table('mahasiswa')->get();

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Tampilkan form tambah mahasiswa.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Simpan data mahasiswa baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'nim'     => 'required|string|max:20|unique:mahasiswa,nim',
            'jurusan' => 'required|string|max:50',
        ], [
            'nama.required'    => 'Nama wajib diisi.',
            'nim.required'     => 'NIM wajib diisi.',
            'nim.unique'       => 'NIM sudah terdaftar.',
            'jurusan.required' => 'Jurusan wajib diisi.',
        ]);

        DB::table('mahasiswa')->insert([
            'nama'    => $request->nama,
            'nim'     => $request->nim,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit mahasiswa berdasarkan ID.
     */
    public function edit($id)
    {
        $mahasiswa = DB::table('mahasiswa')->where('id', $id)->first();

        if (!$mahasiswa) {
            return redirect()->route('dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update data mahasiswa berdasarkan ID.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'nim'     => 'required|string|max:20|unique:mahasiswa,nim,' . $id,
            'jurusan' => 'required|string|max:50',
        ], [
            'nama.required'    => 'Nama wajib diisi.',
            'nim.required'     => 'NIM wajib diisi.',
            'nim.unique'       => 'NIM sudah dipakai mahasiswa lain.',
            'jurusan.required' => 'Jurusan wajib diisi.',
        ]);

        DB::table('mahasiswa')->where('id', $id)->update([
            'nama'    => $request->nama,
            'nim'     => $request->nim,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    /**
     * Hapus data mahasiswa berdasarkan ID.
     */
    public function destroy($id)
    {
        $mahasiswa = DB::table('mahasiswa')->where('id', $id)->first();

        if (!$mahasiswa) {
            return redirect()->route('dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        DB::table('mahasiswa')->where('id', $id)->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}