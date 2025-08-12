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
        Schema::create('plot_jimpit', function (Blueprint $table) {
            $table->id('id_plot');
            $table->unsignedBigInteger('petugas_id');
            $table->string('nama_hari'); // Senin, Selasa, dst
            $table->enum('is_active', ['0', '1'])->default('1');
            $table->enum('is_leader', ['0', '1'])->default('0');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('petugas_id')->references('id_petugas')->on('petugas')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plot_jimpit');
    }
};
