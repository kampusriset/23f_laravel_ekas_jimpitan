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
            $table->integer('beras')->nullable()->after('nominal');
            $table->integer('uang')->nullable()->after('beras');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekap_jimpit_harian', function (Blueprint $table) {
            //
            $table->dropColumn(['beras', 'uang']);
        });
    }
};
