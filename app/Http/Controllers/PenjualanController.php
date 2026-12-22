<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        // Ambil daftar barang aktif + panggil Stored Function fn_harga_jual() & cek stok terakhir
        $barangs = DB::select("
            SELECT b.idbarang, b.nama, s.nama_satuan, b.harga AS harga_dasar,
                   fn_harga_jual(b.idbarang) AS harga_jual,
                   COALESCE((SELECT stock FROM kartu_stok ks WHERE ks.idbarang = b.idbarang ORDER BY idkartu_stok DESC LIMIT 1), 0) AS stok_tersedia
            FROM barang b
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        // Ambil riwayat transaksi penjualan + detail barang
        $riwayat = DB::select("
            SELECT p.idpenjualan, p.created_at, u.username AS kasir, b.nama AS nama_barang,
                   dp.harga_satuan, dp.jumlah, p.subtotal_nilai, p.ppn, p.total_nilai, m.persen AS margin_persen
            FROM penjualan p
            JOIN detail_penjualan dp ON p.idpenjualan = dp.penjualan_idpenjualan
            JOIN barang b ON dp.idbarang = b.idbarang
            JOIN user u ON p.iduser = u.iduser
            LEFT JOIN margin_penjualan m ON p.idmargin_penjualan = m.idmargin_penjualan
            ORDER BY p.idpenjualan DESC
        ");

        return view('transaksi.penjualan', compact('barangs', 'riwayat'));
    }

    public function store(Request $request)
    {
        $iduser = (int) session('iduser');
        if ($iduser <= 0) {
            return redirect('/login')->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $idbarang   = (int) $request->idbarang;
        $jumlah     = (int) $request->jumlah;
        $persen_ppn = 11.0; // Kunci PPN otomatis 11%

        try {
            // Panggil Stored Procedure sp_catat_penjualan (IN, IN, IN, IN, OUT)
            DB::statement("CALL sp_catat_penjualan(?, ?, ?, ?, @status)", [
                $iduser,
                $idbarang,
                $jumlah,
                $persen_ppn
            ]);

            $statusResult = DB::select("SELECT @status AS status");
            $pesanStatus  = !empty($statusResult) && $statusResult[0]->status
                ? $statusResult[0]->status
                : 'Transaksi penjualan berhasil dicatat!';

            if (stripos($pesanStatus, 'gagal') !== false || stripos($pesanStatus, 'tidak cukup') !== false) {
                return redirect('/penjualan')->with('error', $pesanStatus);
            }

            return redirect('/penjualan')->with('success', $pesanStatus);
        } catch (\Exception $e) {
            return redirect('/penjualan')->with('error', 'Error eksekusi Stored Procedure: ' . $e->getMessage());
        }
    }
}
