<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemilahanSampah extends Model
{
    use HasFactory;

    protected $table = 'pemilahan_sampah';

    protected $fillable = [
        'jenis_sampah_id',
        'kategori',
        'jumlah_sampah',
        'tanggal',
    ];

    /**
     * Define the relationship with the JenisSampah model
     */
    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }
}
