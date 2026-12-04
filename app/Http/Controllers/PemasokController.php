<?php
namespace App\Http\Controllers;
use App\Models\Pemasok;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function index() {
        $pemasok = Pemasok::all();
        return view('pemasok.index', compact('pemasok'));
    }
    public function create() { return view('pemasok.create'); }
    public function store(Request $request) {
        $request->validate(['kode_pemasok' => 'required|unique:pemasok', 'nama_pemasok' => 'required|max:120']);
        Pemasok::create($request->all());
        return redirect()->route('pemasok.index')->with('success', 'Pemasok ditambahkan.');
    }
    public function edit(Pemasok $pemasok) { return view('pemasok.edit', compact('pemasok')); }
    public function update(Request $request, Pemasok $pemasok) {
        $request->validate(['kode_pemasok' => 'required|unique:pemasok,kode_pemasok,'.$pemasok->id_pemasok.',id_pemasok', 'nama_pemasok' => 'required|max:120']);
        $pemasok->update($request->all());
        return redirect()->route('pemasok.index')->with('success', 'Pemasok diperbarui.');
    }
    public function destroy(Pemasok $pemasok) {
        $pemasok->delete();
        return redirect()->route('pemasok.index')->with('success', 'Pemasok dihapus.');
    }
}
