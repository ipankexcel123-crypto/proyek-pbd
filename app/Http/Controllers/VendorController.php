<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        // Menggunakan View v_vendor_aktif
        $vendors = DB::select("SELECT * FROM v_vendor_aktif ORDER BY idvendor ASC");
        return view('master.vendor.index', compact('vendors'));
    }

    public function create()
    {
        return view('master.vendor.create');
    }

    public function store(Request $request)
    {
        DB::insert("INSERT INTO vendor (nama_vendor, status) VALUES (?, ?)", [
            $request->nama_vendor,
            $request->status ?? 'A'
        ]);

        return redirect('/vendor');
    }

    public function edit($id)
    {
        $vendor = DB::select("SELECT * FROM vendor WHERE idvendor = ?", [$id]);

        if (empty($vendor)) {
            return redirect('/vendor');
        }

        $data = $vendor[0];
        return view('master.vendor.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        DB::update("UPDATE vendor SET nama_vendor = ?, status = ? WHERE idvendor = ?", [
            $request->nama_vendor,
            $request->status ?? 'A',
            $id
        ]);

        return redirect('/vendor');
    }

    public function destroy($id)
    {
        try {
            DB::delete("DELETE FROM vendor WHERE idvendor = ?", [$id]);
            return redirect('/vendor');
        } catch (\Exception $e) {
            return redirect('/vendor')->with('error', 'Gagal menghapus! Vendor ini sudah digunakan pada transaksi pengadaan.');
        }
    }
}
