<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {
            if (Schema::hasColumn('permohonan_bbms', 'jarak_tempuh')) {
                $table->dropColumn('jarak_tempuh');
            }
        });

        Schema::table('laporan_bbms', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_bbms', 'jarak_tempuh')) {
                $table->dropColumn('jarak_tempuh');
            }
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {
            $table->integer('jarak_tempuh')->nullable();
        });

        Schema::table('laporan_bbms', function (Blueprint $table) {
            $table->integer('jarak_tempuh')->nullable();
        });
    }
};
