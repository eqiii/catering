@extends('layouts.owner')

@section('page-title', 'Dashboard Owner')

@section('content')
<div class="space-y-6">

    <div class="bg-gradient-to-r from-purple-700 to-pink-600 rounded-2xl p-6 text-white shadow-lg">
        <h2 class="text-2xl font-bold">👑 Halo, {{ auth()->user()->name }}!</h2>
        <p class="mt-2 text-purple-100">Berikut ringkasan performa bisnis catering Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <p class="text-sm text-gray-500 font-medium">Total Pendapatan</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['total_pendapatan'] ?? 0, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Dari pesanan selesai</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 font-medium">Total Pesanan</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_pesanan'] ?? 0 }}</p>
            <p class="text-xs text-gray-400 mt-1">Semua waktu</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
            <p class="text-sm text-gray-500 font-medium">Pesanan Selesai</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_pesanan_selesai'] ?? 0 }}</p>
            <p class="text-xs text-gray-400 mt-1">Berhasil diantar</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500 font-medium">Total Customer</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_customer'] ?? 0 }}</p>
            <p class="text-xs text-gray-400 mt-1">Terdaftar</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">📈 Pendapatan 7 Hari Terakhir</h3>
        <div class="space-y-3">
            @foreach($pendapatanHarian ?? [] as $hari)
                <div class="flex items-center gap-4">
                    <div class="w-20 text-sm text-gray-600 font-medium">{{ $hari['tanggal'] }}</div>
                    <div class="flex-1 bg-gray-200 rounded-full h-8 overflow-hidden">
                        @php
                            $maxPendapatan = max(array_column($pendapatanHarian ?? [], 'pendapatan'));
                            $width = $maxPendapatan > 0 ? ($hari['pendapatan'] / $maxPendapatan) * 100 : 0;
                        @endphp
                        <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-full flex items-center justify-end pr-3 text-white text-xs font-bold" style="width: {{ $width }}%">
                            @if($hari['pendapatan'] > 0)
                                Rp {{ number_format($hari['pendapatan'], 0, ',', '.') }}
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">📄 Download Laporan Keuangan</h3>
        <p class="text-sm text-gray-600 mb-4">Pilih rentang tanggal untuk generate laporan PDF</p>

        <form action="{{ route('owner.download-laporan') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" required
                       value="{{ request('tanggal_mulai', now()->subDays(30)->format('Y-m-d')) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>

            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" required
                       value="{{ request('tanggal_akhir', now()->format('Y-m-d')) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>

            <button type="submit"
                    class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Download PDF
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-bold text-gray-900">📋 Pesanan Terbaru</h3>
            </div>
            <div class="divide-y">
                @forelse($pesananTerbaru ?? [] as $order)
                   @php /** @var \App\Models\Pemesanan $order */ @endphp
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-mono text-sm text-gray-600">#{{ sprintf('%06d', data_get($order, 'id', 0)) }}</p>
                                <p class="font-medium text-gray-900">{{ data_get($order, 'pelanggan.nama_pelanggan', 'Customer') }}</p>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded
                                {{ $order->status_pesan === 'Selesai' ? 'bg-green-100 text-green-800' :
                                   ($order->status_pesan === 'Menunggu Konfirmasi' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                {{ $order->status_pesan }}
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $order->detailPemesanans->first()?->paket->nama_paket ?? '-' }}</span>
                            <span class="font-bold text-purple-600">Rp {{ number_format($order->jml_bayar, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">Belum ada pesanan.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-bold text-gray-900">🏆 Paket Terlaris</h3>
            </div>
            <div class="divide-y">
                @forelse($paketTerlaris ?? [] as $index => $paket)
                    @php /** @var \App\Models\Paket $paket */ @endphp
                    <div class="p-4 flex items-center gap-4">
                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center font-bold text-yellow-700">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $paket->nama_paket }}</p>
                            <p class="text-sm text-gray-500">{{ $paket->total_pesanan }}x dipesan</p>
                        </div>
                        <div class="text-right">
                            <span class="text-yellow-500 text-xl">
                                @if($index === 0) 🥇
                                @elseif($index === 1) 🥈
                                @elseif($index === 2) 🥉
                                @endif
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">Belum ada data penjualan.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
