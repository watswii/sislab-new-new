<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengembalian_barangs', function (Blueprint $table) {
            $table->foreignId('peminjaman_id')->nullable()->after('id')->constrained('peminjamans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('pengembalian_barangs', function (Blueprint $table) {
            $table->dropForeign(['peminjaman_id']);
            $table->dropColumn('peminjaman_id');
        });
    }
};