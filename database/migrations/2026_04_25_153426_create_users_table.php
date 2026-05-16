<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string('username', 15)->unique();
            $table->string('nama', 100);
            $table->string('password', 255); // diperbesar agar bisa tampung bcrypt hash
        });

        // Seed user default untuk testing
        DB::table('user')->insert([
            'username' => 'admin',
            'nama'     => 'Administrator',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};