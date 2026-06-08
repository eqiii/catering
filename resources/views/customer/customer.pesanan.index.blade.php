<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-gray-900">📋 Riwayat Pesanan</h2>
                <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition text-sm font-medium">
                    + Pesan Baru
                </a>
            </div>

            @if($pemesanans->count() > 0)
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">ID Order</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Paket</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tanggal Acara</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Total</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($pemesanans as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-mono">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $order->detailPemesanans->first()?->paket->nama_paket ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $order->mc_jsa?->format('d M Y') }}</td>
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

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $pemesanans->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow p-12 text-center">
                    <span class="text-6xl mb-4 block">🛒</span>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Pesanan</h3>
                    <p class="text-gray-600 mb-6">Yuk pesan catering favoritmu sekarang!</p>
                    <a href="{{ route('customer.dashboard') }}" class="px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium">
                        Lihat Paket Catering
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
