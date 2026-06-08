@extends('layouts.admin')

@section('page-title', 'Kelola Customer')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-bold mb-4">👥 Kelola Customer</h2>

    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Nama</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Email</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Telepon</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($pelanggans as $pelanggan)
            <tr>
                <td class="px-4 py-3 text-sm">{{ $pelanggan->id }}</td>
                <td class="px-4 py-3 text-sm font-medium">{{ $pelanggan->nama_pelanggan }}</td>
                <td class="px-4 py-3 text-sm">{{ $pelanggan->email }}</td>
                <td class="px-4 py-3 text-sm">{{ $pelanggan->telepon }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.customer.show', $pelanggan) }}" class="text-orange-600 hover:underline text-sm">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada customer.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $pelanggans->links() }}
    </div>
</div>
@endsection
