<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;

class CustomerController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::latest()->paginate(15);
        return view('admin.customer.index', compact('pelanggans'));
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load(['pemesanans.detailPemesanans.paket']);
        return view('admin.customer.show', compact('pelanggan'));
    }
}
