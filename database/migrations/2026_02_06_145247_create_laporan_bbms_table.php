<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_bbms', function (Blueprint $table) {
            $table->id();

            // =========================
            // RELASI FOREIGN KEY
            // =========================

            $table->foreignId('id_permohonan')
                ->references('id')
                ->on('permohonan_bbms')
                ->cascadeOnDelete();

            $table->foreignId('id_admin')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreignId('id_driver')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreignId('id_kendaraan')
                ->references('id')
                ->on('kendaraans')
                ->cascadeOnDelete();

            $table->foreignId('id_jenis_bbm')
                ->references('id')
                ->on('jenis_bbms')
                ->cascadeOnDelete();

            // =========================
            // DATA LAPORAN
            // =========================

            $table->date('tanggal');

            $table->decimal('jumlah_liter', 8, 2);
            $table->decimal('harga_per_liter', 12, 2);
            $table->decimal('total_biaya', 14, 2);

            $table->text('keterangan_admin')->nullable();

            // driver
            $table->text('catatan_driver')->nullable();
            $table->string('foto_driver')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_bbms');
    }
};
