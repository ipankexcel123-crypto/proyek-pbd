<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginController extends Controller
{
    public function index()
    {
        $margins = DB::select("
            SELECT m.idmargin_penjualan, m.persen, m.status, m.created_at, u.username
            FROM margin_penjualan m
            LEFT JOIN user u ON m.iduser = u.iduser
            ORDER BY m.idmargin_penjualan ASC
        ");

        return view('master.margin.index', compact('margins'));
    }

    public function create()
    {
        $users = DB::select("SELECT * FROM user ORDER BY username ASC");
        return view('master.margin.create', compact('users'));
    }

    public function store(Request $request)
    {
        $iduser = $request->iduser;
        if (empty($iduser)) {
            $firstUser = DB::select("SELECT iduser FROM user ORDER BY iduser ASC LIMIT 1");
            $iduser = !empty($firstUser) ? $firstUser[0]->iduser : 1;
        }

        DB::transaction(function () use ($request, $iduser) {
            if ($request->status == 1) {
                DB::update("UPDATE margin_penjualan SET status = 0");
            }

            DB::insert("INSERT INTO margin_penjualan (created_at, persen, status, iduser) VALUES (NOW(), ?, ?, ?)", [
                $request->persen,
                $request->status,
                $iduser
            ]);
        });

        return redirect('/margin')->with('success', 'Data margin berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $margin = DB::select("SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?", [$id]);

        if (empty($margin)) {
            return redirect('/margin');
        }

        $data = $margin[0];
        $users = DB::select("SELECT * FROM user ORDER BY username ASC");

        return view('master.margin.edit', compact('data', 'users'));
    }

    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            if ($request->status == 1) {
                DB::update("UPDATE margin_penjualan SET status = 0");
            }

            if ($request->has('iduser')) {
                DB::update("UPDATE margin_penjualan SET persen = ?, status = ?, iduser = ? WHERE idmargin_penjualan = ?", [
                    $request->persen,
                    $request->status,
                    $request->iduser,
                    $id
                ]);
            } else {
                DB::update("UPDATE margin_penjualan SET persen = ?, status = ? WHERE idmargin_penjualan = ?", [
                    $request->persen,
                    $request->status,
                    $id
                ]);
            }
        });

        return redirect('/margin')->with('success', 'Data margin berhasil diubah!');
    }

    public function aktifkan($id)
    {
        DB::transaction(function () use ($id) {
            DB::update("UPDATE margin_penjualan SET status = 0");
            DB::update("UPDATE margin_penjualan SET status = 1 WHERE idmargin_penjualan = ?", [$id]);
        });

        return redirect('/margin');
    }

    public function destroy($id)
    {
        try {
            DB::delete("DELETE FROM margin_penjualan WHERE idmargin_penjualan = ?", [$id]);
            return redirect('/margin')->with('success', 'Data margin berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect('/margin')->with('error', 'Gagal menghapus! Margin ini sudah digunakan pada transaksi penjualan.');
        }
    }
}
