<x-app-layout>
    <!-- Hero Section dengan Gambar Background -->
    <section class="relative bg-gradient-to-br from-orange-50 to-red-50 min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="space-y-8">
                    <div class="inline-block bg-orange-100 text-orange-600 px-4 py-2 rounded-full text-sm font-semibold">
                        🍽️ Catering Terpercaya #1
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
                        Nikmati Makanan <span class="text-orange-500">Lezat</span> untuk Acara Spesial Anda
                    </h1>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        Kami menyediakan berbagai paket catering dengan bahan segar, rasa autentik, dan pelayanan terbaik untuk memenuhi kebutuhan kuliner Anda.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#paket" class="px-8 py-4 bg-orange-500 text-white rounded-full font-semibold hover:bg-orange-600 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Pesan Sekarang
                        </a>
                        <a href="#about" class="px-8 py-4 bg-white text-orange-500 border-2 border-orange-500 rounded-full font-semibold hover:bg-orange-50 transition">
                            Pelajari Lebih
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-8">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gray-900">10K+</div>
                            <div class="text-sm text-gray-600">Pelanggan</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gray-900">500+</div>
                            <div class="text-sm text-gray-600">Acara</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gray-900">15+</div>
                            <div class="text-sm text-gray-600">Tahun</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-orange-400 to-red-400 rounded-full blur-3xl opacity-20"></div>
                    <img src="https://images.unsplash.com/photo-1555244162-803834f70033?w=800&h=600&fit=crop"
                         alt="Catering Food"
                         class="relative rounded-3xl shadow-2xl transform hover:scale-105 transition duration-500">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Kenapa Memilih Kami?</h2>
                <p class="text-xl text-gray-600">Alasan mengapa catering kami menjadi pilihan terbaik</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-8 bg-gradient-to-br from-orange-50 to-white rounded-2xl hover:shadow-xl transition text-center group">
                    <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition">
                        <svg class="w-10 h-10 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Bahan Segar</h3>
                    <p class="text-gray-600">Kami hanya menggunakan bahan-bahan segar dan berkualitas tinggi untuk setiap hidangan.</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 bg-gradient-to-br from-red-50 to-white rounded-2xl hover:shadow-xl transition text-center group">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition">
                        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Tepat Waktu</h3>
                    <p class="text-gray-600">Pengiriman tepat waktu sesuai jadwal yang telah ditentukan untuk acara Anda.</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 bg-gradient-to-br from-yellow-50 to-white rounded-2xl hover:shadow-xl transition text-center group">
                    <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition">
                        <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Harga Terjangkau</h3>
                    <p class="text-gray-600">Paket catering dengan harga kompetitif tanpa mengurangi kualitas rasa.</p>
                </div>
            </div>
        </div>
    </section>

   <!-- Paket Section -->
<section id="paket" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Paket Catering Kami</h2>
            <p class="text-xl text-gray-600">Pilih paket yang sesuai dengan kebutuhan acara Anda</p>
        </div>

        @if($pakets->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($pakets as $paket)
                    <!-- Paket Card -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                        <div class="relative">
                            @if($paket->foto1)
                                <img src="{{ asset('storage/' . $paket->foto1) }}"
                                     alt="{{ $paket->nama_paket }}"
                                     class="w-full h-56 object-cover">
                            @else
                                <div class="w-full h-56 bg-gradient-to-br from-orange-100 to-red-100 flex items-center justify-center">
                                    <svg class="w-20 h-20 text-orange-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif

                            <!-- Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    Tersedia
                                </span>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                    {{ $paket->jenis }}
                                </span>
                                <span class="text-gray-500 text-sm">• {{ $paket->jumlah_pax }} Pax</span>
                            </div>

                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $paket->nama_paket }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($paket->deskripsi, 100) }}</p>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                                <div>
                                    <span class="text-3xl font-bold text-orange-500">Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}</span>
                                    <span class="text-gray-500 text-sm">/pax</span>
                                </div>

                                @auth
                                    @if(auth()->user()->level === 'cust')
                                        <a href="{{ route('customer.paket.pesan', $paket) }}" class="px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                                            Pesan
                                        </a>
                                    @else
                                        <span class="px-6 py-3 bg-gray-300 text-gray-600 rounded-lg font-semibold cursor-not-allowed">
                                            Login sebagai Customer
                                        </span>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                                        Pesan
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Lihat Semua Button -->
            @auth
                @if(auth()->user()->level === 'cust')
                    <div class="text-center mt-12">
                        <a href="{{ route('customer.dashboard') }}" class="inline-block px-8 py-4 bg-white text-orange-500 border-2 border-orange-500 rounded-full font-semibold hover:bg-orange-50 transition">
                            Lihat Semua Paket →
                        </a>
                    </div>
                @endif
            @else
                <div class="text-center mt-12">
                    <a href="{{ route('login') }}" class="inline-block px-8 py-4 bg-white text-orange-500 border-2 border-orange-500 rounded-full font-semibold hover:bg-orange-50 transition">
                        Login untuk Pesan →
                    </a>
                </div>
            @endauth
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="text-7xl mb-4">📦</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Paket</h3>
                <p class="text-gray-600 mb-6">Paket catering akan segera tersedia. Silakan hubungi kami untuk informasi lebih lanjut.</p>
                <a href="https://wa.me/6281234567890" class="inline-block px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                    💬 Hubungi Kami
                </a>
            </div>
        @endif
    </div>
</section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-orange-500 to-red-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-6">Siap Memesan Catering?</h2>
            <p class="text-xl text-white/90 mb-8">Hubungi kami sekarang dan dapatkan diskon 10% untuk pemesanan pertama!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-orange-500 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">
                    Daftar Sekarang
                </a>
                <a href="https://wa.me/6281234567890" class="px-8 py-4 bg-green-600 text-white rounded-full font-bold hover:bg-green-700 transition shadow-lg">
                    Chat WhatsApp
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
