<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {
            $table->decimal('harga_per_liter', 12, 2)
                  ->after('jumlah_liter');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {
            $table->dropColumn('harga_per_liter');
        });
    }
};