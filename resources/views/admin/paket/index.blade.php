@extends('layouts.admin')

@section('page-title', 'Kelola Paket')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">🍽️ Kelola Paket Catering</h2>
            <p class="text-gray-600 mt-1">Tambah, edit, dan hapus paket catering</p>
        </div>
        <a href="{{ route('admin.paket.create') }}" class="px-5 py-2.5 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-medium shadow-md">
            + Tambah Paket
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Foto</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Nama Paket</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Jenis</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Harga</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Pax</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($pakets as $paket)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm font-mono">#{{ $paket->id }}</td>
                        <td class="px-6 py-4">
                            @if($paket->foto1)
                                <img src="{{ asset('storage/' . $paket->foto1) }}" alt="{{ $paket->nama_paket }}" class="w-16 h-16 object-cover rounded-lg">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-400 text-xs">No Image</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $paket->nama_paket }}</div>
                            <div class="text-xs text-gray-500">{{ Str::limit($paket->deskripsi, 50) }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                {{ $paket->jenis }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-orange-600">
                            Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $paket->jumlah_pax }} Pax
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.paket.edit', $paket) }}" class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.paket.destroy', $paket) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-5xl mb-3">📦</div>
                            <p>Belum ada paket catering.</p>
                            <a href="{{ route('admin.paket.create') }}" class="mt-3 inline-block text-orange-600 hover:underline font-medium">+ Tambah Paket Pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pakets->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $pakets->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
