@extends('layouts.app')

@section('title', 'Data Role - Toko Handphone')

@section('content')
    <h2>Data Master Role</h2>
    <div style="margin-bottom: 15px;">
        <a href="{{ url('/satuan') }}">Menu Satuan</a> |
        <a href="{{ url('/barang') }}">Menu Barang</a> |
        <a href="{{ url('/vendor') }}">Menu Vendor</a> |
        <a href="{{ url('/role') }}">Menu Role</a> |
        <a href="{{ url('/user') }}">Menu User</a> |
        <a href="{{ url('/margin') }}">Menu Margin</a>
    </div>
    <hr style="margin-bottom: 20px;">

    <a href="{{ url('/role/tambah') }}" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 18px; margin-bottom: 15px;">+ Tambah Role Baru</a>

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
                <th>Nama Role</th>
                <th>Jumlah User</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_role }}</td>
                <td>{{ $row->jumlah_user }} User</td>
                <td>
                    <a href="{{ url('/role/edit/' . $row->idrole) }}">Edit</a> |
                    <a href="{{ url('/role/hapus/' . $row->idrole) }}" onclick="return confirm('Yakin ingin menghapus role ini?');">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
