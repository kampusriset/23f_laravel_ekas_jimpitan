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
        Schema::table('rekap_jimpit_harian', function (Blueprint $table) {
            //
            $table->integer('total_uang')->nullable()->after('nominal');
            $table->integer('total_beras')->nullable()->after('total_uang');
            $table->integer('pengeluaran_uang')->nullable()->after('total_beras');
            $table->integer('pengeluaran_beras')->nullable()->after('pengeluaran_uang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekap_jimpit_harian', function (Blueprint $table) {
            //
            $table->dropColumn(['total_uang', 'total_beras', 'pengeluaran_uang', 'pengeluaran_beras']);

        });
    }
};
