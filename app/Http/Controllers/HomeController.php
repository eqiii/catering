<?php

namespace App\Http\Controllers;


class HomeController extends Controller
{
    /**
     * Menampilkan halaman homepage (landing page)
     */
    public function index()
    {
        // Return view yang sudah kita pindahkan ke folder home/index.blade.php
        return view('home.index');
    }
}
