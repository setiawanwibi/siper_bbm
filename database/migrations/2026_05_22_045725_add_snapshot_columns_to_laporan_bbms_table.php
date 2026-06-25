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
        Schema::table('laporan_bbms', function (Blueprint $table) {

            $table->string('nama_driver')->nullable();
            $table->string('nama_admin')->nullable();
            $table->string('nama_jenis_bbm')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {

            $table->dropColumn([
                'nama_driver',
                'nama_admin',
                'nama_jenis_bbm'
            ]);

        });
    }
};
