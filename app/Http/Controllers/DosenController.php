<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DosenController extends Controller
{
    /**
     * READ — Daftar dosen
     * Route: GET /dosen
     */
    public function index(Request $request)
    {
        $query = Dosen::query();

        // Search by NIDN atau nama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nidn', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        // Filter by jabatan fungsional
        if ($request->filled('jabatan')) {
            $query->where('jabatan_fungsional', $request->jabatan);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting (Tugas 3 Week 11)
        $sortBy  = $request->get('sort_by', 'nama');
        $sortDir = $request->get('sort_dir', 'asc');

        // Whitelist kolom yang boleh di-sort
        $allowedSorts = ['nama', 'nidn', 'jabatan_fungsional', 'prodi', 'status'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'nama';
        }
        $sortDir = $sortDir === 'desc' ? 'desc' : 'asc';

        $dosen = $query->orderBy($sortBy, $sortDir)
                       ->paginate(10)
                       ->withQueryString();

        return view('dosen.index', compact('dosen', 'sortBy', 'sortDir'));
    }

    /**
     * CREATE — Form tambah dosen
     * Route: GET /dosen/create
     */
    public function create()
    {
        return view('dosen.create');
    }

    /**
     * CREATE — Simpan dosen baru
     * Route: POST /dosen
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn'                => ['required', 'string', 'digits:15', 'unique:dosen,nidn'],
            'nama'                => ['required', 'string', 'max:100'],
            'email'               => ['required', 'email', 'unique:dosen,email'],
            'no_hp'               => ['nullable', 'string', 'max:15'],
            'foto'                => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'jenis_kelamin'       => ['required', 'in:L,P'],
            'jabatan_fungsional'  => ['required', 'in:Asisten Ahli,Lektor,Lektor Kepala,Profesor'],
            'prodi'               => ['required', 'string', 'max:50'],
            'pendidikan_terakhir' => ['required', 'in:S1,S2,S3'],
            'status'              => ['required', 'in:aktif,tidak_aktif'],
        ], [
            'nidn.digits'        => 'NIDN harus tepat 15 digit angka.',
            'nidn.unique'        => 'NIDN sudah terdaftar.',
            'email.unique'       => 'Email sudah terdaftar.',
            'foto.image'         => 'File harus berupa gambar.',
            'foto.max'           => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Upload foto
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('dosen', 'public');
        }

        Dosen::create($validated);

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    /**
     * READ — Detail dosen + daftar MK yang diampu
     * Route: GET /dosen/{dosen}
     */
    public function show(Dosen $dosen)
    {
        // Eager load mata kuliah yang diampu
        $dosen->load('mataKuliahs');

        return view('dosen.show', compact('dosen'));
    }

    /**
     * UPDATE — Form edit dosen
     * Route: GET /dosen/{dosen}/edit
     */
    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    /**
     * UPDATE — Simpan perubahan dosen
     * Route: PUT /dosen/{dosen}
     */
    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nidn'                => ['required', 'string', 'digits:15', 'unique:dosen,nidn,' . $dosen->id],
            'nama'                => ['required', 'string', 'max:100'],
            'email'               => ['required', 'email', 'unique:dosen,email,' . $dosen->id],
            'no_hp'               => ['nullable', 'string', 'max:15'],
            'foto'                => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'jenis_kelamin'       => ['required', 'in:L,P'],
            'jabatan_fungsional'  => ['required', 'in:Asisten Ahli,Lektor,Lektor Kepala,Profesor'],
            'prodi'               => ['required', 'string', 'max:50'],
            'pendidikan_terakhir' => ['required', 'in:S1,S2,S3'],
            'status'              => ['required', 'in:aktif,tidak_aktif'],
        ], [
            'nidn.digits'  => 'NIDN harus tepat 15 digit angka.',
            'nidn.unique'  => 'NIDN sudah terdaftar.',
            'email.unique' => 'Email sudah terdaftar.',
            'foto.image'   => 'File harus berupa gambar.',
            'foto.max'     => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Upload foto baru, hapus foto lama
        if ($request->hasFile('foto')) {
            if ($dosen->foto) {
                Storage::disk('public')->delete($dosen->foto);
            }
            $validated['foto'] = $request->file('foto')->store('dosen', 'public');
        }

        $dosen->update($validated);

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    /**
     * DELETE — Hapus dosen
     * Route: DELETE /dosen/{dosen}
     */
    public function destroy(Dosen $dosen)
    {
        // Cek apakah dosen masih mengampu mata kuliah
        if ($dosen->mataKuliahs()->count() > 0) {
            return redirect()
                ->route('dosen.index')
                ->with('error', 'Dosen tidak bisa dihapus karena masih mengampu mata kuliah.');
        }

        if ($dosen->foto) {
            Storage::disk('public')->delete($dosen->foto);
        }

        $dosen->delete();

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}