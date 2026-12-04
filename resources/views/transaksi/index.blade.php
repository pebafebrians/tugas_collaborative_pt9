@extends('layouts.app')
@section('title', 'Transaksi Inventori')
@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- KOLOM KIRI: FORM TRANSAKSI -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Catat Transaksi</h2>

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <!-- No Transaksi & Tanggal -->
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Transaksi</label>
                    <input type="text" name="no_transaksi" value="TRX-{{ date('YmdHis') }}" class="w-full border border-gray-300 p-2 rounded-lg bg-gray-50 font-mono text-sm" readonly>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full border border-gray-300 p-2 rounded-lg" required>
                </div>

                <!-- Jenis Transaksi -->
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                    <select name="jenis" id="jenis" class="w-full border border-gray-300 p-2 rounded-lg font-bold" onchange="toggleForm()">
                        <option value="MASUK" class="text-green-600">MASUK (Pemasokan)</option>
                        <option value="KELUAR" class="text-red-600">KELUAR (Penjualan)</option>
                    </select>
                </div>

                <!-- Form Pemasok (Muncul jika MASUK) -->
                <div id="formPemasok" class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pemasok</label>
                    <select name="id_pemasok" class="w-full border border-gray-300 p-2 rounded-lg">
                        <option value="">-- Pilih Pemasok --</option>
                        @foreach($pemasok as $p)
                            <option value="{{ $p->id_pemasok }}">{{ $p->nama_pemasok }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Form Pembeli (Muncul jika KELUAR) -->
                <div id="formPembeli" class="mb-3 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pembeli</label>
                    <input type="text" name="nama_pembeli" class="w-full border border-gray-300 p-2 rounded-lg">
                </div>

                <hr class="my-4 border-gray-200">

                <!-- Dynamic Items -->
                <div class="mb-2 flex justify-between items-center">
                    <label class="block text-sm font-bold text-gray-800">Daftar Barang</label>
                    <button type="button" onclick="addItem()" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200 font-semibold">+ Tambah Baris</button>
                </div>

                <div id="items-container" class="space-y-2 mb-4 max-h-60 overflow-y-auto pr-1">
                    <!-- Baris Pertama (Default) -->
                    <div class="item-row flex space-x-2 items-start bg-gray-50 p-2 rounded border">
                        <div class="flex-1">
                            <select name="items[0][id_barang]" class="w-full border border-gray-300 p-2 rounded text-sm" required>
                                <option value="">Pilih Barang...</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->id_barang }}">{{ $b->nama_barang }} (Stok: {{ $b->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-24">
                            <input type="number" name="items[0][jumlah]" class="w-full border border-gray-300 p-2 rounded text-sm text-center" min="1" value="1" required placeholder="Qty">
                        </div>
                        <button type="button" class="text-red-500 hover:bg-red-50 p-2 rounded font-bold" onclick="this.parentElement.remove()" title="Hapus Baris">✕</button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 font-bold shadow-lg shadow-green-500/30 transition">
                    Proses Transaksi
                </button>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: RIWAYAT TRANSAKSI -->
    <div class="xl:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Riwayat Transaksi Terakhir</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600">
                            <th class="p-3 border-b">Tanggal</th>
                            <th class="p-3 border-b">No. Transaksi</th>
                            <th class="p-3 border-b text-center">Jenis</th>
                            <th class="p-3 border-b">Petugas</th>
                            <th class="p-3 border-b text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $t)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-3 border-b text-gray-600">{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                            <td class="p-3 border-b font-mono text-xs">{{ $t->no_transaksi }}</td>
                            <td class="p-3 border-b text-center">
                                <span class="px-2 py-1 text-xs font-bold rounded {{ $t->jenis === 'MASUK' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $t->jenis }}
                                </span>
                            </td>
                            <td class="p-3 border-b">{{ $t->user->name ?? '-' }}</td>
                            <td class="p-3 border-b text-right font-semibold">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="p-6 text-center text-gray-400">Belum ada transaksi yang tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT UNTUK FORM DINAMIS -->
<script>
    // 1. Toggle Form Pemasok / Pembeli
    function toggleForm() {
        const jenis = document.getElementById('jenis').value;
        const formPemasok = document.getElementById('formPemasok');
        const formPembeli = document.getElementById('formPembeli');

        if (jenis === 'MASUK') {
            formPemasok.classList.remove('hidden');
            formPembeli.classList.add('hidden');
        } else {
            formPemasok.classList.add('hidden');
            formPembeli.classList.remove('hidden');
        }
    }
    toggleForm(); // Panggil saat halaman dimuat

    // 2. Tambah Baris Barang Dinamis
    let itemIndex = 1;
    function addItem() {
        const container = document.getElementById('items-container');
        const newRow = document.createElement('div');
        newRow.className = 'item-row flex space-x-2 items-start bg-gray-50 p-2 rounded border mt-2';

        // Ambil opsi barang dari select pertama agar tidak perlu nulis ulang PHP
        const barangOptions = document.querySelector('select[name="items[0][id_barang]"]').innerHTML;

        newRow.innerHTML = `
            <div class="flex-1">
                <select name="items[${itemIndex}][id_barang]" class="w-full border border-gray-300 p-2 rounded text-sm" required>
                    ${barangOptions}
                </select>
            </div>
            <div class="w-24">
                <input type="number" name="items[${itemIndex}][jumlah]" class="w-full border border-gray-300 p-2 rounded text-sm text-center" min="1" value="1" required placeholder="Qty">
            </div>
            <button type="button" class="text-red-500 hover:bg-red-50 p-2 rounded font-bold" onclick="this.parentElement.remove()" title="Hapus Baris">✕</button>
        `;

        container.appendChild(newRow);
        itemIndex++;
    }
</script>
@endsection
