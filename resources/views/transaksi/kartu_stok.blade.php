@extends('layouts.app')

@section('title', 'Kartu Stok - Toko Handfone')

@section('content')
    @php
        $isSuperAdmin = ((int) session('idrole') === 1);
    @endphp

    @if(session('success'))
        <p style="color: #067647; font-weight: 600; margin-bottom: 15px;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: #b42318; font-weight: 600; margin-bottom: 15px;">{{ session('error') }}</p>
    @endif

    @if($isSuperAdmin)
        <h3>📦 Input Stok Masuk (Saldo Awal / Bypass)</h3>
        <p style="color: #666; margin-bottom: 20px;">Khusus Super Admin: gunakan form ini untuk memasukkan saldo awal toko atau penyesuaian stok tanpa melalui Pengadaan Vendor.</p>

        <form action="{{ url('/kartu-stok/simpan') }}" method="POST" style="margin-bottom: 30px; background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #ddd;">
            @csrf
            <table style="width: 100%; max-width: 600px; border-collapse: separate; border-spacing: 0 12px;">
                <tr>
                    <td style="font-weight: bold;" width="30%">Petugas</td>
                    <td>:
                        <span style="display: inline-block; background: #e0e7ff; color: #1e40af; padding: 6px 14px; border-radius: 6px; font-weight: 700; font-size: 13.5px;">
                            👤 {{ session('username') }} ({{ session('nama_role') }})
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Pilih Barang</td>
                    <td>:
                        <select name="idbarang" class="form-input" style="width: 80%;" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->idbarang }}">{{ $b->nama }} ({{ $b->nama_satuan }})</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Jumlah Masuk</td>
                    <td>:
                        <input type="number" name="masuk" class="form-input" min="1" required placeholder="Contoh: 10" style="width: 80%;">
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <br><button type="submit" class="btn btn-blue" style="padding: 10px 20px; background-color: #28a745; width: auto;">Tambah Stok Masuk</button>
                    </td>
                </tr>
            </table>
        </form>

        <hr style="border: 1px solid #ddd; margin-bottom: 20px;">
    @else
        <div style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px;">
            ℹ️ Penambahan stok barang masuk wajib dilakukan melalui transaksi <strong>Pengadaan → Penerimaan</strong>. Halaman ini menampilkan riwayat mutasi keluar-masuk stok.
        </div>
    @endif

    <h3>📋 Riwayat Mutasi Kartu Stok</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID Kartu</th>
                <th>Waktu</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Sisa Stok</th>
                <th>ID Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @if(count($stoks) > 0)
                @foreach($stoks as $row)
                <tr>
                    <td>{{ $row->idkartu_stok }}</td>
                    <td>{{ $row->created_at }}</td>
                    <td><b>{{ $row->nama_barang }}</b></td>
                    <td>
                        @if($row->jenis_transaksi == 'M')
                            <span style="color: #28a745; font-weight: bold;">Masuk (M)</span>
                        @elseif($row->jenis_transaksi == 'R')
                            <span style="color: #d97706; font-weight: bold;">Retur Barang (R)</span>
                        @else
                            <span style="color: #dc3545; font-weight: bold;">Keluar Penjualan (K)</span>
                        @endif
                    </td>
                    <td>{{ $row->masuk }}</td>
                    <td>{{ $row->keluar }}</td>
                    <td style="background-color: #e8f5e9;"><b>{{ $row->stock }}</b></td>
                    <td>{{ $row->idtransaksi == 0 ? '-' : $row->idtransaksi }}</td>
                </tr>
                @endforeach
            @else
                <tr><td colspan="8" style="text-align: center;">Belum ada riwayat mutasi stok.</td></tr>
            @endif
        </tbody>
    </table>
@endsection
