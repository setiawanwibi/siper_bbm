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
        Schema::table('permohonan_bbms', function (Blueprint $table) {

            $table->string('nama_driver')->nullable()->after('id_user');

            $table->string('no_polisi')->nullable()->after('id_kendaraan');

            $table->string('nama_jenis_bbm')->nullable()->after('id_jenis_bbm');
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
