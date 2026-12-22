<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        // Ambil daftar barang aktif untuk form stok masuk (khusus Super Admin)
        $barangs = DB::select("SELECT * FROM v_barang WHERE status = 1 ORDER BY nama ASC");

        // Ambil riwayat kartu stok beserta nama barang
        $stoks = DB::select("
            SELECT ks.*, b.nama AS nama_barang
            FROM kartu_stok ks
            JOIN barang b ON ks.idbarang = b.idbarang
            ORDER BY ks.idkartu_stok DESC
        ");

        return view('transaksi.kartu_stok', compact('barangs', 'stoks'));
    }

    public function store(Request $request)
    {
        if ((int) session('idrole') !== 1) {
            return redirect('/kartu-stok')->with('error', 'Akses ditolak: Hanya Super Admin yang dapat menambah stok bypass.');
        }

        $idbarang = (int) $request->idbarang;
        $masuk    = (int) $request->masuk;

        if ($idbarang <= 0 || $masuk <= 0) {
            return redirect('/kartu-stok')->with('error', 'Pilih barang dan masukkan jumlah stok yang valid.');
        }

        try {
            // Cek stok terakhir barang tersebut
            $cek = DB::select("SELECT stock FROM kartu_stok WHERE idbarang = ? ORDER BY idkartu_stok DESC LIMIT 1", [
                $idbarang
            ]);

            $stok_lama = !empty($cek) ? (int) $cek[0]->stock : 0;
            $stok_baru = $stok_lama + $masuk;

            // Jenis transaksi 'M' = Masuk, keluar = 0, idtransaksi = 0 (stok awal manual)
            DB::insert("INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang) VALUES ('M', ?, 0, ?, 0, ?)", [
                $masuk,
                $stok_baru,
                $idbarang
            ]);

            return redirect('/kartu-stok')->with('success', 'Stok masuk (saldo awal) berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect('/kartu-stok')->with('error', 'Gagal menambah stok: ' . $e->getMessage());
        }
    }
}
