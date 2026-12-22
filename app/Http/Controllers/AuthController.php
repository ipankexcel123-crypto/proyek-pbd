<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('iduser')) {
            return redirect('/');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        if ($username === '' || $password === '') {
            return redirect('/login')->with('error', 'Username dan password wajib diisi.');
        }

        $rows = DB::select("
            SELECT u.iduser, u.username, u.password, u.idrole, r.nama_role
            FROM user u
            JOIN role r ON u.idrole = r.idrole
            WHERE u.username = ?
            LIMIT 1
        ", [$username]);

        if (empty($rows)) {
            return redirect('/login')->with('error', 'Username tidak ditemukan.');
        }

        $user = $rows[0];
        $passwordCocok = password_verify($password, $user->password) || ($password === $user->password);

        if (!$passwordCocok) {
            return redirect('/login')->with('error', 'Password salah.');
        }

        $request->session()->regenerate();
        session([
            'iduser'    => (int) $user->iduser,
            'username'  => $user->username,
            'idrole'    => (int) $user->idrole,
            'nama_role' => $user->nama_role,
        ]);

        return redirect('/')->with('success', 'Selamat datang, ' . $user->username . ' (' . $user->nama_role . ')');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
