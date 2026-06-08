<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">🛒 Konfirmasi Pesanan</h2>
                <p class="text-gray-600 mt-2">Lengkapi data pemesanan di bawah ini</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

                <!-- Info Paket (Read Only) -->
                <div class="bg-gradient-to-r from-orange-500 to-red-500 p-6 text-white">
                    <div class="flex gap-4">
                        <div
                            class="w-24 h-24 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                            @if ($paket->foto1 && file_exists(public_path('storage/' . $paket->foto1)))
                                <img src="{{ asset('storage/' . $paket->foto1) }}" alt="{{ $paket->nama_paket }}"
                                    class="w-full h-full object-cover">
                            @else
                                <!-- Fallback Icon -->
                                <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">{{ $paket->nama_paket }}</h3>
                            <p class="text-orange-100 text-sm mt-1">{{ $paket->deskripsi }}</p>
                            <div class="mt-3 flex items-center gap-4 text-sm">
                                <span class="bg-white/20 px-3 py-1 rounded-full">{{ $paket->jenis }}</span>
                                <span class="bg-white/20 px-3 py-1 rounded-full">{{ $paket->jumlah_pax }} Pax</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Pemesanan -->
                <form method="POST" action="{{ route('customer.paket.pesan.store', $paket) }}" class="p-6 space-y-6">
                    @csrf

                    <!-- Tanggal Acara -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">📅 Tanggal Acara *</label>
                        <input type="date" name="tanggal_acara" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        <p class="text-xs text-gray-500 mt-1">Minimal H+1 dari hari ini</p>
                        @error('tanggal_acara')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Jumlah Pax -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">👥 Jumlah Pax *</label>
                        <input type="number" name="jumlah_pax" required min="1" value="1"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        <p class="text-xs text-gray-500 mt-1">Harga: Rp
                            {{ number_format($paket->harga_paket, 0, ',', '.') }} /pax</p>
                        @error('jumlah_pax')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Alamat Pengiriman -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">📍 Alamat Pengiriman *</label>
                        <textarea name="alamat_pengiriman" required rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                            placeholder="Nama jalan, nomor, RT/RW, kelurahan, kecamatan, kota">{{ old('alamat_pengiriman') }}</textarea>
                        @error('alamat_pengiriman')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">💳 Metode Pembayaran *</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="transfer" class="peer sr-only"
                                    checked>
                                <div
                                    class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-orange-500 peer-checked:bg-orange-50 hover:bg-gray-50 transition">
                                    <div class="text-center">
                                        <span class="text-2xl">🏦</span>
                                        <p class="font-medium mt-2">Transfer Bank</p>
                                        <p class="text-xs text-gray-500">BCA, Mandiri, BRI</p>
                                    </div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="cod" class="peer sr-only">
                                <div
                                    class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-orange-500 peer-checked:bg-orange-50 hover:bg-gray-50 transition">
                                    <div class="text-center">
                                        <span class="text-2xl">💵</span>
                                        <p class="font-medium mt-2">COD / Cash</p>
                                        <p class="text-xs text-gray-500">Bayar saat terima</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @error('metode_pembayaran')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Catatan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">📝 Catatan Tambahan
                            (Opsional)</label>
                        <textarea name="catatan" rows="2"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                            placeholder="Contoh: Tidak pakai cabe, alergi seafood, dll">{{ old('catatan') }}</textarea>
                    </div>

                    <!-- Ringkasan Harga -->
                    <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium" id="subtotal">Rp
                                {{ number_format($paket->harga_paket, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Pajak (10%)</span>
                            <span class="font-medium" id="pajak">Rp
                                {{ number_format($paket->harga_paket * 0.1, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between font-bold text-lg">
                            <span>Total Bayar</span>
                            <span class="text-orange-600" id="total">Rp
                                {{ number_format($paket->harga_paket * 1.1, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="flex gap-4 pt-4">
                        <a href="{{ route('customer.dashboard') }}"
                            class="flex-1 px-6 py-3 border border-gray-300 rounded-lg text-center font-medium text-gray-700 hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-orange-500 text-white rounded-lg font-bold hover:bg-orange-600 transition shadow-lg">
                            ✅ Pesan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Hitung Harga Dinamis -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hargaPaket = {{ $paket->harga_paket }};
            const inputPax = document.querySelector('input[name="jumlah_pax"]');

            function hitungTotal() {
                const pax = parseInt(inputPax.value) || 1;
                const subtotal = hargaPaket * pax;
                const pajak = subtotal * 0.1;
                const total = subtotal + pajak;

                document.getElementById('subtotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(
                    subtotal);
                document.getElementById('pajak').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(pajak);
                document.getElementById('total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            }

            inputPax.addEventListener('input', hitungTotal);
        });
    </script>
</x-app-layout>
