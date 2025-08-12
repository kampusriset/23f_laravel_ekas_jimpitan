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
        Schema::create('rekap_jimpit_harian', function (Blueprint $table) {
            $table->id('id_rekap');
            $table->unsignedBigInteger('petugas_id');
            $table->dateTime('tanggal_rekap');
            $table->integer('nominal');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('petugas_id')->references('id_petugas')->on('petugas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_jimpit_harian');
    }
};
