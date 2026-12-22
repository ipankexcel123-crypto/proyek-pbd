<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        // Mengambil data dari View v_user sesuai alias kolom yang ada di database
        $users = DB::select("SELECT * FROM v_user ORDER BY iduse ASC");
        return view('master.user.index', compact('users'));
    }

    public function create()
    {
        // Ambil daftar role untuk dropdown
        $roles = DB::select("SELECT * FROM role ORDER BY nama_role ASC");
        return view('master.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        DB::insert("INSERT INTO user (username, password, idrole) VALUES (?, ?, ?)", [
            $request->username,
            $request->password,
            $request->idrole
        ]);

        return redirect('/user')->with('success', 'Data user berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = DB::select("SELECT * FROM user WHERE iduser = ?", [$id]);

        if (empty($user)) {
            return redirect('/user');
        }

        $data = $user[0];
        $roles = DB::select("SELECT * FROM role ORDER BY nama_role ASC");

        return view('master.user.edit', compact('data', 'roles'));
    }

    public function update(Request $request, $id)
    {
        DB::update("UPDATE user SET username = ?, password = ?, idrole = ? WHERE iduser = ?", [
            $request->username,
            $request->password,
            $request->idrole,
            $id
        ]);

        return redirect('/user')->with('success', 'Data user berhasil diubah!');
    }

    public function destroy($id)
    {
        try {
            DB::delete("DELETE FROM user WHERE iduser = ?", [$id]);
            return redirect('/user')->with('success', 'Data user berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect('/user')->with('error', 'Gagal menghapus! User ini mungkin sudah tercatat pada transaksi.');
        }
    }
}
