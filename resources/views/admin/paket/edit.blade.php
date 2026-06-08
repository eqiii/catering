@extends('layouts.admin')

@section('page-title', 'Edit Paket')

@section('content')
<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">✏️ Edit Paket: {{ $paket->nama_paket }}</h2>
        <p class="text-gray-600 mt-1">Update informasi paket catering</p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.paket.update', $paket) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Info Dasar -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">📋 Informasi Dasar</h3>

            <div class="space-y-4">
                <!-- Nama Paket -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket *</label>
                    <input type="text" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    @error('nama_paket') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Jenis & Kategori -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Paket *</label>
                        <select name="jenis" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <option value="Box" {{ old('jenis', $paket->jenis) == 'Box' ? 'selected' : '' }}>Box</option>
                            <option value="Prasmanan" {{ old('jenis', $paket->jenis) == 'Prasmanan' ? 'selected' : '' }}>Prasmanan</option>
                            <option value="Buffet" {{ old('jenis', $paket->jenis) == 'Buffet' ? 'selected' : '' }}>Buffet</option>
                        </select>
                        @error('jenis') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $paket->kategori) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        @error('kategori') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Jumlah Pax & Harga -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pax *</label>
                        <input type="number" name="jumlah_pax" value="{{ old('jumlah_pax', $paket->jumlah_pax) }}" required min="1"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        @error('jumlah_pax') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Pax (Rp) *</label>
                        <input type="number" name="harga_paket" value="{{ old('harga_paket', $paket->harga_paket) }}" required min="0"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        @error('harga_paket') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                    <textarea name="deskripsi" rows="4" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Upload Foto -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">📸 Foto Paket</h3>
            <p class="text-sm text-gray-600 mb-4">Upload foto baru untuk mengganti foto lama (opsional)</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Foto 1 -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Utama</label>
                    @if($paket->foto1)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $paket->foto1) }}" class="w-full h-32 object-cover rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="foto1" accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    @error('foto1') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Foto 2 -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto 2</label>
                    @if($paket->foto2)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $paket->foto2) }}" class="w-full h-32 object-cover rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="foto2" accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    @error('foto2') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Foto 3 -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto 3</label>
                    @if($paket->foto3)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $paket->foto3) }}" class="w-full h-32 object-cover rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="foto3" accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    @error('foto3') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-4 border-t">
            <a href="{{ route('admin.paket.index') }}" class="flex-1 px-6 py-3 border border-gray-300 rounded-lg text-center font-medium text-gray-700 hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="flex-1 px-6 py-3 bg-orange-500 text-white rounded-lg font-bold hover:bg-orange-600 transition shadow-lg">
                💾 Update Paket
            </button>
        </div>
    </form>

</div>
@endsection
