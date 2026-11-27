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
        Schema::create('pelatih', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('kelompok_usia_id')->nullable()->constrained('kelompok_usia')->nullOnDelete();
            $table->string('posisi', 100)->nullable();
            $table->string('lisensi', 100)->nullable();
            $table->year('tahun_mulai')->nullable();
            $table->timestamps();
            
            $table->index('kelompok_usia_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelatih');
    }
};
