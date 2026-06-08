@extends('layouts.admin')

@section('page-title', 'Kelola Pesanan')

@section('content')
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-2xl font-bold mb-4">📋 Kelola Pesanan</h2>
        <p class="text-gray-600">Halaman ini akan menampilkan semua pesanan customer.</p>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Customer</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Paket</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Total</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($pemesanans as $order)
                        <tr>
                            <td class="px-4 py-3 text-sm font-mono">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3 text-sm">{{ $order->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $order->detailPemesanans->first()?->paket->nama_paket ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm font-bold">Rp {{ number_format($order->jml_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">
                                    {{ $order->status_pesan }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button onclick="openStatusModal({{ $order->id }}, '{{ $order->status_pesan }}')"
                                        class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 transition">
                                        Ubah Status
                                    </button>
                                    <a href="{{ route('admin.pesanan.show', $order) }}"
                                        class="px-3 py-1 bg-orange-500 text-white rounded text-xs hover:bg-orange-600 transition">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pemesanans->links() }}
        </div>
    </div>

    <!-- Modal Update Status -->
    <div id="statusModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center">
        <div class="bg-white rounded-xl shadow-xl p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">📝 Ubah Status Pesanan</h3>

            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Status</label>
                    <select name="status_pesan" id="statusSelect" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                        <option value="Sedang Diproses">Sedang Diproses</option>
                        <option value="Menunggu Kurir">Menunggu Kurir</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Dibatalkan">Dibatalkan</option>
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeStatusModal()"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openStatusModal(orderId, currentStatus) {
            const form = document.getElementById('statusForm');
            const select = document.getElementById('statusSelect');
            const modal = document.getElementById('statusModal');

            form.action = `/admin/pesanan/${orderId}/status`;
            select.value = currentStatus;
            // ensure modal displays as flex when opened
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeStatusModal() {
            const modal = document.getElementById('statusModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('statusModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeStatusModal();
            }
        });
    </script>

@endsection
