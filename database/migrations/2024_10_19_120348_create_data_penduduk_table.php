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
        Schema::create('data_penduduk', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');  // Kolom tahun, menggunakan tipe data YEAR
            $table->integer('x1_laki_laki');  // Kolom jumlah penduduk laki-laki, integer
            $table->integer('x2_perempuan');  // Kolom jumlah penduduk perempuan, integer
            $table->integer('y_jumlah_penduduk');  // Kolom total jumlah penduduk, integer
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_penduduk');
    }
};