<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman', 30)->unique();
            $table->string('nama_peminjam');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->integer('jumlah');
            
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali_rencana');
            $table->date('tgl_kembali_realisasi')->nullable();
            
           
            $table->text('keperluan');

            $table->enum('status', [
                'Menunggu Verifikasi Admin',
                'Disetujui',
                'Ditolak',
                'Sedang Dipinjam',
                'Selesai',
                'Bermasalah'
            ])->default('Menunggu Verifikasi Admin');

            $table->text('catatan_admin')->nullable();
            $table->text('alasan_penolakan')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};