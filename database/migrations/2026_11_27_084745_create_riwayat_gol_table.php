<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_gol', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->string('nama_event');
            $table->string('kategori', 50)->nullable();
            $table->integer('jumlah_gol')->default(0);
            $table->date('tanggal')->nullable();
            $table->timestamps();

            $table->index('siswa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_gol');
    }
};