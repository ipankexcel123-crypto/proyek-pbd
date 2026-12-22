@extends('layouts.app')

@section('title', 'Margin Penjualan - Toko Handphone')

@section('content')
    <h2>Data Margin Penjualan</h2>
    <p style="color: #64748b; margin-bottom: 15px;">Hanya satu margin yang boleh aktif dalam satu waktu.</p>

    <a href="{{ url('/margin/tambah') }}" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 18px; margin-bottom: 15px;">+ Tambah Margin Baru</a>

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
                <th>Persentase Margin (%)</th>
                <th>Status</th>
                <th>Dibuat Oleh</th>
                <th>Waktu Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($margins as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->persen }} %</td>
                <td>
                    @if($row->status == 1)
                        <span style="color: #067647; font-weight: 700;">Aktif</span>
                    @else
                        <span style="color: #64748b;">Tidak Aktif</span>
                    @endif
                </td>
                <td>{{ $row->username }}</td>
                <td>{{ $row->created_at }}</td>
                <td>
                    @if($row->status != 1)
                        <a href="{{ url('/margin/aktifkan/' . $row->idmargin_penjualan) }}"
                           onclick="return confirm('Aktifkan margin {{ $row->persen }}%? Margin yang sedang aktif akan otomatis dinonaktifkan.');"
                           style="color: #067647; font-weight: 600;">Aktifkan</a> |
                    @endif
                    <a href="{{ url('/margin/edit/' . $row->idmargin_penjualan) }}">Edit</a> |
                    <a href="{{ url('/margin/hapus/' . $row->idmargin_penjualan) }}" onclick="return confirm('Yakin ingin menghapus margin ini?');">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
