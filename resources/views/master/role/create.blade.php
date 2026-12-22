@extends('layouts.app')

@section('title', 'Tambah Role - Toko Handphone')

@section('content')
    <h2>Tambah Data Role</h2>
    <a href="{{ url('/role') }}">&larr; Kembali ke Daftar Role</a>
    <br><br>

    <form action="{{ url('/role/simpan') }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Nama Role</td>
                <td>: <input type="text" name="nama_role" class="form-input" required placeholder="Contoh: Admin, Kasir"></td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Simpan Role</button></td>
            </tr>
        </table>
    </form>
@endsection
