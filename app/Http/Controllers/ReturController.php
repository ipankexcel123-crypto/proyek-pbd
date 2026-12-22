<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    public function index()
    {
        // Daftar barang yang sudah diterima dan masih memiliki sisa kuota untuk diretur (murni Raw SQL)
        $diterima = DB::select("
            SELECT
                dp.iddetail_penerimaan,
                pn.idpenerimaan,
                pn.created_at AS tanggal_terima,
                pg.idpengadaan,
                v.nama_vendor,
                b.idbarang,
                b.nama AS nama_barang,
                dp.jumlah_terima,
                COALESCE(ret.total_retur, 0) AS sudah_diretur,
                (dp.jumlah_terima - COALESCE(ret.total_retur, 0)) AS sisa_bisa_retur,
                COALESCE((
                    SELECT ks.stock
                    FROM kartu_stok ks
                    WHERE ks.idbarang = dp.barang_idbarang
                    ORDER BY ks.idkartu_stok DESC
                    LIMIT 1
                ), 0) AS stok_tersedia
            FROM detail_penerimaan dp
            JOIN penerimaan pn ON dp.idpenerimaan = pn.idpenerimaan
            JOIN pengadaan pg ON pn.idpengadaan = pg.idpengadaan
            JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            LEFT JOIN (
                SELECT iddetail_penerimaan, SUM(jumlah) AS total_retur
                FROM detail_retur
                GROUP BY iddetail_penerimaan
            ) ret ON ret.iddetail_penerimaan = dp.iddetail_penerimaan
            WHERE (dp.jumlah_terima - COALESCE(ret.total_retur, 0)) > 0
            ORDER BY pn.idpenerimaan DESC, dp.iddetail_penerimaan DESC
        ");

        // Riwayat transaksi retur barang (murni Raw SQL)
        $riwayat = DB::select("
            SELECT
                r.idretur,
                r.created_at AS tanggal_retur,
                pg.idpengadaan,
                u.username AS petugas,
                v.nama_vendor,
                b.nama AS nama_barang,
                dr.jumlah,
                dr.alasan
            FROM retur r
            JOIN detail_retur dr ON r.idretur = dr.idretur
            JOIN detail_penerimaan dp ON dr.iddetail_penerimaan = dp.iddetail_penerimaan
            JOIN penerimaan pn ON r.idpenerimaan = pn.idpenerimaan
            JOIN pengadaan pg ON pn.idpengadaan = pg.idpengadaan
            JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            JOIN user u ON r.iduser = u.iduser
            ORDER BY r.idretur DESC, dr.iddetail_retur DESC
        ");

        return view('transaksi.retur', compact('diterima', 'riwayat'));
    }

    public function store(Request $request)
    {
        $iduser = (int) session('iduser');
        if ($iduser <= 0) {
            return redirect('/login')->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!in_array((int) session('idrole'), [1, 3, 4], true)) {
            return redirect('/retur')->with('error', 'Akses ditolak: Role Anda tidak memiliki izin mencatat retur barang.');
        }

        $iddetailPenerimaan = (int) $request->iddetail_penerimaan;
        $jumlah             = (int) $request->jumlah;
        $alasan             = mb_substr(trim((string) $request->alasan), 0, 200);

        if ($iddetailPenerimaan <= 0 || $jumlah <= 0) {
            return redirect('/retur')->with('error', 'Jumlah retur harus minimal 1.');
        }

        if ($alasan === '') {
            return redirect('/retur')->with('error', 'Alasan retur wajib diisi.');
        }

        // Validasi data penerimaan asal (murni Raw SQL)
        $detail = DB::select("
            SELECT dp.iddetail_penerimaan, dp.idpenerimaan, dp.barang_idbarang, dp.jumlah_terima,
                   COALESCE((
                       SELECT SUM(dr.jumlah)
                       FROM detail_retur dr
                       WHERE dr.iddetail_penerimaan = dp.iddetail_penerimaan
                   ), 0) AS sudah_diretur
            FROM detail_penerimaan dp
            WHERE dp.iddetail_penerimaan = ?
            LIMIT 1
        ", [$iddetailPenerimaan]);

        if (empty($detail)) {
            return redirect('/retur')->with('error', 'Data penerimaan barang tidak ditemukan.');
        }

        $rowDetail     = $detail[0];
        $sisaBisaRetur = (int) $rowDetail->jumlah_terima - (int) $rowDetail->sudah_diretur;

        if ($jumlah > $sisaBisaRetur) {
            return redirect('/retur')->with('error', "Jumlah retur melebihi sisa barang yang diterima (maksimal {$sisaBisaRetur}).");
        }

        // Pastikan stok gudang saat ini cukup agar kartu_stok tidak minus
        $cekStok = DB::select("
            SELECT stock FROM kartu_stok
            WHERE idbarang = ?
            ORDER BY idkartu_stok DESC
            LIMIT 1
        ", [$rowDetail->barang_idbarang]);

        $stokTersedia = !empty($cekStok) ? (int) $cekStok[0]->stock : 0;

        if ($jumlah > $stokTersedia) {
            return redirect('/retur')->with('error', "Stok gudang tidak mencukupi untuk retur (stok tersedia saat ini: {$stokTersedia}).");
        }

        try {
            DB::beginTransaction();

            // 1. Simpan header retur
            DB::insert("INSERT INTO retur (idpenerimaan, iduser) VALUES (?, ?)", [
                $rowDetail->idpenerimaan,
                $iduser
            ]);

            $idreturRow = DB::select("SELECT LAST_INSERT_ID() AS id");
            $idretur    = (int) $idreturRow[0]->id;

            // 2. Simpan detail_retur -> trigger trg_detail_retur_insert otomatis memotong kartu_stok (jenis 'R')
            DB::insert("INSERT INTO detail_retur (jumlah, alasan, idretur, iddetail_penerimaan) VALUES (?, ?, ?, ?)", [
                $jumlah,
                $alasan,
                $idretur,
                $iddetailPenerimaan
            ]);

            DB::commit();

            return redirect('/retur')->with('success', 'Retur barang berhasil dicatat dan stok gudang otomatis dikurangi!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/retur')->with('error', 'Gagal memproses retur: ' . $e->getMessage());
        }
    }
}
