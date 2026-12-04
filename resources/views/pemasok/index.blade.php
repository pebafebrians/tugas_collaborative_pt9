@extends('layouts.app')
@section('title', 'Data Pemasok')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Daftar Pemasok</h2>
        <a href="{{ route('pemasok.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">+ Tambah Pemasok</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="p-3 border-b">Kode</th>
                    <th class="p-3 border-b">Nama Pemasok</th>
                    <th class="p-3 border-b">Kontak</th>
                    <th class="p-3 border-b">Telepon</th>
                    <th class="p-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pemasok as $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3 border-b font-mono text-sm">{{ $p->kode_pemasok }}</td>
                    <td class="p-3 border-b font-medium">{{ $p->nama_pemasok }}</td>
                    <td class="p-3 border-b text-sm">{{ $p->kontak_person ?? '-' }}</td>
                    <td class="p-3 border-b text-sm">{{ $p->no_telepon ?? '-' }}</td>
                    <td class="p-3 border-b text-center flex justify-center space-x-2">
                        <a href="{{ route('pemasok.edit', $p->id_pemasok) }}" class="text-yellow-600 bg-yellow-50 px-3 py-1 rounded">Edit</a>
                        <form action="{{ route('pemasok.destroy', $p->id_pemasok) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600 bg-red-50 px-3 py-1 rounded">Hapus</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
