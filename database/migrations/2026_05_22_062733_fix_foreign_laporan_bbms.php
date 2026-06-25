<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {

            $table->dropForeign(['id_driver']);
            $table->dropForeign(['id_admin']);
            $table->dropForeign(['id_jenis_bbm']);

            $table->unsignedBigInteger('id_driver')->nullable()->change();
            $table->unsignedBigInteger('id_admin')->nullable()->change();
            $table->unsignedBigInteger('id_jenis_bbm')->nullable()->change();

            $table->foreign('id_driver')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('id_admin')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('id_jenis_bbm')
                ->references('id')
                ->on('jenis_bbms')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_bbms', function (Blueprint $table) {

            $table->dropForeign(['id_driver']);
            $table->dropForeign(['id_admin']);
            $table->dropForeign(['id_jenis_bbm']);

            $table->unsignedBigInteger('id_driver')->nullable(false)->change();
            $table->unsignedBigInteger('id_admin')->nullable(false)->change();
            $table->unsignedBigInteger('id_jenis_bbm')->nullable(false)->change();

            $table->foreign('id_driver')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_admin')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_jenis_bbm')
                ->references('id')
                ->on('jenis_bbms')
                ->cascadeOnDelete();
        });
    }
};