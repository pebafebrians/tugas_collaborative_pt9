<?php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Pemasok;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Exception;

class TransaksiController extends Controller
{
    public function index() {
        $transaksi = Transaksi::with(['user', 'pemasok'])->orderBy('tanggal', 'desc')->get();
        $barang = Barang::where('is_active', true)->get();
        $pemasok = Pemasok::where('is_active', true)->get();
        return view('transaksi.index', compact('transaksi', 'barang', 'pemasok'));
    }

    public function store(Request $request, InventoryService $inventoryService) {
        // Validasi Input
        $request->validate([
            'no_transaksi' => 'required|unique:transaksi',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:MASUK,KELUAR',
            'id_pemasok' => 'required_if:jenis,MASUK|nullable|exists:pemasok,id_pemasok',
            'nama_pembeli' => 'required_if:jenis,KELUAR|nullable|string|max:120',
            'items' => 'required|array|min:1',
            'items.*.id_barang' => 'required|exists:barang,id_barang',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            $data = $request->all();
            $data['id_user'] = auth()->id();

            // Panggil Service buatan Peba
            $inventoryService->prosesTransaksi($data);

            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diproses!');
        } catch (Exception $e) {
            // Tangkap error dari Service (misal: stok tidak cukup)
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}
