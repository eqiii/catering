@extends('layouts.kurir')

@section('page-title', 'Dashboard Kurir')

@section('content')
<div class="space-y-6">

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-cyan-500 rounded-2xl p-6 text-white shadow-lg">
        <h2 class="text-2xl font-bold"> Halo, {{ auth()->user()->name }}!</h2>
        <p class="mt-2 text-blue-100">Siap mengantar pesanan hari ini? Semangat!</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 font-medium">Tugas Menunggu</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['tugas_aktif'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Pesanan siap diantar</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <p class="text-sm text-gray-500 font-medium">Selesai Hari Ini</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['selesai_hari_ini'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Kerja bagus! 🎉</p>
        </div>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- List Pengiriman Aktif -->
    <div class="bg-white rounded-xl shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900">📦 Tugas Pengiriman</h3>
            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                {{ $pengiriman->count() }} Antrian
            </span>
        </div>

        @if($pengiriman->count() > 0)
            <div class="divide-y">
                @foreach($pengiriman as $order)
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs text-gray-500 font-mono">Order ID</p>
                            <p class="font-bold text-lg">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-bold">
                             MENUNGGU KURIR
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 bg-gray-50 p-4 rounded-lg">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">👤 Penerima</p>
                            <p class="font-bold text-gray-900">{{ $order->pelanggan->nama_pelanggan ?? 'Customer' }}</p>
                            <p class="text-sm text-gray-600"> {{ $order->pelanggan->telepon ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">📍 Alamat Pengiriman</p>
                            <p class="font-medium text-gray-900">{{ $order->alamat_pengiriman ?? 'Alamat tidak tersedia' }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-2">🍽️ Paket yang diantar:</p>
                        @foreach($order->detailPemesanans as $detail)
                            <div class="flex justify-between text-sm border-b pb-2 mb-2 last:border-0">
                                <span class="font-medium">{{ $detail->paket->nama_paket }}</span>
                                <span class="text-gray-600">{{ $detail->paket->jumlah_pax }} Pax</span>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('kurir.update-status', $order) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PATCH')
                        <button type="submit" onclick="return confirm('Yakin pesanan ini sudah sampai di tangan customer?')"
                                class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-bold shadow-md flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Tandai Sudah Diantar (Selesai)
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        @else
            <div class="p-12 text-center">
                <div class="text-6xl mb-4">☕</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tidak Ada Tugas</h3>
                <p class="text-gray-500">Belum ada pesanan yang siap diantar. Santai dulu bro!</p>
            </div>
        @endif
    </div>

    <!-- Riwayat Singkat -->
    @if($riwayat->count() > 0)
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">🕒 Riwayat Pengiriman Terakhir</h3>
            <div class="space-y-3">
                @foreach($riwayat as $r)
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <div>
                            <span class="font-mono text-sm text-gray-600">#{{ str_pad($r->id, 6, '0', STR_PAD_LEFT) }}</span>
                            <span class="ml-2 font-medium">{{ $r->pelanggan->nama_pelanggan ?? 'Customer' }}</span>
                        </div>
                        <span class="text-xs text-green-600 font-bold bg-green-100 px-2 py-1 rounded">SELESAI</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
