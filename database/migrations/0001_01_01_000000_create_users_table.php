<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            
            // 3 Role Utama System
            $table->enum('role', ['super_admin', 'admin_gudang', 'kepala_gudang', 'user'])->default('user');
            
            // Identitas Pengguna
            $table->enum('jenis_user', ['mahasiswa', 'dosen', 'staf'])->nullable();
            $table->string('nomor_induk')->nullable()->unique(); // NIM / NIP
            $table->string('no_hp', 20)->nullable();
            
            // Status Akun
            $table->boolean('is_blocked')->default(false);
            $table->string('alasan_block')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};