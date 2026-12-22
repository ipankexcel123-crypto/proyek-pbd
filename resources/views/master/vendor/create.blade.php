@extends('layouts.app')

@section('title', 'Tambah Vendor - Toko Handfone')

@section('content')
    <h2>Tambah Data Vendor</h2>
    <a href="{{ url('/vendor') }}">&larr; Kembali ke Daftar Vendor</a>
    <br><br>

    <form action="{{ url('/vendor/simpan') }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Nama Vendor</td>
                <td>: <input type="text" name="nama_vendor" class="form-input" required placeholder="Contoh: PT Erajaya Swasembada"></td>
            </tr>
            <tr>
                <td>Badan Hukum</td>
                <td>:
                    <select name="badan_hukum" class="form-input" required>
                        <option value="Y">Ya (PT / CV)</option>
                        <option value="T">Tidak (Perorangan)</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:
                    <select name="status" class="form-input" required>
                        <option value="A">Aktif (A)</option>
                        <option value="N">Non-Aktif (N)</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Simpan Vendor</button></td>
            </tr>
        </table>
    </form>
@endsection
