<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'dosen_id',
        'prodi',
        'semester',
        'sks',
        'jenis',
        'status',
    ];

    protected $casts = [
        'semester' => 'integer',
        'sks'      => 'integer',
    ];

    // ── Relasi ────────────────────────────────────────────────────────────

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    // ── Accessor ──────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'aktif' ? 'Aktif' : 'Tidak Aktif';
    }
}