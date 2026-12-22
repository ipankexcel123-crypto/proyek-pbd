@extends('layouts.app')

@section('title', 'Edit Vendor - Toko Handphone')

@section('content')
    <h2>Edit Data Vendor</h2>
    <a href="{{ url('/vendor') }}">&larr; Kembali ke Daftar Vendor</a>
    <br><br>

    <form action="{{ url('/vendor/update/' . $data->idvendor) }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Nama Vendor</td>
                <td>: <input type="text" name="nama_vendor" class="form-input" value="{{ $data->nama_vendor }}" required></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:
                    <select name="status" class="form-input" required>
                        <option value="A" {{ ($data->status ?? 'A') == 'A' ? 'selected' : '' }}>Aktif (A)</option>
                        <option value="N" {{ ($data->status ?? '') == 'N' ? 'selected' : '' }}>Non-Aktif (N)</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Update Vendor</button></td>
            </tr>
        </table>
    </form>
@endsection
