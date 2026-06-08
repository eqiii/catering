<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pemesanans';

    // ✅ TAMBAHKAN KOLOM INI
    protected $fillable = [
        'id_pemesanan',
        'id_paket',
        'subtotal',
    ];

    // Relasi ke tabel pemesanans
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan');
    }

    // Relasi ke tabel pakets
    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket');
    }
}
