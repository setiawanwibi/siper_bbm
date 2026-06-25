<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {

            $table->string('nama_driver')->nullable();
            $table->string('no_polisi')->nullable();
            $table->string('nama_jenis_bbm')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {

            $table->dropColumn([
                'nama_driver',
                'no_polisi',
                'nama_jenis_bbm'
            ]);

        });
    }
};