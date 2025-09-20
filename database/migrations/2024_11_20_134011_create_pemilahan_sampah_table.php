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
        Schema::create('pemilahan_sampah', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jenis_sampah_id'); 
            $table->string('kategori'); 
            $table->integer('jumlah_sampah');
            $table->date('tanggal');
            $table->timestamps(); 
            
            $table->foreign('jenis_sampah_id')->references('id')->on('jenis_sampah')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemilahan_sampah');
    }
};
