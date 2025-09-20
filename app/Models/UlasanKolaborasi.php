<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UlasanKolaborasi extends Model
{
    use HasFactory;

    protected $table = 'ulasan_kolaborasi'; // Nama tabel

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'asal',
        'rating',
        'ulasan',
        'kritik_saran',
        'nilai_kolab',
        'nilai_interak',
        'nilai_acara',
    ];
}
