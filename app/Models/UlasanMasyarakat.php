<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UlasanMasyarakat extends Model
{
    use HasFactory;

    protected $table = 'ulasan_masyarakat';

    protected $fillable = [
        'asal',
        'rating',
        'ulasan',
    ];
}
