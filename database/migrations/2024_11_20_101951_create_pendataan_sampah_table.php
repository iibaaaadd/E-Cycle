<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendataanSampahTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendataan_sampah', function (Blueprint $table) {
            $table->id(); 
            $table->unsignedBigInteger('jenis_sampah_id'); 
            $table->string('kategori'); 
            $table->integer('jumlah_sampah'); 
            $table->timestamps(); 

            $table->foreign('jenis_sampah_id')->references('id')->on('jenis_sampah')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pendataan_sampah');
    }
}
