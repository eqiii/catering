<?php

namespace App\Http\Controllers;

use App\Models\Paket;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 6 paket terbaru untuk homepage
        $pakets = Paket::latest()->take(6)->get();

        return view('home.index', compact('pakets'));
    }
}
