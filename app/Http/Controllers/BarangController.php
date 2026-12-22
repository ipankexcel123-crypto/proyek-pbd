<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = DB::select("SELECT * FROM v_barang ORDER BY idbarang ASC");
        return view('master.barang.index', compact('barangs'));
    }

    public function create()
    {
        $satuans = DB::select("SELECT * FROM satuan WHERE status = 1");
        return view('master.barang.create', compact('satuans'));
    }

    public function store(Request $request)
    {
        DB::insert("INSERT INTO barang (jenis, nama, idsatuan, status, harga) VALUES (?, ?, ?, ?, ?)", [
            $request->jenis,
            $request->nama,
            $request->idsatuan,
            $request->status,
            $request->harga
        ]);

        return redirect('/barang')->with('success', 'Data barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = DB::select("SELECT * FROM barang WHERE idbarang = ?", [$id]);

        if (empty($barang)) {
            return redirect('/barang');
        }

        $data = $barang[0];
        $satuans = DB::select("SELECT * FROM satuan WHERE status = 1");

        return view('master.barang.edit', compact('data', 'satuans'));
    }

    public function update(Request $request, $id)
    {
        // Hanya Super Admin (1) yang boleh mengubah harga; selain itu harga tetap dikunci
        if ((int) session('idrole') === 1) {
            DB::update("UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?, harga = ?, status = ? WHERE idbarang = ?", [
                $request->jenis,
                $request->nama,
                $request->idsatuan,
                $request->harga,
                $request->status,
                $id
            ]);
        } else {
            DB::update("UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?, status = ? WHERE idbarang = ?", [
                $request->jenis,
                $request->nama,
                $request->idsatuan,
                $request->status,
                $id
            ]);
        }

        return redirect('/barang')->with('success', 'Data barang berhasil diubah!');
    }

    public function destroy($id)
    {
        try {
            DB::delete("DELETE FROM barang WHERE idbarang = ?", [$id]);
            return redirect('/barang')->with('success', 'Data barang berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect('/barang')->with('error', 'Gagal menghapus! Barang ini mungkin sudah tercatat dalam transaksi atau kartu stok.');
        }
    }
}
