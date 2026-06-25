<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {

            $table->unsignedBigInteger('id_kendaraan')
                ->nullable()
                ->change();

            $table->foreign('id_kendaraan')
                ->references('id')
                ->on('kendaraans')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {

            $table->dropForeign(['id_kendaraan']);

            $table->unsignedBigInteger('id_kendaraan')
                ->nullable(false)
                ->change();

            $table->foreign('id_kendaraan')
                ->references('id')
                ->on('kendaraans')
                ->cascadeOnDelete();
        });
    }
};