<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with(['pelanggan', 'detailPemesanans.paket'])
            ->latest()
            ->paginate(15);

        return view('admin.pesanan.index', compact('pemesanans'));
    }

    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['pelanggan', 'detailPemesanans.paket', 'pengiriman']);
        return view('admin.pesanan.show', compact('pemesanan'));
    }
    public function updateStatus(Request $request, Pemesanan $pemesanan)
    {
        $request->validate([
            'status_pesan' => ['required', 'in:Menunggu Konfirmasi,Sedang Diproses,Menunggu Kurir,Selesai,Dibatalkan']
        ]);

        $pemesanan->update(['status_pesan' => $request->status_pesan]);

        return back()->with('success', 'Status pesanan berhasil diupdate menjadi ' . $request->status_pesan);
    }
}
