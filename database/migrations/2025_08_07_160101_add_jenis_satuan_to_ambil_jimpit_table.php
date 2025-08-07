<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ambil_jimpit', function (Blueprint $table) {
            //
            $table->enum('jenis_satuan', ['beras', 'uang'])->after('nominal')->default('beras');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ambil_jimpit', function (Blueprint $table) {
            //
            $table->dropColumn('jenis_satuan');
        });
    }
};
