<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjamans')->onDelete('cascade');
            
            $table->enum('jenis_sanksi', ['Keterlambatan', 'Kerusakan Barang', 'Kehilangan Barang']);
            
            $table->integer('jumlah_hari_terlambat')->default(0);
            $table->decimal('nominal_denda', 12, 2)->default(0);
            $table->enum('kondisi_akhir_barang', ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'])->nullable();
            $table->text('deskripsi_kerusakan')->nullable();
            
            $table->string('bukti_pembayaran_denda')->nullable();
            $table->string('foto_barang_pengganti')->nullable();
            
            $table->enum('status_sanksi', [
                'Menunggu Pembayaran',
                'Menunggu Verifikasi Admin',
                'Lunas / Selesai',
                'Ditolak'
            ])->default('Menunggu Pembayaran');

            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanksis');
    }
};