<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MahasiswaController extends Controller
{
    /**
     * READ — Daftar mahasiswa dengan search, filter, sorting, pagination
     */
    public function index(Request $request)
    {
        $sortBy  = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        $allowedSorts = ['nim', 'nama', 'prodi', 'angkatan', 'ipk', 'status'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }

        $query = Mahasiswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim',   'like', "%{$search}%")
                  ->orWhere('nama',  'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('prodi')) {
            $query->where('prodi', $request->prodi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mahasiswa = $query->orderBy($sortBy, $sortDir)
                           ->paginate(10)
                           ->withQueryString();

        return view('mahasiswa.index', compact('mahasiswa', 'sortBy', 'sortDir'));
    }

    /**
     * CREATE — Form tambah
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * CREATE — Simpan data baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'           => 'required|string|max:10|unique:mahasiswa,nim',
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:mahasiswa,email',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'nullable|string|max:15',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'prodi'         => 'required|string|max:50',
            'angkatan'      => 'required|integer|min:2000|max:' . date('Y'),
            'ipk'           => 'nullable|numeric|min:0|max:4',
            'status'        => 'required|in:aktif,cuti,lulus,do',
        ], [
            'nim.required'  => 'NIM wajib diisi.',
            'nim.unique'    => 'NIM sudah terdaftar.',
            'email.email'   => 'Format email tidak valid.',
            'email.unique'  => 'Email sudah digunakan.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * READ — Detail
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * UPDATE — Form edit
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * UPDATE — Simpan perubahan
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim'           => 'required|string|max:10|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:mahasiswa,email,' . $mahasiswa->id,
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'nullable|string|max:15',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'prodi'         => 'required|string|max:50',
            'angkatan'      => 'required|integer|min:2000|max:' . date('Y'),
            'ipk'           => 'nullable|numeric|min:0|max:4',
            'status'        => 'required|in:aktif,cuti,lulus,do',
        ], [
            'nim.unique'    => 'NIM sudah dipakai mahasiswa lain.',
            'email.unique'  => 'Email sudah digunakan mahasiswa lain.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * DELETE — Hapus
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    // =========================================================
    // TUGAS 4: EXPORT KE CSV
    // =========================================================

    /**
     * Export data mahasiswa ke file CSV (mengikuti filter aktif)
     */
    public function exportCsv(Request $request)
    {
        $query = Mahasiswa::query();

        // Terapkan filter yang sama seperti index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim',   'like', "%{$search}%")
                  ->orWhere('nama',  'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        if ($request->filled('prodi')) {
            $query->where('prodi', $request->prodi);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('nim')->get();

        $filename = 'mahasiswa_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $handle = fopen('php://output', 'w');

            // BOM agar Excel bisa baca UTF-8
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header kolom
            fputcsv($handle, [
                'NIM', 'Nama', 'Email', 'Jenis Kelamin',
                'Tanggal Lahir', 'Alamat', 'No HP',
                'Prodi', 'Angkatan', 'IPK', 'Status',
            ]);

            // Isi data
            foreach ($data as $mhs) {
                fputcsv($handle, [
                    $mhs->nim,
                    $mhs->nama,
                    $mhs->email,
                    $mhs->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    $mhs->tanggal_lahir ? $mhs->tanggal_lahir->format('Y-m-d') : '',
                    $mhs->alamat ?? '',
                    $mhs->no_hp ?? '',
                    $mhs->prodi,
                    $mhs->angkatan,
                    $mhs->ipk,
                    $mhs->status,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =========================================================
    // TUGAS 5: BULK INSERT (IMPORT CSV)
    // =========================================================

    /**
     * Tampilkan halaman import CSV
     */
    public function importForm()
    {
        return view('mahasiswa.import');
    }

    /**
     * Proses upload dan import CSV
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'file_csv.required' => 'File CSV wajib dipilih.',
            'file_csv.mimes'    => 'File harus berformat CSV.',
            'file_csv.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        $file   = $request->file('file_csv');
        $handle = fopen($file->getRealPath(), 'r');

        // Wajib kolom-kolom ini (sesuai urutan header CSV)
        $requiredHeaders = [
            'nim', 'nama', 'email', 'jenis_kelamin',
            'tanggal_lahir', 'alamat', 'no_hp',
            'prodi', 'angkatan', 'ipk', 'status',
        ];

        // Baca baris pertama sebagai header
        $headerRow = fgetcsv($handle);

        // Bersihkan BOM jika ada
        if ($headerRow) {
            $headerRow[0] = ltrim($headerRow[0], "\xEF\xBB\xBF");
            $headerRow = array_map('trim', array_map('strtolower', $headerRow));
        }

        // Validasi format header
        $missing = array_diff($requiredHeaders, $headerRow);
        if (!empty($missing)) {
            fclose($handle);
            return back()->with('error',
                'Format CSV tidak valid. Kolom tidak ditemukan: ' . implode(', ', $missing)
            );
        }

        $berhasil = 0;
        $gagal    = [];
        $rowNum   = 1; // mulai dari baris data (setelah header)

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;

            // Skip baris kosong
            if (empty(array_filter($row))) continue;

            // Pasangkan header dengan nilai
            $data = array_combine($headerRow, array_map('trim', $row));

            // Validasi setiap baris
            $validator = Validator::make($data, [
                'nim'           => 'required|string|max:10|unique:mahasiswa,nim',
                'nama'          => 'required|string|max:100',
                'email'         => 'required|email|unique:mahasiswa,email',
                'jenis_kelamin' => 'required|in:L,P,Laki-laki,Perempuan',
                'tanggal_lahir' => 'nullable|date',
                'no_hp'         => 'nullable|string|max:15',
                'prodi'         => 'required|string|max:50',
                'angkatan'      => 'required|integer|min:2000|max:' . date('Y'),
                'ipk'           => 'nullable|numeric|min:0|max:4',
                'status'        => 'required|in:aktif,cuti,lulus,do',
            ]);

            if ($validator->fails()) {
                $errors = implode('; ', $validator->errors()->all());
                $gagal[] = [
                    'baris'  => $rowNum,
                    'nim'    => $data['nim'] ?? '-',
                    'nama'   => $data['nama'] ?? '-',
                    'alasan' => $errors,
                ];
                continue;
            }

            // Normalisasi jenis_kelamin jika ditulis lengkap
            $jk = strtolower($data['jenis_kelamin']);
            if ($jk === 'laki-laki' || $jk === 'l') {
                $data['jenis_kelamin'] = 'L';
            } else {
                $data['jenis_kelamin'] = 'P';
            }

            // Simpan ke database
            Mahasiswa::create([
                'nim'           => $data['nim'],
                'nama'          => $data['nama'],
                'email'         => $data['email'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tanggal_lahir' => $data['tanggal_lahir'] ?: null,
                'alamat'        => $data['alamat'] ?: null,
                'no_hp'         => $data['no_hp'] ?: null,
                'prodi'         => $data['prodi'],
                'angkatan'      => $data['angkatan'],
                'ipk'           => $data['ipk'] ?: 0,
                'status'        => $data['status'],
            ]);

            $berhasil++;
        }

        fclose($handle);

        return redirect()->route('mahasiswa.index')
            ->with('import_result', [
                'berhasil' => $berhasil,
                'gagal'    => $gagal,
            ]);
    }
}