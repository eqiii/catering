<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    use HasFactory;

    protected $table = 'pengirimans';

    protected $fillable = [
        'id_pesan',
        'tgl_kirim',
        'tgl_tiba',
        'status_kirim',
        'bukti_foto',
        'id_user',
    ];

    protected $casts = [
        'tgl_kirim' => 'date',
        'tgl_tiba' => 'date',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pesan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
