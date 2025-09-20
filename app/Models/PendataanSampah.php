<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendataanSampah extends Model
{
    use HasFactory;

    protected $table = 'pendataan_sampah';

    protected $fillable = [
        'jenis_sampah_id',
        'kategori',
        'jumlah_sampah',
    ];

    /**
     * Relasi ke tabel jenis_sampah
     */
    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }
}
