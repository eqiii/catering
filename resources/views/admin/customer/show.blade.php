@extends('layouts.admin')

@section('page-title', 'Detail Customer')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Detail Customer: {{ $pelanggan->nama_pelanggan }}</h2>

    <a href="{{ route('admin.customer.index') }}" class="mt-4 inline-block text-orange-600 hover:underline">← Kembali</a>
</div>
@endsection
