<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {

    DB::table('mata_kuliah')->insert([
            // ── Informatika ────────────────────────────────────────────────
            [
                'kode_mk'  => 'TIF101',
                'nama_mk'  => 'Pemrograman Dasar',
                'dosen_id' => 1,
                'prodi'    => 'Informatika',
                'semester' => 1,
                'sks'      => 3,
                'jenis'    => 'Teori & Praktikum',
                'status'   => 'aktif',
            ],
            [
                'kode_mk'  => 'TIF201',
                'nama_mk'  => 'Struktur Data',
                'dosen_id' => 3,
                'prodi'    => 'Informatika',
                'semester' => 3,
                'sks'      => 3,
                'jenis'    => 'Teori',
                'status'   => 'aktif',
            ],
            [
                'kode_mk'  => 'TIF301',
                'nama_mk'  => 'Pemrograman Web',
                'dosen_id' => 3,
                'prodi'    => 'Informatika',
                'semester' => 5,
                'sks'      => 3,
                'jenis'    => 'Teori & Praktikum',
                'status'   => 'aktif',
            ],
            [
                'kode_mk'  => 'TIF401',
                'nama_mk'  => 'Kecerdasan Buatan',
                'dosen_id' => 1,
                'prodi'    => 'Informatika',
                'semester' => 7,
                'sks'      => 3,
                'jenis'    => 'Teori',
                'status'   => 'aktif',
            ],

            // ── Sistem Informasi ───────────────────────────────────────────
            [
                'kode_mk'  => 'SIF101',
                'nama_mk'  => 'Analisis Sistem Informasi',
                'dosen_id' => 2,
                'prodi'    => 'Sistem Informasi',
                'semester' => 2,
                'sks'      => 3,
                'jenis'    => 'Teori',
                'status'   => 'aktif',
            ],
            [
                'kode_mk'  => 'SIF201',
                'nama_mk'  => 'Basis Data',
                'dosen_id' => 2,
                'prodi'    => 'Sistem Informasi',
                'semester' => 3,
                'sks'      => 3,
                'jenis'    => 'Teori & Praktikum',
                'status'   => 'aktif',
            ],
            [
                'kode_mk'  => 'SIF301',
                'nama_mk'  => 'Rekayasa Perangkat Lunak',
                'dosen_id' => 2,
                'prodi'    => 'Sistem Informasi',
                'semester' => 5,
                'sks'      => 3,
                'jenis'    => 'Teori',
                'status'   => 'aktif',
            ],

            // ── Sains Data ─────────────────────────────────────────────────
            [
                'kode_mk'  => 'SDT101',
                'nama_mk'  => 'Statistika Dasar',
                'dosen_id' => 4,
                'prodi'    => 'Sains Data',
                'semester' => 1,
                'sks'      => 3,
                'jenis'    => 'Teori',
                'status'   => 'aktif',
            ],
            [
                'kode_mk'  => 'SDT201',
                'nama_mk'  => 'Machine Learning',
                'dosen_id' => 4,
                'prodi'    => 'Sains Data',
                'semester' => 5,
                'sks'      => 3,
                'jenis'    => 'Teori & Praktikum',
                'status'   => 'aktif',
            ],

            // ── Bisnis Digital ─────────────────────────────────────────────
            [
                'kode_mk'  => 'BDG101',
                'nama_mk'  => 'Pengantar Bisnis Digital',
                'dosen_id' => 5,
                'prodi'    => 'Bisnis Digital',
                'semester' => 1,
                'sks'      => 2,
                'jenis'    => 'Teori',
                'status'   => 'aktif',
            ],
            [
                'kode_mk'  => 'BDG201',
                'nama_mk'  => 'E-Commerce & Pemasaran Digital',
                'dosen_id' => 5,
                'prodi'    => 'Bisnis Digital',
                'semester' => 3,
                'sks'      => 3,
                'jenis'    => 'Teori',
                'status'   => 'aktif',
            ],
        ]);

   
    }
}