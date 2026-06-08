<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\Pelanggan;


class DashboardController extends Controller
{
    public function index()
    {
        // Statistik untuk dashboard
        $stats = [
            'total_pesanan' => Pemesanan::count(),
            'total_pesanan_hari_ini' => Pemesanan::whereDate('created_at', today())->count(),
            'total_paket' => Paket::count(),
            'total_customer' => Pelanggan::count(),
            'total_revenue' => Pemesanan::where('status_pesan', '!=', 'Dibatalkan')->sum('jml_bayar'),
            'pesanan_menunggu' => Pemesanan::where('status_pesan', 'Menunggu Konfirmasi')->count(),
        ];

        // Pesanan terbaru (5 terakhir)
        $pesanan_terbaru = Pemesanan::with(['detailPemesanans.paket'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pesanan_terbaru'));
    }
}
