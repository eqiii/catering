<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanans';

    protected $fillable = [
        'id_pelanggan',
        'jml_bayar',
        'mc_jsa',
        'tgl_pesan',
        'status_pesan',
        'total_pajak',
        'bukti_bayar',       // ✅ Tambah ini
        'status_bayar',      // ✅ Tambah ini
    ];

    protected $casts = [
        'tgl_pesan' => 'datetime',
        'mc_jsa' => 'date',
    ];

    // ✅ TAMBAHKAN METHOD INI
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function detailPemesanans()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_pemesanan');
    }

    public function pengiriman()
    {
        return $this->hasOne(Pengiriman::class, 'id_pesan');
    }
}
