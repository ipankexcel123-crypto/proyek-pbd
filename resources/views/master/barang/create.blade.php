@extends('layouts.app')

@section('title', 'Tambah Barang - Toko Handphone')

@section('content')
    <h2>Tambah Data Barang</h2>
    <a href="{{ url('/barang') }}">&larr; Kembali ke Daftar Barang</a>
    <br><br>

    <form action="{{ url('/barang/simpan') }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Jenis Barang</td>
                <td>:
                    <select name="jenis" class="form-input" required>
                        <option value="H">Handphone (H)</option>
                        <option value="A">Aksesoris (A)</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td>: <input type="text" name="nama" class="form-input" required placeholder="Contoh: Samsung Galaxy S24"></td>
            </tr>
            <tr>
                <td>Satuan</td>
                <td>:
                    <select name="idsatuan" class="form-input" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($satuans as $sat)
                            <option value="{{ $sat->idsatuan }}">{{ $sat->nama_satuan }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td>Harga Dasar (Rp)</td>
                <td>: <input type="number" name="harga" class="form-input" required placeholder="Contoh: 12000000"></td>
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
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Simpan Barang</button></td>
            </tr>
        </table>
    </form>
@endsection
