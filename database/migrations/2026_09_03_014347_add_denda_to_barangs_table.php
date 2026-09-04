<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->decimal('denda_ringan', 12, 2)->default(0)->nullable()->after('merk');
            $table->decimal('denda_berat', 12, 2)->default(0)->nullable()->after('denda_ringan');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['denda_ringan', 'denda_berat']);
        });
    }
};