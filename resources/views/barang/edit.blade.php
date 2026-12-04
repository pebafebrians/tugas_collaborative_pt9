@extends('layouts.app')
@section('title', 'Edit Barang')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Edit Data Barang</h2>
        <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-sm font-mono">{{ $barang->kode_barang }}</span>
    </div>

    <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Baris 1: Kode & Nama -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Barang</label>
                <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50" required>
                @error('kode_barang') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" class="w-full border border-gray-300 p-2.5 rounded-lg" required>
                @error('nama_barang') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Baris 2: Kategori & Satuan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="id_kategori" class="w-full border border-gray-300 p-2.5 rounded-lg" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id_kategori }}" {{ old('id_kategori', $barang->id_kategori) == $k->id_kategori ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan) }}" placeholder="pcs, kg, sak" class="w-full border border-gray-300 p-2.5 rounded-lg" required>
                @error('satuan') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Baris 3: Harga Beli & Jual -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" value="{{ old('harga_beli', (int)$barang->harga_beli) }}" class="w-full border border-gray-300 p-2.5 rounded-lg" required>
                @error('harga_beli') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" value="{{ old('harga_jual', (int)$barang->harga_jual) }}" class="w-full border border-gray-300 p-2.5 rounded-lg" required>
                @error('harga_jual') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Info Stok (Readonly) -->
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-6">
            <p class="text-sm text-blue-800 mb-3 font-medium">ℹ️ Informasi Stok</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Stok Awal (Record)</label>
                    <!-- Gunakan hidden input agar nilai tetap terkirim saat form disubmit -->
                    <input type="hidden" name="stok_awal" value="{{ $barang->stok_awal }}">
                    <input type="number" value="{{ $barang->stok_awal }}" class="w-full border border-gray-200 p-2 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed" readonly disabled>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Stok Saat Ini</label>
                    <input type="hidden" name="stok" value="{{ $barang->stok }}">
                    <input type="number" value="{{ $barang->stok }}" class="w-full border border-gray-200 p-2 rounded-lg bg-gray-100 text-gray-800 font-bold cursor-not-allowed" readonly disabled>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Stok Minimum</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" class="w-full border border-blue-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    @error('stok_minimum') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <p class="text-xs text-blue-600 mt-2">*Untuk mengubah stok saat ini, silakan lakukan melalui menu <strong>Transaksi</strong>.</p>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex space-x-3">
            <button type="submit" class="bg-yellow-500 text-white px-6 py-2.5 rounded-lg hover:bg-yellow-600 transition font-medium shadow-sm">Update Barang</button>
            <a href="{{ route('barang.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-300 transition font-medium">Batal</a>
        </div>
    </form>
</div>
@endsection
