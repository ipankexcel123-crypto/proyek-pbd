@extends('layouts.app')

@section('title', 'Tambah Satuan - Toko Handphone')

@section('content')
    <h2>Tambah Data Satuan</h2>
    <a href="{{ url('/satuan') }}">&larr; Kembali ke Daftar Satuan</a>
    <br><br>

    <form action="{{ url('/satuan/simpan') }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Nama Satuan</td>
                <td>: <input type="text" name="nama_satuan" class="form-input" required placeholder="Contoh: Unit, Box, Dus"></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:
                    <select name="status" class="form-input" required>
                        <option value="1">Aktif</option>
                        <option value="0">Non-Aktif</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Simpan Data</button></td>
            </tr>
        </table>
    </form>
@endsection
