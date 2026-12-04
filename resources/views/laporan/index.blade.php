@extends('layouts.app')
@section('title', 'Laporan Inventori')
@section('content')
<div class="space-y-6">

    <!-- LAPORAN STOK MENIPIS -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center space-x-2 mb-4">
            <span class="text-2xl">⚠️</span>
            <h2 class="text-xl font-bold text-red-600">Peringatan Stok Menipis</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-red-50 text-red-800 text-sm">
                        <th class="p-3 border-b border-red-100 font-semibold">Kode Barang</th>
                        <th class="p-3 border-b border-red-100 font-semibold">Nama Barang</th>
                        <th class="p-3 border-b border-red-100 font-semibold text-center">Stok Saat Ini</th>
                        <th class="p-3 border-b border-red-100 font-semibold text-center">Stok Minimum</th>
                        <th class="p-3 border-b border-red-100 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokMenipis as $item)
                    <tr class="hover:bg-red-50/50 transition">
                        <td class="p-3 border-b font-mono text-sm">{{ $item->kode_barang }}</td>
                        <td class="p-3 border-b font-medium text-gray-800">{{ $item->nama_barang }}</td>
                        <td class="p-3 border-b text-center"><span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">{{ $item->stok }}</span></td>
                        <td class="p-3 border-b text-center text-gray-500 text-sm">{{ $item->stok_minimum }}</td>
                        <td class="p-3 border-b text-center"><span class="text-xs font-semibold text-red-600">Perlu Restock!</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-green-600 font-medium">✅ Semua stok dalam kondisi aman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIWAYAT TRANSAKSI LENGKAP -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">Riwayat Transaksi</h2>

            <!-- Filter Tanggal (Opsional) -->
            <form action="{{ route('laporan.index') }}" method="GET" class="flex space-x-2 mt-3 md:mt-0">
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="border p-2 rounded-lg text-sm">
                <span class="self-center text-gray-500">-</span>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="border p-2 rounded-lg text-sm">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Filter</button>
                @if(request('start_date'))
                    <a href="{{ route('laporan.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600">
                        <th class="p-3 border-b">Tanggal</th>
                        <th class="p-3 border-b">No. Transaksi</th>
                        <th class="p-3 border-b text-center">Jenis</th>
                        <th class="p-3 border-b">Petugas</th>
                        <th class="p-3 border-b">Pemasok/Pembeli</th>
                        <th class="p-3 border-b text-right">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $trx)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-3 border-b text-gray-600">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</td>
                        <td class="p-3 border-b font-mono text-xs">{{ $trx->no_transaksi }}</td>
                        <td class="p-3 border-b text-center">
                            <span class="px-2 py-1 text-xs font-bold rounded {{ $trx->jenis === 'MASUK' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $trx->jenis }}
                            </span>
                        </td>
                        <td class="p-3 border-b">{{ $trx->user->name ?? '-' }}</td>
                        <td class="p-3 border-b text-gray-600">{{ $trx->pemasok->nama_pemasok ?? $trx->nama_pembeli ?? '-' }}</td>
                        <td class="p-3 border-b text-right font-semibold">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-400">Tidak ada data transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
