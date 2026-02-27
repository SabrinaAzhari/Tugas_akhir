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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('siswa_id')->nullable();
            $table->decimal('nilai_akademik', 5, 2);
            $table->decimal('prestasi_akademik', 5, 2);
            $table->decimal('prestasi_non_akademik', 5, 2);
            $table->decimal('ekstrakurikuler', 5, 2);
            $table->decimal('organisasi', 5, 2);
            $table->decimal('absensi', 5, 2);
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
    
};

