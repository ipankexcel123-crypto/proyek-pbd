@extends('layouts.app')

@section('title', 'Edit Margin - Toko Handphone')

@section('content')
    <h2>Edit Margin Penjualan</h2>
    <a href="{{ url('/margin') }}">&larr; Kembali ke Daftar Margin</a>
    <br><br>

    <form action="{{ url('/margin/update/' . $data->idmargin_penjualan) }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Persentase Margin (%)</td>
                <td>: <input type="number" step="0.01" name="persen" class="form-input" value="{{ $data->persen }}" required></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:
                    <select name="status" class="form-input" required>
                        <option value="1" {{ ($data->status == 1) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ ($data->status == 0) ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Update Margin</button></td>
            </tr>
        </table>
    </form>
@endsection
