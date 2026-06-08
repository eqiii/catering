@extends('layouts.admin')

@section('page-title', 'Detail Pesanan #' . str_pad($pemesanan->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Detail Pesanan</h2>
    <p class="text-gray-600">Halaman detail pesanan akan ditampilkan di sini.</p>

    <a href="{{ route('admin.pesanan.index') }}" class="mt-4 inline-block text-orange-600 hover:underline">← Kembali ke list</a>
</div>
@endsection
