<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('pengembalian_barangs', function (Blueprint $table) {
        $table->id();
        $table->string('kode_peminjaman');
        $table->string('nama_peminjam');
        $table->string('email')->nullable();
        $table->date('tgl_pinjam');
        $table->date('tgl_kembali_rencana');
        $table->date('tgl_kembali');
        $table->enum('kondisi', ['Baik', 'Rusak', 'Hilang'])->default('Baik');
        $table->enum('status_keterlambatan', ['Tepat Waktu', 'Terlambat'])->default('Tepat Waktu');
        $table->bigInteger('denda')->default(0);
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian_barangs');
    }
};
