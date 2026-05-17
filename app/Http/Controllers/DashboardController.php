<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total masing-masing entitas
        $totalMahasiswa  = Mahasiswa::count();
        $totalDosen      = Dosen::count();
        $totalMataKuliah = MataKuliah::count();

        // Jumlah mahasiswa per prodi
        $mahasiswaPerProdi = Mahasiswa::select('prodi', DB::raw('count(*) as total'))
            ->groupBy('prodi')
            ->orderBy('total', 'desc')
            ->get();

        // Total SKS per prodi dari tabel mata_kuliah
        $sksPerProdi = MataKuliah::select('prodi', DB::raw('sum(sks) as total_sks'))
            ->groupBy('prodi')
            ->orderBy('total_sks', 'desc')
            ->get();

        return view('dashboard', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalMataKuliah',
            'mahasiswaPerProdi',
            'sksPerProdi',
        ));
    }
}