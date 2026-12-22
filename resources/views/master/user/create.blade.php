@extends('layouts.app')

@section('title', 'Tambah User - Toko Handphone')

@section('content')
    <h2>Tambah Data User</h2>
    <a href="{{ url('/user') }}">&larr; Kembali ke Daftar User</a>
    <br><br>

    <form action="{{ url('/user/simpan') }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Username</td>
                <td>: <input type="text" name="username" class="form-input" required placeholder="Contoh: kasir_budi"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>: <input type="password" name="password" class="form-input" required placeholder="Masukkan password"></td>
            </tr>
            <tr>
                <td>Role</td>
                <td>:
                    <select name="idrole" class="form-input" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->idrole }}">{{ $r->nama_role }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Simpan User</button></td>
            </tr>
        </table>
    </form>
@endsection
