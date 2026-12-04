@extends('layouts.app')
@section('title', 'Data Barang')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Master Barang</h2>
        <a href="{{ route('barang.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Tambah Barang</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-600">
                    <th class="p-3 border-b">Kode</th>
                    <th class="p-3 border-b">Nama Barang</th>
                    <th class="p-3 border-b">Kategori</th>
                    <th class="p-3 border-b text-right">Harga Jual</th>
                    <th class="p-3 border-b text-center">Stok (Awal)</th>
                    <th class="p-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barang as $b)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border-b font-mono">{{ $b->kode_barang }}</td>
                    <td class="p-3 border-b font-medium">{{ $b->nama_barang }}</td>
                    <td class="p-3 border-b"><span class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-xs">{{ $b->kategori->nama_kategori }}</span></td>
                    <td class="p-3 border-b text-right">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                    <td class="p-3 border-b text-center">
                        <span class="font-bold {{ $b->stok <= $b->stok_minimum ? 'text-red-600' : 'text-gray-800' }}">{{ $b->stok }}</span>
                        <span class="text-gray-400 text-xs">({{ $b->stok_awal }})</span>
                    </td>
                    <td class="p-3 border-b text-center space-x-1">
                        <a href="{{ route('barang.edit', $b->id_barang) }}" class="text-yellow-600 bg-yellow-50 px-2 py-1 rounded">Edit</a>
                        <form action="{{ route('barang.destroy', $b->id_barang) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600 bg-red-50 px-2 py-1 rounded">Hapus</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
