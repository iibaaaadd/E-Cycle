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
        Schema::create('ulasan_kolaborasi', function (Blueprint $table) {
            $table->id();
            $table->string('asal');
            $table->float('rating'); // Menyimpan nilai rating (contoh: angka desimal)
            $table->text('ulasan'); // Menyimpan teks ulasan
            $table->text('kritik_saran'); // Menyimpan kritik dan saran dalam teks
            $table->float('nilai_kolab'); // Menyimpan nilai kolaborasi
            $table->float('nilai_interak'); // Menyimpan nilai interaksi
            $table->float('nilai_acara'); // Menyimpan nilai acara
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasan_kolaborasi');
    }
};
