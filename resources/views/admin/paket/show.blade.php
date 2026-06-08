@extends('layouts.admin')

@section('page-title', 'Detail Paket')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Detail Paket: {{ $paket->nama_paket }}</h2>
    <a href="{{ route('admin.paket.index') }}" class="mt-4 inline-block text-orange-600 hover:underline">← Kembali</a>
</div>
@endsection
