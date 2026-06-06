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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Paket Card 1 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=400&fit=crop"
                             alt="Paket Nasi Box"
                             class="w-full h-56 object-cover">
                        <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Populer
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Paket Nasi Box A</h3>
                        <p class="text-gray-600 mb-4">Nasi, Ayam Goreng, Sayur, Lalapan, Sambal, Buah, Air Mineral</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-3xl font-bold text-orange-500">Rp 25.000</span>
                                <span class="text-gray-500 text-sm">/pax</span>
                            </div>
                            <button class="px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                                Pesan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Paket Card 2 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&h=400&fit=crop"
                             alt="Paket Prasmanan"
                             class="w-full h-56 object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Paket Prasmanan</h3>
                        <p class="text-gray-600 mb-4">Aneka Lauk Pauk, Nasi, Sayur, Soup, Dessert, Teh/Jus</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-3xl font-bold text-orange-500">Rp 65.000</span>
                                <span class="text-gray-500 text-sm">/pax</span>
                            </div>
                            <button class="px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                                Pesan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Paket Card 3 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1555244162-803834f70033?w=600&h=400&fit=crop"
                             alt="Paket Premium"
                             class="w-full h-56 object-cover">
                        <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Premium
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Paket Premium</h3>
                        <p class="text-gray-600 mb-4">Menu Special, Steak, Seafood, Salad, Dessert Premium, Minuman</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-3xl font-bold text-orange-500">Rp 150.000</span>
                                <span class="text-gray-500 text-sm">/pax</span>
                            </div>
                            <button class="px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                                Pesan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#" class="inline-block px-8 py-4 bg-white text-orange-500 border-2 border-orange-500 rounded-full font-semibold hover:bg-orange-50 transition">
                    Lihat Semua Paket
                </a>
            </div>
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
