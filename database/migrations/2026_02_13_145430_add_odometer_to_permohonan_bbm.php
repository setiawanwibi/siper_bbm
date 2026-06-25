<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {
            $table->integer('odometer')->nullable()->after('jumlah_liter');
            $table->integer('jarak_tempuh')->nullable()->after('odometer');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_bbms', function (Blueprint $table) {
            $table->dropColumn(['odometer','jarak_tempuh']);
        });
    }
};
