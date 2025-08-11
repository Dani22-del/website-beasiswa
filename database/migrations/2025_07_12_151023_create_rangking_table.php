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
        Schema::create('rangking', function (Blueprint $table) {
            $table->bigIncrements('id_ranking');
            $table->integer('siswa_id'); 
            $table->integer('kriteria_id');
            $table->double('nilai_rangking', 8, 2)->default(0);
            $table->double('nilai_normalisasi', 8, 2)->default(0);
            $table->double('bobot_normalisasi', 8, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rangking');
    }
};
