<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kolaborasi extends Model
{
    use HasFactory;

    protected $table = 'kolaborasi';

    protected $fillable = [
        'nama_kolaborator',
        'email',
        'nama_acara',
        'status',
    ];
}
