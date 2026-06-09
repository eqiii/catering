<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik untuk Kurir
        $stats = [
            'tugas_aktif' => Pemesanan::where('status_pesan', 'Menunggu Kurir')->count(),
            'selesai_hari_ini' => Pemesanan::where('status_pesan', 'Selesai')
                ->whereDate('updated_at', today())->count(),
        ];

        // Ambil pesanan yang siap diantar
        $pengiriman = Pemesanan::with(['pelanggan', 'detailPemesanans.paket'])
            ->where('status_pesan', 'Menunggu Kurir')
            ->latest()
            ->get();

        // Ambil riwayat pengiriman selesai (5 terakhir)
        $riwayat = Pemesanan::with(['pelanggan', 'detailPemesanans.paket'])
            ->where('status_pesan', 'Selesai')
            ->latest()
            ->take(5)
            ->get();

        return view('kurir.dashboard', compact('stats', 'pengiriman', 'riwayat'));
    }

    public function updateStatus(Request $request, Pemesanan $pemesanan)
    {
        // Validasi sederhana
        if ($pemesanan->status_pesan !== 'Menunggu Kurir') {
            return back()->with('error', 'Pesanan tidak valid untuk diantar.');
        }

        // Update status jadi Selesai
        $pemesanan->update(['status_pesan' => 'Selesai']);

        return back()->with('success', 'Mantap! Pesanan berhasil diantar. 🎉');
    }
}
