<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {
            $table->integer('odometer')->nullable();
            $table->integer('jarak_tempuh')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {
            $table->dropColumn(['odometer','jarak_tempuh']);
        });
    }
};
