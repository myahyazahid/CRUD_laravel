<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {

    DB::table('dosen')->insert([
        
            [
                'nidn'                => '19850101201',
                'nama'                => 'Dr. Ahmad Fauzi, M.Kom',
                'email'               => 'ahmad.fauzi@upnjatim.ac.id',
                'no_hp'               => '081234000001',
                'jenis_kelamin'       => 'L',
                'jabatan_fungsional'  => 'Lektor Kepala',
                'prodi'               => 'Informatika',
                'pendidikan_terakhir' => 'S3',
                'status'              => 'aktif',
            ],
            [
                'nidn'                => '19870215201',
                'nama'                => 'Siti Rahayu, S.Kom., M.T',
                'email'               => 'siti.rahayu@upnjatim.ac.id',
                'no_hp'               => '081234000002',
                'jenis_kelamin'       => 'P',
                'jabatan_fungsional'  => 'Lektor',
                'prodi'               => 'Sistem Informasi',
                'pendidikan_terakhir' => 'S2',
                'status'              => 'aktif',
            ],
            [
                'nidn'                => '19900320203',
                'nama'                => 'Budi Santoso, S.T., M.Kom',
                'email'               => 'budi.santoso@upnjatim.ac.id',
                'no_hp'               => '081234000003',
                'jenis_kelamin'       => 'L',
                'jabatan_fungsional'  => 'Asisten Ahli',
                'prodi'               => 'Informatika',
                'pendidikan_terakhir' => 'S2',
                'status'              => 'aktif',
            ],
            [
                'nidn'                => '19881210201',
                'nama'                => 'Dewi Kusuma, M.Cs',
                'email'               => 'dewi.kusuma@upnjatim.ac.id',
                'no_hp'               => '081234000004',
                'jenis_kelamin'       => 'P',
                'jabatan_fungsional'  => 'Lektor',
                'prodi'               => 'Sains Data',
                'pendidikan_terakhir' => 'S2',
                'status'              => 'aktif',
            ],
            [
                'nidn'                => '197505051998',
                'nama'                => 'Prof. Hendra Wijaya, Ph.D',
                'email'               => 'hendra.wijaya@upnjatim.ac.id',
                'no_hp'               => '081234000005',
                'jenis_kelamin'       => 'L',
                'jabatan_fungsional'  => 'Profesor',
                'prodi'               => 'Bisnis Digital',
                'pendidikan_terakhir' => 'S3',
                'status'              => 'aktif',
            ],
        ]);

       
    }
}