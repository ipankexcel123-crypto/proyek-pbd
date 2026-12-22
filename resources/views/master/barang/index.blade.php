@extends('layouts.app')

@section('title', 'Data Barang - Toko Handphone')

@section('content')
    <h2>Data Master Barang (Handphone & Aksesoris)</h2>
    <div style="margin-bottom: 15px;">
        <a href="{{ url('/satuan') }}">Menu Satuan</a> |
        <a href="{{ url('/barang') }}">Menu Barang</a> |
        <a href="{{ url('/vendor') }}">Menu Vendor</a> |
        <a href="{{ url('/role') }}">Menu Role</a> |
        <a href="{{ url('/user') }}">Menu User</a> |
        <a href="{{ url('/margin') }}">Menu Margin</a>
    </div>
    <hr style="margin-bottom: 20px;">

    <a href="{{ url('/barang/tambah') }}" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 18px; margin-bottom: 15px;">+ Tambah Barang Baru</a>

    @if(session('success'))
        <p style="color: #067647; font-weight: 600; margin-bottom: 10px;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: #b42318; font-weight: 600; margin-bottom: 10px;">{{ session('error') }}</p>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Harga Beli / Dasar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($row->jenis == 'H')
                        Handphone (H)
                    @elseif($row->jenis == 'A')
                        Aksesoris (A)
                    @else
                        {{ $row->jenis }}
                    @endif
                </td>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->nama_satuan }}</td>
                <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                <td>{{ ($row->status == 1) ? 'Aktif' : 'Non-Aktif' }}</td>
                <td>
                    <a href="{{ url('/barang/edit/' . $row->idbarang) }}">Edit</a> |
                    <a href="{{ url('/barang/hapus/' . $row->idbarang) }}" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
