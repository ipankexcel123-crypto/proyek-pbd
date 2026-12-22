@extends('layouts.app')

@section('title', 'Tambah Margin - Toko Handphone')

@section('content')
    <h2>Tambah Margin Penjualan</h2>
    <a href="{{ url('/margin') }}">&larr; Kembali ke Daftar Margin</a>
    <br><br>

    <form action="{{ url('/margin/simpan') }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Persentase Margin (%)</td>
                <td>: <input type="number" step="0.01" name="persen" class="form-input" required placeholder="Contoh: 15 atau 10.5"></td>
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
                <td>User Pembuat</td>
                <td>:
                    <select name="iduser" class="form-input" required>
                        @foreach($users as $u)
                            <option value="{{ $u->iduser }}">{{ $u->username }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Simpan Margin</button></td>
            </tr>
        </table>
    </form>
@endsection
