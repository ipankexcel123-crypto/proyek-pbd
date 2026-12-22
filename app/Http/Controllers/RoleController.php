<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        // Mengambil data dari View v_role (sudah menghitung jumlah_user secara otomatis)
        $roles = DB::select("SELECT * FROM v_role ORDER BY idrole ASC");
        return view('master.role.index', compact('roles'));
    }

    public function create()
    {
        return view('master.role.create');
    }

    public function store(Request $request)
    {
        DB::insert("INSERT INTO role (nama_role) VALUES (?)", [
            $request->nama_role
        ]);

        return redirect('/role')->with('success', 'Data role berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $role = DB::select("SELECT * FROM role WHERE idrole = ?", [$id]);

        if (empty($role)) {
            return redirect('/role');
        }

        $data = $role[0];
        return view('master.role.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        DB::update("UPDATE role SET nama_role = ? WHERE idrole = ?", [
            $request->nama_role,
            $id
        ]);

        return redirect('/role')->with('success', 'Data role berhasil diubah!');
    }

    public function destroy($id)
    {
        try {
            DB::delete("DELETE FROM role WHERE idrole = ?", [$id]);
            return redirect('/role')->with('success', 'Data role berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect('/role')->with('error', 'Gagal menghapus! Role ini masih digunakan oleh data user.');
        }
    }
}
