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
        Schema::create('data_sementaras', function (Blueprint $table) {
            $table->id();
            $table->integer('data_siswa_id'); // ID siswa, foreign key ke tabel data_siswas
            $table->integer('saudara'); // Jumlah saudara kandung, angka bulat positif
            $table->integer('absensi'); // Jumlah hari absen, angka bulat positif
            $table->integer('tanggungan'); // Jumlah tanggungan, angka bulat positif
            $table->string('penghasilan'); // Penghasilan orang tua, disimpan sebagai string rentang
            $table->decimal('nilai', 5, 2); // Nilai rata-rata, desimal dengan 2 tempat (misalnya 85.50)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_sementaras');
    }
};
