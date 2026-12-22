@extends('layouts.app')

@section('title', 'Edit Barang - Toko Handphone')

@section('content')
    <h2>Edit Data Barang</h2>
    <a href="{{ url('/barang') }}">&larr; Kembali ke Daftar Barang</a>
    <br><br>

    <form action="{{ url('/barang/update/' . $data->idbarang) }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Jenis Barang</td>
                <td>:
                    <select name="jenis" class="form-input" required>
                        <option value="H" {{ ($data->jenis == 'H') ? 'selected' : '' }}>Handphone (H)</option>
                        <option value="A" {{ ($data->jenis == 'A') ? 'selected' : '' }}>Aksesoris (A)</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td>: <input type="text" name="nama" class="form-input" value="{{ $data->nama }}" required></td>
            </tr>
            <tr>
                <td>Satuan</td>
                <td>:
                    <select name="idsatuan" class="form-input" required>
                        @foreach($satuans as $sat)
                            <option value="{{ $sat->idsatuan }}" {{ ($sat->idsatuan == $data->idsatuan) ? 'selected' : '' }}>
                                {{ $sat->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td>Harga Dasar (Rp)</td>
                <td>: <input type="number" name="harga" class="form-input" value="{{ $data->harga }}" required></td>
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
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Update Barang</button></td>
            </tr>
        </table>
    </form>
@endsection
