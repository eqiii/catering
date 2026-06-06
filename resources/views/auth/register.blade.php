<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Header Section -->
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Daftar Akun Customer</h2>
            <p class="text-sm text-gray-600 mt-1">Lengkapi data di bawah untuk memulai</p>
        </div>

        <!-- ===== DATA AKUN ===== -->
        <div class="mb-6 pb-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">🔐 Data Akun</h3>

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                    required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                    required autocomplete="username" placeholder="contoh@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <div class="relative mt-1">
                    <x-text-input id="password" class="block w-full pr-10" type="password" name="password" required
                        autocomplete="new-password" placeholder="Minimal 8 karakter" />
                    <button type="button" onclick="togglePassword('password', this)"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700 focus:outline-none">
                        <!-- Eye Icon (Show) -->
                        <svg class="w-5 h-5" id="eye-icon-password" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                        <!-- Eye Off Icon (Hide) -->
                        <svg class="w-5 h-5 hidden" id="eye-off-icon-password" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                            </path>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                <div class="relative mt-1">
                    <x-text-input id="password_confirmation" class="block w-full pr-10" type="password"
                        name="password_confirmation" required autocomplete="new-password"
                        placeholder="Ulangi password" />
                    <button type="button" onclick="togglePassword('password_confirmation', this)"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700 focus:outline-none">
                        <!-- Eye Icon (Show) -->
                        <svg class="w-5 h-5" id="eye-icon-password_confirmation" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                        <!-- Eye Off Icon (Hide) -->
                        <svg class="w-5 h-5 hidden" id="eye-off-icon-password_confirmation" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                            </path>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <!-- ===== DATA PRIBADI ===== -->
        <div class="mb-6 pb-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">👤 Data Pribadi</h3>

            <!-- Tanggal Lahir -->
            <div>
                <x-input-label for="tgl_lahir" :value="__('Tanggal Lahir')" />
                <x-text-input id="tgl_lahir" class="block mt-1 w-full" type="date" name="tgl_lahir"
                    :value="old('tgl_lahir')" required autocomplete="bday" max="{{ date('Y-m-d', strtotime('-17 years')) }}" />
                <x-input-error :messages="$errors->get('tgl_lahir')" class="mt-2" />
            </div>

            <!-- Telepon -->
            <div class="mt-4">
                <x-input-label for="telepon" :value="__('Nomor Telepon / WhatsApp')" />
                <x-text-input id="telepon" class="block mt-1 w-full" type="tel" name="telepon"
                    :value="old('telepon')" required autocomplete="tel" placeholder="08123456789" />
                <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
            </div>

            <!-- Alamat 1 -->
            <div class="mt-4">
                <x-input-label for="alamat1" :value="__('Alamat Lengkap (Jalan)')" />
                <textarea id="alamat1"
                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    name="alamat1" required rows="2" placeholder="Nama jalan, nomor rumah, RT/RW">{{ old('alamat1') }}</textarea>
                <x-input-error :messages="$errors->get('alamat1')" class="mt-2" />
            </div>

            <!-- Alamat 2 -->
            <div class="mt-4">
                <x-input-label for="alamat2" :value="__('Kelurahan / Kecamatan')" />
                <x-text-input id="alamat2" class="block mt-1 w-full" type="text" name="alamat2"
                    :value="old('alamat2')" autocomplete="address-level2" placeholder="Opsional" />
                <x-input-error :messages="$errors->get('alamat2')" class="mt-2" />
            </div>

            <!-- Alamat 3 -->
            <div class="mt-4">
                <x-input-label for="alamat3" :value="__('Kota / Kabupaten')" />
                <x-text-input id="alamat3" class="block mt-1 w-full" type="text" name="alamat3"
                    :value="old('alamat3')" autocomplete="address-level1" placeholder="Opsional" />
                <x-input-error :messages="$errors->get('alamat3')" class="mt-2" />
            </div>
        </div>

        <!-- Submit & Link Login -->
        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Sudah punya akun? Login') }}
            </a>

            <x-primary-button class="ms-4 px-6 py-3">
                {{ __('Daftar Sekarang') }}
            </x-primary-button>
        </div>

        <!-- Terms -->
        <div class="mt-6 text-center text-sm text-gray-600">
            Dengan mendaftar, Anda menyetujui
            <a href="#" class="text-indigo-600 hover:text-indigo-900 font-medium">Syarat & Ketentuan</a>
            kami.
        </div>
    </form>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.getElementById('eye-icon-' + inputId);
            const eyeOffIcon = document.getElementById('eye-off-icon-' + inputId);

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        }
    </script>

</x-guest-layout>
