<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang    = DB::select("SELECT COUNT(*) AS total FROM barang")[0]->total;
        $totalVendor    = DB::select("SELECT COUNT(*) AS total FROM vendor")[0]->total;
        $totalPengadaan = DB::select("SELECT COUNT(*) AS total FROM pengadaan")[0]->total;
        $totalPenjualan = DB::select("SELECT COUNT(*) AS total FROM penjualan")[0]->total;

        return view('dashboard', compact(
            'totalBarang',
            'totalVendor',
            'totalPengadaan',
            'totalPenjualan'
        ));
    }
}
