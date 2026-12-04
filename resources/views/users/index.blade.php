@extends('layouts.app')
@section('title', 'Manajemen User')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Daftar Pengguna Sistem</h2>
        <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Tambah User</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="p-3 border-b">Nama</th>
                    <th class="p-3 border-b">Email</th>
                    <th class="p-3 border-b text-center">Role</th>
                    <th class="p-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3 border-b font-medium text-gray-800">{{ $u->name }}</td>
                    <td class="p-3 border-b text-gray-600">{{ $u->email }}</td>
                    <td class="p-3 border-b text-center">
                        @php
                            $roleColor = match($u->role) {
                                'super_admin' => 'bg-purple-100 text-purple-800',
                                'admin' => 'bg-blue-100 text-blue-800',
                                'production' => 'bg-green-100 text-green-800',
                                default => 'bg-gray-100 text-gray-800'
                            };
                        @endphp
                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $roleColor }}">{{ strtoupper(str_replace('_', ' ', $u->role)) }}</span>
                    </td>
                    <td class="p-3 border-b text-center flex justify-center space-x-2">
                        <a href="{{ route('users.edit', $u->id) }}" class="text-yellow-600 bg-yellow-50 px-3 py-1 rounded">Edit</a>
                        <form action="{{ route('users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 bg-red-50 px-3 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
