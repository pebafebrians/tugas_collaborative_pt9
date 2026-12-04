<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\LaporanService;

class DashboardController extends Controller
{
    public function index(LaporanService $laporanService)
    {
        $totalBarang = Barang::count();
        $totalTransaksi = Transaksi::count();
        $totalUser = User::count();
        $stokMenipis = $laporanService->getStokMenipis(); // Panggil Service Peba

        return view('dashboard', compact('totalBarang', 'totalTransaksi', 'totalUser', 'stokMenipis'));
    }
}
