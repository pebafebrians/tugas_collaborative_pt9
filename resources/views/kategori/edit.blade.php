@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-lg mx-auto">
    <h2 class="text-xl font-bold mb-6">Edit Kategori</h2>
    <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500" required>
            @error('nama_kategori') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
            <textarea name="keterangan" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500" rows="3">{{ old('keterangan', $kategori->keterangan) }}</textarea>
        </div>
        <div class="flex space-x-3">
            <button type="submit" class="bg-yellow-500 text-white px-5 py-2.5 rounded-lg hover:bg-yellow-600 transition">Update</button>
            <a href="{{ route('kategori.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg hover:bg-gray-300 transition">Batal</a>
        </div>
    </form>
</div>
@endsection
