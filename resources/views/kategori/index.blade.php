@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Daftar Kategori</h2>
        <a href="{{ route('kategori.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah</a>
    </div>
    <table class="w-full text-left border-collapse">
        <thead><tr class="bg-gray-100"><th class="p-3 border-b">No</th><th class="p-3 border-b">Nama</th><th class="p-3 border-b">Aksi</th></tr></thead>
        <tbody>
            @foreach($kategori as $index => $item)
            <tr>
                <td class="p-3 border-b">{{ $index + 1 }}</td>
                <td class="p-3 border-b">{{ $item->nama_kategori }}</td>
                <td class="p-3 border-b flex space-x-2">
                    <a href="{{ route('kategori.edit', $item->id_kategori) }}" class="text-yellow-600">Edit</a>
                    <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
