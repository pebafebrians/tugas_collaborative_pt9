@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
<div class="bg-white p-6 rounded-lg shadow max-w-lg mx-auto">
    <h2 class="text-xl font-bold mb-4">Tambah Kategori</h2>
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-2">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="w-full border p-2 rounded" required>
            @error('nama_kategori') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('kategori.index') }}" class="text-gray-600 ml-2">Batal</a>
    </form>
</div>
@endsection
