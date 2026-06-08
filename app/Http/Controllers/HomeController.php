<?php

namespace App\Http\Controllers;

use App\Models\Paket;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua paket untuk ditampilkan di homepage
        $pakets = Paket::latest()->take(6)->get();

        return view('home.index', compact('pakets'));
    }
}
