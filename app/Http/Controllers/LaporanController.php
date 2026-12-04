<?php
namespace App\Http\Controllers;
use App\Services\LaporanService;

class LaporanController extends Controller
{
    public function index(LaporanService $laporanService) {
        $stokMenipis = $laporanService->getStokMenipis();
        $riwayat = $laporanService->getRiwayatTransaksi();
        return view('laporan.index', compact('stokMenipis', 'riwayat'));
    }
}
