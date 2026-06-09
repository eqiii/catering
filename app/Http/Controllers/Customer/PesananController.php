<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    /**
     * Tampilkan form pemesanan
     */
    public function create(Paket $paket)
    {
        // Pastikan customer hanya bisa pesan paket yang tersedia
        return view('customer.pesanan.create', compact('paket'));
    }

    /**
     * Proses penyimpanan pesanan
     */
    public function store(Request $request, Paket $paket)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'tanggal_acara' => ['required', 'date', 'after:today'],
            'alamat_pengiriman' => ['required', 'string', 'max:500'],
            'jumlah_pax' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'metode_pembayaran' => ['required', 'in:transfer, cod'],
        ]);

        // 2. Hitung total harga
        $subtotal = $paket->harga_paket * $validated['jumlah_pax'];
        $pajak = $subtotal * 0.1; // Pajak 10%
        $total_bayar = $subtotal + $pajak;

        // 3. Cari data pelanggan berdasarkan email user yang login
        $pelanggan = Pelanggan::where('email', Auth::user()->email)->first();

        if (!$pelanggan) {
            return back()->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi admin.');
        }

        // 4. Simpan ke database dengan transaction
        DB::transaction(function () use ($pelanggan, $paket, $subtotal, $pajak, $total_bayar, $validated, $request) {
            // a. Buat record di tabel pemesanans
            $pemesanan = Pemesanan::create([
                'id_pelanggan' => $pelanggan->id,
                'alamat_pengiriman' => $validated['alamat_pengiriman'], // ✅ TAMBAH INI
                'jml_bayar' => $total_bayar,
                'mc_jsa' => $request->tanggal_acara,
                'tgl_pesan' => now(),
                'status_pesan' => 'Menunggu Konfirmasi',
                'total_pajak' => $pajak,
            ]);

            // b. Buat record di tabel detail_pemesanans
            DetailPemesanan::create([
                'id_pemesanan' => $pemesanan->id,
                'id_paket' => $paket->id,
                'subtotal' => $subtotal,
            ]);
        });

        // 5. Redirect ke halaman sukses
        return redirect()->route('customer.pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat! Menunggu konfirmasi admin.');
    }

    /**
     * List semua pesanan customer
     */
    public function index()
    {
        $pemesanans = Pemesanan::with(['detailPemesanans.paket', 'pengiriman'])
            ->whereHas('pelanggan', function ($q) {
                $q->where('id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('customer.pesanan.index', compact('pemesanans'));
    }

    /**
     * Detail satu pesanan + tracking
     */
    public function show(Pemesanan $pemesanan)
    {
        // Security: Pastikan customer hanya bisa lihat pesannya sendiri
        if ($pemesanan->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        $pemesanan->load(['detailPemesanans.paket', 'pengiriman']);

        return view('customer.pesanan.show', compact('pemesanan'));
    }
}
