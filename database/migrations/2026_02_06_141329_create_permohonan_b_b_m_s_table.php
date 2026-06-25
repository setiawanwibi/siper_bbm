<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_bbms', function (Blueprint $table) {
            $table->id('id_permohonan'); 

            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_kendaraan')->constrained('kendaraans')->cascadeOnDelete();
            $table->foreignId('id_jenis_bbm')->constrained('jenis_bbms')->cascadeOnDelete();

            $table->date('tanggal_permohonan');
            $table->decimal('jumlah_liter',8,2);

            $table->string('foto_sisa_bbm')->nullable();

            $table->enum('status',['Pending','Disetujui','Ditolak'])
                ->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_bbms');
    }
};
