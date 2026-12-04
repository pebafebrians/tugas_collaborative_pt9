@extends('layouts.app')
@section('title', 'Tambah User')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-lg mx-auto">
    <h2 class="text-xl font-bold mb-6">Tambah Pengguna Baru</h2>
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border p-2.5 rounded-lg" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border p-2.5 rounded-lg" required>
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" class="w-full border p-2.5 rounded-lg" required>
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Role / Hak Akses</label>
            <select name="role" class="w-full border p-2.5 rounded-lg" required>
                <option value="production">Petugas (Hanya Transaksi & Laporan)</option>
                <option value="admin">Admin (Master Data & Transaksi)</option>
                <option value="super_admin">Super Admin (Akses Penuh)</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg w-full hover:bg-blue-700">Simpan User</button>
    </form>
</div>
@endsection
