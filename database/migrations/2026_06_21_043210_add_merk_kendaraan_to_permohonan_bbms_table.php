<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {
            $table->string('merk_kendaraan')
                ->nullable()
                ->after('no_polisi');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {
            $table->dropColumn('merk_kendaraan');
        });
    }
};