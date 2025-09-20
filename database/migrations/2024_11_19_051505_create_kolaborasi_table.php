<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKolaborasiTable extends Migration
{
    public function up(): void
    {
        Schema::create('kolaborasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kolaborator');
            $table->string('email');
            $table->string('nama_acara');
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kolaborasi');
    }
}
