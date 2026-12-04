@extends('layouts.app')
@section('title', 'Tambah Pemasok')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-xl mx-auto">
    <h2 class="text-xl font-bold mb-6">Tambah Pemasok</h2>
    <form action="{{ route('pemasok.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kode Pemasok</label>
                <input type="text" name="kode_pemasok" value="SUP-{{ rand(100,999) }}" class="w-full border p-2.5 rounded-lg" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nama Pemasok</label>
                <input type="text" name="nama_pemasok" class="w-full border p-2.5 rounded-lg" required>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kontak Person</label>
                <input type="text" name="kontak_person" class="w-full border p-2.5 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">No. Telepon</label>
                <input type="text" name="no_telepon" class="w-full border p-2.5 rounded-lg">
            </div>
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="alamat" class="w-full border p-2.5 rounded-lg" rows="2"></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg w-full hover:bg-blue-700">Simpan Pemasok</button>
    </form>
</div>
@endsection
