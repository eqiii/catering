@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl p-6 text-white shadow-lg">
        <h2 class="text-2xl font-bold">👋 Halo, {{ auth()->user()->name }}!</h2>
        <p class="mt-2 text-orange-100">Selamat datang di panel admin CateringKu. Berikut ringkasan hari ini.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Pesanan -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pesanan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_pesanan'] }}</p>
                    <p class="text-xs text-green-600 mt-2">↑ {{ $stats['total_pesanan_hari_ini'] }} hari ini</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Paket -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Paket</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_paket'] }}</p>
                    <p class="text-xs text-gray-500 mt-2">Menu tersedia</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Customer -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Customer</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_customer'] }}</p>
                    <p class="text-xs text-gray-500 mt-2">Terdaftar</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-2">Semua pesanan</p>
                </div>
                <div class="bg-orange-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Pesanan Menunggu -->
    @if($stats['pesanan_menunggu'] > 0)
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <div>
                    <p class="font-semibold text-yellow-800">Ada {{ $stats['pesanan_menunggu'] }} pesanan menunggu konfirmasi!</p>
                    <a href="{{ route('admin.pesanan.index') }}" class="text-sm text-yellow-700 hover:underline">Lihat pesanan →</a>
                </div>
            </div>
        </div>
    @endif

    <!-- Pesanan Terbaru -->
    <div class="bg-white rounded-xl shadow">
        <div class="p-6 border-b flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">📋 Pesanan Terbaru</h3>
            <a href="{{ route('admin.pesanan.index') }}" class="text-sm text-orange-600 hover:text-orange-800 font-medium">Lihat Semua →</a>
        </div>

        @if($pesanan_terbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Paket</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($pesanan_terbaru as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-mono">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4 text-sm">
                                {{ $order->pelanggan->nama_pelanggan ?? 'Unknown' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                {{ $order->detailPemesanans->first()?->paket->nama_paket ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-orange-600">
                                Rp {{ number_format($order->jml_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColor = [
                                        'Menunggu Konfirmasi' => 'bg-yellow-100 text-yellow-800',
                                        'Sedang Diproses' => 'bg-blue-100 text-blue-800',
                                        'Menunggu Kurir' => 'bg-purple-100 text-purple-800',
                                        'Selesai' => 'bg-green-100 text-green-800',
                                        'Dibatalkan' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$order->status_pesan] ?? 'bg-gray-100' }}">
                                    {{ $order->status_pesan }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <p class="text-gray-500">Belum ada pesanan masuk.</p>
            </div>
        @endif
    </div>

</div>
@endsection
