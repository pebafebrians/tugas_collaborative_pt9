@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
        <h3 class="text-gray-500 text-sm font-semibold">Total Barang</h3>
        <p class="text-3xl font-bold text-gray-800">{{ $totalBarang }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
        <h3 class="text-gray-500 text-sm font-semibold">Total Transaksi</h3>
        <p class="text-3xl font-bold text-gray-800">{{ $totalTransaksi }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border-l-4 border-purple-500">
        <h3 class="text-gray-500 text-sm font-semibold">Total Pengguna</h3>
        <p class="text-3xl font-bold text-gray-800">{{ $totalUser }}</p>
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold text-red-600 mb-4">⚠️ Peringatan Stok Menipis</h2>
    <table class="w-full text-left border-collapse">
        <thead><tr class="bg-gray-100"><th class="p-3 border-b">Kode</th><th class="p-3 border-b">Nama Barang</th><th class="p-3 border-b">Stok</th><th class="p-3 border-b">Min</th></tr></thead>
        <tbody>
            @forelse($stokMenipis as $item)
            <tr>
                <td class="p-3 border-b font-mono">{{ $item->kode_barang }}</td>
                <td class="p-3 border-b">{{ $item->nama_barang }}</td>
                <td class="p-3 border-b text-red-600 font-bold">{{ $item->stok }}</td>
                <td class="p-3 border-b">{{ $item->stok_minimum }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="p-3 text-center text-green-600">Semua stok aman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
