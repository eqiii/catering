<nav class="fixed top-0 left-0 w-full z-50 bg-white/90 backdrop-blur-md border-b border-gray-200 shadow-sm">
    <div class="container mx-auto flex items-center justify-between py-4 px-6">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
            CateringKu
        </a>

        <!-- Menu Tengah (Hidden di HP) -->
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Home</a>
            <a href="{{ route('home') }}#paket" class="text-gray-700 hover:text-blue-600 font-medium transition">Paket</a>
            <a href="{{ route('home') }}#about" class="text-gray-700 hover:text-blue-600 font-medium transition">Tentang Kami</a>

            <!-- Menu Khusus Customer yang Sudah Login -->
            @auth
                @if(auth()->user()->level === 'cust')
                    <a href="{{ route('customer.pesanan.index') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                        Pesanan Saya
                    </a>
                @endif
            @endauth
        </div>

        <!-- Tombol Aksi (Kanan) -->
        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}"
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">
                    Login
                </a>
                <a href="{{ route('register') }}"
                    class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition shadow-md">
                    Daftar
                </a>
            @endguest

            @auth
                @php
                    // Mapping level user ke prefix route
                    $roleMap = [
                        'cust' => 'customer',
                        'admin' => 'admin',
                        'owner' => 'owner',
                        'kurir' => 'kurir',
                    ];
                    $dashboardRoute = ($roleMap[auth()->user()->level] ?? 'customer') . '.dashboard';
                @endphp

                <a href="{{ route($dashboardRoute) }}"
                    class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition shadow-md">
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2.5 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 font-medium transition">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
