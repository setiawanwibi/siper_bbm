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
    Schema::create('laporan_bbms', function (Blueprint $table) {
        $table->id();

        $table->foreignId('id_permohonan')
            ->constrained('permohonan_bbms')
            ->cascadeOnDelete();

        $table->foreignId('id_admin')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->foreignId('id_driver')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->foreignId('id_kendaraan')
            ->constrained('kendaraans')
            ->cascadeOnDelete();

        $table->foreignId('id_jenis_bbm')
            ->constrained('jenis_bbms')
            ->cascadeOnDelete();

        $table->date('tanggal');
        $table->decimal('jumlah_liter', 8, 2);
        $table->decimal('harga_per_liter', 12, 2);
        $table->decimal('total_biaya', 14, 2);

        $table->text('keterangan_admin')->nullable();
        $table->text('catatan_driver')->nullable();
        $table->string('foto_driver')->nullable();

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_bbms');
    }
};
