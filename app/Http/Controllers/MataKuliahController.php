<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /**
     * READ — Daftar mata kuliah dengan search, filter, sorting, pagination
     */
    public function index(Request $request)
    {
        $sortBy  = $request->get('sort_by', 'kode_mk');
        $sortDir = $request->get('sort_dir', 'asc');

        $allowedSorts = ['kode_mk', 'nama_mk', 'prodi', 'semester', 'sks', 'status'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'kode_mk';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        $query = MataKuliah::with('dosen');

        // Search by kode_mk atau nama_mk
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_mk', 'like', "%{$search}%")
                  ->orWhere('nama_mk', 'like', "%{$search}%");
            });
        }

        // Filter prodi
        if ($request->filled('prodi')) {
            $query->where('prodi', $request->prodi);
        }

        // Filter semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mataKuliah = $query->orderBy($sortBy, $sortDir)
                            ->paginate(10)
                            ->withQueryString();

        // Jumlah SKS total per prodi (untuk ditampilkan di halaman daftar)
        $sksTotalPerProdi = MataKuliah::selectRaw('prodi, SUM(sks) as total_sks')
                                      ->groupBy('prodi')
                                      ->orderBy('prodi')
                                      ->get();

        return view('mata_kuliah.index', compact('mataKuliah', 'sortBy', 'sortDir', 'sksTotalPerProdi'));
    }

    /**
     * CREATE — Form tambah
     */
    public function create()
    {
        $dosens = Dosen::where('status', 'aktif')->orderBy('nama')->get();
        return view('mata_kuliah.create', compact('dosens'));
    }

    /**
     * CREATE — Simpan data baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk'  => [
                'required', 'string', 'max:10',
                'unique:mata_kuliah,kode_mk',
                'regex:/^[A-Z]{2,4}\d{3}$/',
            ],
            'nama_mk'  => 'required|string|max:100',
            'dosen_id' => 'required|exists:dosen,id',
            'prodi'    => 'required|string|max:50',
            'semester' => 'required|integer|min:1|max:8',
            'sks'      => 'required|integer|min:1|max:6',
            'jenis'    => 'required|in:Teori,Praktikum,Teori & Praktikum',
            'status'   => 'required|in:aktif,tidak_aktif',
        ], [
            'kode_mk.required' => 'Kode MK wajib diisi.',
            'kode_mk.unique'   => 'Kode MK sudah digunakan.',
            'kode_mk.regex'    => 'Format kode MK tidak valid. Contoh: TIF101, SI202.',
            'dosen_id.exists'  => 'Dosen tidak ditemukan.',
        ]);

        MataKuliah::create($validated);

        return redirect()->route('mata_kuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * READ — Detail mata kuliah
     */
    public function show(MataKuliah $mata_kuliah)
    {
        $mata_kuliah->load('dosen');
        return view('mata_kuliah.show', compact('mata_kuliah'));
    }

    /**
     * UPDATE — Form edit
     */
    public function edit(MataKuliah $mata_kuliah)
    {
        $dosens = Dosen::where('status', 'aktif')->orderBy('nama')->get();
        return view('mata_kuliah.edit', compact('mata_kuliah', 'dosens'));
    }

    /**
     * UPDATE — Simpan perubahan
     */
    public function update(Request $request, MataKuliah $mata_kuliah)
    {
        $validated = $request->validate([
            'kode_mk'  => [
                'required', 'string', 'max:10',
                'unique:mata_kuliah,kode_mk,' . $mata_kuliah->id,
                'regex:/^[A-Z]{2,4}\d{3}$/',
            ],
            'nama_mk'  => 'required|string|max:100',
            'dosen_id' => 'required|exists:dosen,id',
            'prodi'    => 'required|string|max:50',
            'semester' => 'required|integer|min:1|max:8',
            'sks'      => 'required|integer|min:1|max:6',
            'jenis'    => 'required|in:Teori,Praktikum,Teori & Praktikum',
            'status'   => 'required|in:aktif,tidak_aktif',
        ], [
            'kode_mk.unique' => 'Kode MK sudah digunakan.',
            'kode_mk.regex'  => 'Format kode MK tidak valid. Contoh: TIF101, SI202.',
            'dosen_id.exists'=> 'Dosen tidak ditemukan.',
        ]);

        $mata_kuliah->update($validated);

        return redirect()->route('mata_kuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    /**
     * DELETE — Hapus mata kuliah
     */
    public function destroy(MataKuliah $mata_kuliah)
    {
        $mata_kuliah->delete();

        return redirect()->route('mata_kuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}