<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->string('nidn', 15)->unique();
            $table->string('nama', 100);
            $table->string('email')->unique();
            $table->string('no_hp', 15)->nullable();
            $table->string('foto')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('jabatan_fungsional', [
                'Asisten Ahli',
                'Lektor',
                'Lektor Kepala',
                'Profesor',
            ])->default('Asisten Ahli');
            $table->string('prodi', 50);
            $table->string('pendidikan_terakhir', 10)->default('S2'); // S1, S2, S3
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};