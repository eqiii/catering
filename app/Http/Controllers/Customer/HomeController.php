<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Paket;

class HomeController extends Controller
{
    /**
     * Menampilkan dashboard customer
     */
    public function index()
    {
        // Ambil semua paket dari database
        $pakets = Paket::all();

        // Return view dashboard
        return view('customer.dashboard', compact('pakets'));
    }
}
