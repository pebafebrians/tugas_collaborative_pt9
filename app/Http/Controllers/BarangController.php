<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index() {
        $barang = Barang::with('kategori')->get();
        return view('barang.index', compact('barang'));
    }
    public function create() {
        $kategori = Kategori::all();
        return view('barang.create', compact('kategori'));
    }
    public function store(Request $request) {
        $request->validate([
            'kode_barang' => 'required|unique:barang',
            'nama_barang' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'satuan' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer|min:0',
            'stok_awal' => 'required|integer|min:0', // Tambahan field baru
            'stok_minimum' => 'required|integer|min:0',
        ]);
        Barang::create($request->all());
        return redirect()->route('barang.index')->with('success', 'Barang ditambahkan.');
    }
    public function edit(Barang $barang) {
        $kategori = Kategori::all();
        return view('barang.edit', compact('barang', 'kategori'));
    }
    public function update(Request $request, Barang $barang) {
        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang,'.$barang->id_barang.',id_barang',
            'nama_barang' => 'required',
            'id_kategori' => 'required',
            'satuan' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer|min:0',
            'stok_awal' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);
        $barang->update($request->all());
        return redirect()->route('barang.index')->with('success', 'Barang diperbarui.');
    }
    public function destroy(Barang $barang) {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang dihapus.');
    }
}
