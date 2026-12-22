<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $vendors = DB::select("SELECT * FROM v_vendor_aktif ORDER BY nama_vendor ASC");
        $barangs = DB::select("SELECT * FROM barang WHERE status = 1 ORDER BY nama ASC");

        $riwayat = DB::select("
            SELECT p.idpengadaan, p.timestamp, u.username AS admin, v.nama_vendor,
                   b.nama AS nama_barang, dp.harga_satuan, dp.jumlah, dp.sub_total, p.total_nilai
            FROM pengadaan p
            JOIN detail_pengadaan dp ON p.idpengadaan = dp.idpengadaan
            JOIN user u ON p.user_iduser = u.iduser
            JOIN vendor v ON p.vendor_idvendor = v.idvendor
            JOIN barang b ON dp.idbarang = b.idbarang
            ORDER BY p.idpengadaan DESC, b.nama ASC
        ");

        return view('transaksi.pengadaan', compact('vendors', 'barangs', 'riwayat'));
    }

    public function store(Request $request)
    {
        $iduser = (int) session('iduser');
        if ($iduser <= 0) {
            return redirect('/login')->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $idvendor  = (int)$request->idvendor;
        $idbarangs =$request->idbarang ?? [];
        $jumlahs   =$request->jumlah ?? [];

        // Ambil harga paten & validasi barang milik vendor yang dipilih
        $rowsBarang = DB::select(
            "SELECT idbarang, harga FROM barang WHERE status = 1 AND idvendor = ?",
            [$idvendor]
        );
        $hargaPaten = [];
        foreach ($rowsBarang as $b) {$hargaPaten[(int) $b->idbarang] = (int)$b->harga;
        }

        $items = [];
        foreach ($idbarangs as $index =>$idbarang) {
            $idb = (int)$idbarang;
            $qty = (int) ($jumlahs[$index] ?? 0);

            if ($idb > 0 && $qty > 0 && isset($hargaPaten[$idb])) {$items[] = [
                    'idbarang'   => $idb,
                    'jumlah'     => $qty,
                    'harga_beli' => $hargaPaten[$idb],
                ];
            }
        }

        if (empty($items)) {
            return redirect('/pengadaan')->with('error', 'Minimal harus memilih 1 barang yang sesuai dengan vendor!');
        }

        try {
            DB::transaction(function () use ($iduser, $idvendor,$items) {
                DB::statement("CALL sp_catat_pengadaan(?, ?, ?, @status)", [
                    $iduser,$idvendor,
                    json_encode($items)
                ]);
            });

            $statusResult = DB::select("SELECT @status AS status");
            $pesanStatus  = !empty($statusResult) &&$statusResult[0]->status
                ? $statusResult[0]->status
                : 'Transaksi pengadaan berhasil disimpan!';

            if (stripos($pesanStatus, 'gagal') !== false) {
                return redirect('/pengadaan')->with('error', $pesanStatus);
            }

            return redirect('/pengadaan')->with('success', $pesanStatus);
        } catch (\Exception $e) {
            return redirect('/pengadaan')->with('error', 'Error eksekusi: ' . $e->getMessage());
        }
    }
}
