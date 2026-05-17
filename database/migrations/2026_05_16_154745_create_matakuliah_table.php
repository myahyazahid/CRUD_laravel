<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            // Format kode_mk: TIF101, SIF201, dst. (3 huruf kapital + 3 angka)
            $table->string('kode_mk', 10)->unique();
            $table->string('nama_mk', 100);
            $table->foreignId('dosen_id')
                  ->constrained('dosen')
                  ->onDelete('restrict'); // Dosen tidak bisa dihapus jika masih mengampu MK
            $table->string('prodi', 50);
            $table->tinyInteger('semester'); // 1–8
            $table->tinyInteger('sks');      // biasanya 2 atau 3
            $table->enum('jenis', ['Teori', 'Praktikum', 'Teori & Praktikum'])->default('Teori');
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliah');
    }
};