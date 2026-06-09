<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::where('email', Auth::user()->email)->first();

        $totalPesanan = 0;
        $pesananAktif = 0;
        $totalBelanja = 0;

        if ($pelanggan) {
            $totalPesanan = Pemesanan::where('id_pelanggan', $pelanggan->id)->count();

            $pesananAktif = Pemesanan::where('id_pelanggan', $pelanggan->id)
                ->whereIn('status_pesan', ['Menunggu Konfirmasi', 'Sedang Diproses', 'Menunggu Kurir'])
                ->count();

            $totalBelanja = Pemesanan::where('id_pelanggan', $pelanggan->id)
                ->where('status_bayar', 'Sudah Bayar')
                ->sum('jml_bayar');
        }

        $pakets = Paket::latest()->get();

        return view('customer.dashboard', compact(
            'totalPesanan',
            'pesananAktif',
            'totalBelanja',
            'pakets'
        ));
    }
}
