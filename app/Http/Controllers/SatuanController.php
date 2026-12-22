<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        // Query murni menggunakan View v_satuan
        $satuans = DB::select("SELECT * FROM v_satuan");
        return view('master.satuan.index', compact('satuans'));
    }

    public function create()
    {
        return view('master.satuan.create');
    }

    public function store(Request $request)
    {
        DB::insert("INSERT INTO satuan (nama_satuan, status) VALUES (?, ?)", [
            $request->nama_satuan,
            $request->status
        ]);

        return redirect('/satuan')->with('success', 'Data satuan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $satuan = DB::select("SELECT * FROM satuan WHERE idsatuan = ?", [$id]);

        if (empty($satuan)) {
            return redirect('/satuan');
        }

        $data = $satuan[0];
        return view('master.satuan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        DB::update("UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?", [
            $request->nama_satuan,
            $request->status,
            $id
        ]);

        return redirect('/satuan')->with('success', 'Data satuan berhasil diubah!');
    }

    public function destroy($id)
    {
        try {
            DB::delete("DELETE FROM satuan WHERE idsatuan = ?", [$id]);
            return redirect('/satuan')->with('success', 'Data satuan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect('/satuan')->with('error', 'Gagal menghapus! Satuan ini mungkin sedang digunakan pada data barang.');
        }
    }
}
