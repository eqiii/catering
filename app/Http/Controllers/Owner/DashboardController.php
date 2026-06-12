<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Paket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Utama
        $stats = [
            'total_pendapatan' => Pemesanan::where('status_bayar', 'Sudah Bayar')
                ->where('status_pesan', 'Selesai')
                ->sum('jml_bayar'),

            'total_pesanan' => Pemesanan::count(),

            'total_pesanan_selesai' => Pemesanan::where('status_pesan', 'Selesai')->count(),

            'total_customer' => Pelanggan::count(),

            'total_paket' => Paket::count(),

            'pesanan_bulan_ini' => Pemesanan::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];

        // Pendapatan 7 hari terakhir
        $pendapatanHarian = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i)->format('Y-m-d');
            $pendapatan = Pemesanan::whereDate('created_at', $tanggal)
                ->where('status_bayar', 'Sudah Bayar')
                ->sum('jml_bayar');
            $pendapatanHarian[] = [
                'tanggal' => Carbon::parse($tanggal)->format('d M'),
                'pendapatan' => $pendapatan,
            ];
        }

        // Pesanan terbaru
        $pesananTerbaru = Pemesanan::with(['pelanggan', 'detailPemesanans.paket'])
            ->latest()
            ->take(10)
            ->get();

        // Paket terlaris
        $paketTerlaris = DB::table('detail_pemesanans')
            ->select('id_paket', DB::raw('count(*) as total_pesanan'))
            ->groupBy('id_paket')
            ->orderByDesc('total_pesanan')
            ->take(5)
            ->get();

        foreach ($paketTerlaris as $item) {
            $paket = Paket::find($item->id_paket);
            $item->nama_paket = $paket ? $paket->nama_paket : 'Unknown';
        }

        return view('owner.dashboard', compact(
            'stats',
            'pendapatanHarian',
            'pesananTerbaru',
            'paketTerlaris'
        ));
    }

    // ✅ METHOD BARU: Download Laporan PDF
    public function downloadLaporan(Request $request)
    {
        // Validasi tanggal
        $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;

        // Ambil data pesanan dalam rentang tanggal
        $pesanan = Pemesanan::with(['pelanggan', 'detailPemesanans.paket'])
            ->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung total
        $totalPendapatan = $pesanan->where('status_bayar', 'Sudah Bayar')->sum('jml_bayar');
        $totalPesanan = $pesanan->count();
        $totalPax = 0;

        foreach ($pesanan as $order) {
            foreach ($order->detailPemesanans as $detail) {
                $totalPax += $detail->paket->jumlah_pax;
            }
        }

        // Generate PDF
        $pdf = Pdf::loadView('owner.laporan-pdf', compact(
            'pesanan',
            'totalPendapatan',
            'totalPesanan',
            'totalPax',
            'tanggalMulai',
            'tanggalAkhir'
        ));

        // Set nama file
        $namaFile = 'Laporan_Keuangan_' . date('Y-m-d') . '_' . time() . '.pdf';

        // Download
        return $pdf->download($namaFile);
    }
}
