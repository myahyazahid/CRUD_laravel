<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosen';

    protected $fillable = [
        'nidn',
        'nama',
        'email',
        'no_hp',
        'foto',
        'jenis_kelamin',
        'jabatan_fungsional',
        'prodi',
        'pendidikan_terakhir',
        'status',
    ];

    // ── Relasi ────────────────────────────────────────────────────────────

    /**
     * Satu dosen bisa mengampu banyak mata kuliah.
     */
    public function mataKuliahs()
    {
        return $this->hasMany(MataKuliah::class, 'dosen_id');
    }

    // ── Accessors ─────────────────────────────────────────────────────────

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama)
             . '&background=2563eb&color=fff';
    }
}