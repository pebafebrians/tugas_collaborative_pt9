@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-2xl mx-auto">
    <h2 class="text-xl font-bold mb-6">Tambah Barang Baru</h2>
    <form action="{{ route('barang.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kode Barang</label>
                <input type="text" name="kode_barang" value="BRG-{{ rand(100,999) }}" class="w-full border p-2.5 rounded-lg" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" class="w-full border p-2.5 rounded-lg" required>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <select name="id_kategori" class="w-full border p-2.5 rounded-lg" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k) <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Satuan</label>
                <input type="text" name="satuan" placeholder="pcs, kg, sak" class="w-full border p-2.5 rounded-lg" required>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Harga Beli</label>
                <input type="number" name="harga_beli" class="w-full border p-2.5 rounded-lg" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Harga Jual</label>
                <input type="number" name="harga_jual" class="w-full border p-2.5 rounded-lg" required>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium mb-1">Stok Awal (Record)</label>
                <input type="number" name="stok_awal" value="0" class="w-full border p-2.5 rounded-lg" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stok Saat Ini</label>
                <input type="number" name="stok" value="0" class="w-full border p-2.5 rounded-lg" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stok Minimum</label>
                <input type="number" name="stok_minimum" value="5" class="w-full border p-2.5 rounded-lg" required>
            </div>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg w-full hover:bg-blue-700">Simpan Barang</button>
    </form>
</div>
@endsection
