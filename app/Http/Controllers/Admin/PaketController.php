<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::latest()->paginate(10);
        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_paket' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:Box,Prasmanan,Buffet'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah_pax' => ['required', 'integer', 'min:1'],
            'harga_paket' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'foto1' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto3' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Upload foto jika ada
        $foto1 = $request->hasFile('foto1') ? $request->file('foto1')->store('pakets', 'public') : null;
        $foto2 = $request->hasFile('foto2') ? $request->file('foto2')->store('pakets', 'public') : null;
        $foto3 = $request->hasFile('foto3') ? $request->file('foto3')->store('pakets', 'public') : null;

        // Simpan ke database
        Paket::create([
            'nama_paket' => $validated['nama_paket'],
            'jenis' => $validated['jenis'],
            'kategori' => $validated['kategori'],
            'jumlah_pax' => $validated['jumlah_pax'],
            'harga_paket' => $validated['harga_paket'],
            'deskripsi' => $validated['deskripsi'],
            'foto1' => $foto1,
            'foto2' => $foto2,
            'foto3' => $foto3,
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan!');
    }

    public function show(Paket $paket)
    {
        return view('admin.paket.show', compact('paket'));
    }

    public function edit(Paket $paket)
    {
        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $request, Paket $paket)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_paket' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:Box,Prasmanan,Buffet'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah_pax' => ['required', 'integer', 'min:1'],
            'harga_paket' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'foto1' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto3' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Upload foto baru jika ada, kalau tidak pakai yang lama
        $foto1 = $request->hasFile('foto1')
            ? $request->file('foto1')->store('pakets', 'public')
            : $paket->foto1;

        $foto2 = $request->hasFile('foto2')
            ? $request->file('foto2')->store('pakets', 'public')
            : $paket->foto2;

        $foto3 = $request->hasFile('foto3')
            ? $request->file('foto3')->store('pakets', 'public')
            : $paket->foto3;

        // Update database
        $paket->update([
            'nama_paket' => $validated['nama_paket'],
            'jenis' => $validated['jenis'],
            'kategori' => $validated['kategori'],
            'jumlah_pax' => $validated['jumlah_pax'],
            'harga_paket' => $validated['harga_paket'],
            'deskripsi' => $validated['deskripsi'],
            'foto1' => $foto1,
            'foto2' => $foto2,
            'foto3' => $foto3,
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil diupdate!');
    }

    public function destroy(Paket $paket)
    {
        // Hapus foto dari storage
        if ($paket->foto1) Storage::disk('public')->delete($paket->foto1);
        if ($paket->foto2) Storage::disk('public')->delete($paket->foto2);
        if ($paket->foto3) Storage::disk('public')->delete($paket->foto3);

        // Hapus dari database
        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil dihapus!');
    }
}
