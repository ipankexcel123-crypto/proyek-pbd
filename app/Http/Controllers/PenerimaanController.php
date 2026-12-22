<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    private function getLoggedInUserId(): int
    {
        $sessionUser = session('user');

        if (is_array($sessionUser) && isset($sessionUser['iduser'])) {
            return (int) $sessionUser['iduser'];
        }

        if (is_object($sessionUser) && isset($sessionUser->iduser)) {
            return (int) $sessionUser->iduser;
        }

        return (int) (session('iduser') ?? session('user_id') ?? session('id_user') ?? 0);
    }

    public function index()
    {
        $pendings = DB::select("SELECT * FROM v_pengadaan_pending ORDER BY idpengadaan DESC, nama_barang ASC");
        $riwayat  = DB::select("
            SELECT
                dp.iddetail_penerimaan,
                pn.idpenerimaan,
                pn.created_at AS tanggal_terima,
                pn.idpengadaan,
                u.username AS admin_penerima,
                v.nama_vendor,
                b.nama AS nama_barang,
                dp.jumlah_terima AS jumlah_diterima,
                COALESCE(
                    (
                        SELECT ks.stock
                        FROM kartu_stok ks
                        WHERE ks.jenis_transaksi = 'M'
                          AND ks.idtransaksi = pn.idpenerimaan
                          AND ks.idbarang = dp.barang_idbarang
                        ORDER BY ks.idkartu_stok DESC
                        LIMIT 1
                    ),
                    (
                        SELECT ks2.stock
                        FROM kartu_stok ks2
                        WHERE ks2.idbarang = dp.barang_idbarang
                        ORDER BY ks2.idkartu_stok DESC
                        LIMIT 1
                    ),
                    0
                ) AS stok_akhir
            FROM detail_penerimaan dp
            JOIN penerimaan pn ON dp.idpenerimaan = pn.idpenerimaan
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            LEFT JOIN pengadaan p ON pn.idpengadaan = p.idpengadaan
            LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
            LEFT JOIN user u ON pn.iduser = u.iduser
            ORDER BY dp.iddetail_penerimaan DESC
        ");

        return view('transaksi.penerimaan', compact('pendings', 'riwayat'));
    }

    public function store(Request $request)
    {
        $idpengadaan   = (int) $request->idpengadaan;
        $idbarang      = (int) $request->idbarang;
        $iduser        = $this->getLoggedInUserId();
        $jumlah_datang = (int) $request->jumlah_datang;

        if ($iduser <= 0) {
            return redirect('/login')->with('error', 'Sesi login tidak ditemukan, silakan login kembali.');
        }

        try {
            DB::statement("CALL sp_catat_penerimaan(?, ?, ?, ?, @status)", [
                $idpengadaan,
                $idbarang,
                $iduser,
                $jumlah_datang
            ]);

            $statusResult = DB::select("SELECT @status AS status");
            $pesanStatus  = !empty($statusResult) && $statusResult[0]->status
                ? $statusResult[0]->status
                : 'Penerimaan barang berhasil dicatat!';

            if (stripos($pesanStatus, 'gagal') !== false) {
                return redirect('/penerimaan')->with('error', $pesanStatus);
            }

            return redirect('/penerimaan')->with('success', $pesanStatus);
        } catch (\Exception $e) {
            return redirect('/penerimaan')->with('error', 'Error eksekusi: ' . $e->getMessage());
        }
    }

    public function storeBatch(Request $request)
    {
        $iduser   = $this->getLoggedInUserId();
        $selected = $request->input('selected', []);
        $items    = $request->input('items', []);

        if ($iduser <= 0) {
            return redirect('/login')->with('error', 'Sesi login tidak ditemukan, silakan login kembali.');
        }

        if (empty($selected)) {
            return redirect('/penerimaan')->with('error', 'Centang minimal 1 barang yang ingin diterima sekaligus!');
        }

        try {
            $jumlahJenis = 0;
            $totalUnit   = 0;

            DB::transaction(function () use ($iduser, $selected, $items, &$jumlahJenis, &$totalUnit) {
                foreach ($selected as $idx) {
                    if (!isset($items[$idx])) {
                        continue;
                    }

                    $idpengadaan   = (int) ($items[$idx]['idpengadaan'] ?? 0);
                    $idbarang      = (int) ($items[$idx]['idbarang'] ?? 0);
                    $jumlah_datang = (int) ($items[$idx]['jumlah_datang'] ?? 0);

                    if ($idpengadaan <= 0 || $idbarang <= 0 || $jumlah_datang <= 0) {
                        throw new \Exception('Jumlah penerimaan pada salah satu barang yang dicentang tidak valid.');
                    }

                    DB::statement("CALL sp_catat_penerimaan(?, ?, ?, ?, @status)", [
                        $idpengadaan,
                        $idbarang,
                        $iduser,
                        $jumlah_datang
                    ]);

                    $statusResult = DB::select("SELECT @status AS status");
                    $pesanStatus  = !empty($statusResult) && $statusResult[0]->status
                        ? $statusResult[0]->status
                        : '';

                    if (stripos($pesanStatus, 'gagal') !== false) {
                        throw new \Exception($pesanStatus);
                    }

                    $jumlahJenis++;
                    $totalUnit += $jumlah_datang;
                }
            });

            return redirect('/penerimaan')->with(
                'success',
                "Berhasil menerima {$jumlahJenis} jenis barang sekaligus (total {$totalUnit} unit masuk ke Kartu Stok)."
            );
        } catch (\Exception $e) {
            return redirect('/penerimaan')->with('error', $e->getMessage());
        }
    }
}
