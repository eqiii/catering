<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">📋 Riwayat Pesanan</h2>
                    <p class="text-gray-600 mt-1">Pantau status pesanan catering Anda</p>
                </div>
                <a href="{{ route('customer.dashboard') }}" class="px-5 py-2.5 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition text-sm font-medium shadow-md">
                    + Pesan Baru
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($pemesanans->count() > 0)
                <!-- Desktop View (Table) -->
                <div class="bg-white rounded-xl shadow overflow-hidden hidden md:block">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">ID Order</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Paket</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tgl Acara</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Total</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($pemesanans as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-mono font-medium">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 text-sm font-medium">
                                    {{ $order->detailPemesanans->first()?->paket->nama_paket ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $order->mc_jsa ? \Carbon\Carbon::parse($order->mc_jsa)->format('d M Y') : '-' }}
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
                                <td class="px-6 py-4">
                                    <a href="{{ route('customer.pesanan.show', $order) }}" class="text-orange-600 hover:text-orange-800 font-medium text-sm">
                                        Detail →
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile View (Cards) -->
                <div class="md:hidden space-y-4">
                    @foreach($pemesanans as $order)
                    <div class="bg-white rounded-xl shadow p-5">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <p class="text-xs text-gray-500">ID Order</p>
                                <p class="font-mono font-bold">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>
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
                        </div>

                        <div class="border-t pt-3 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Paket:</span>
                                <span class="font-medium">{{ $order->detailPemesanans->first()?->paket->nama_paket ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Tgl Acara:</span>
                                <span class="font-medium">{{ $order->mc_jsa ? \Carbon\Carbon::parse($order->mc_jsa)->format('d M Y') : '-' }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total:</span>
                                <span class="font-bold text-orange-600">Rp {{ number_format($order->jml_bayar, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <a href="{{ route('customer.pesanan.show', $order) }}" class="block mt-4 text-center py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium text-sm">
                            Lihat Detail
                        </a>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $pemesanans->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-xl shadow p-12 text-center">
                    <div class="text-7xl mb-4">🛒</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Pesanan</h3>
                    <p class="text-gray-600 mb-6">Yuk pesan catering favoritmu sekarang!</p>
                    <a href="{{ route('customer.dashboard') }}" class="inline-block px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium shadow-md">
                        Lihat Paket Catering
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
