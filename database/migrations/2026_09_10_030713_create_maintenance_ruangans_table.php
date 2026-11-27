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
    Schema::create('maintenance_ruangans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ruangan_id')->constrained('ruangans')->onDelete('cascade');
        $table->date('tgl_maintenance');
        $table->string('jenis_perawatan'); // Cth: Perbaikan AC, pengecatan, pembersihan
        $table->enum('status', ['Proses', 'Selesai'])->default('Proses');
        $table->string('foto_sebelum')->nullable();
        $table->string('foto_sesudah')->nullable();
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_ruangans');
    }
};
