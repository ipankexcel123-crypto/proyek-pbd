@extends('layouts.app')

@section('title', 'Transaksi Penjualan - Toko Handphone')

@section('content')
    @php
        // 1 = Super Admin, 2 = Kasir, 3 = Admin (boleh input transaksi), 5 = Owner (read-only)
        $bolehInput = in_array((int) session('idrole'), [1, 2, 3], true);
    @endphp

    <h2>🛒 Transaksi Penjualan (Kasir)</h2>
    <p style="color: #666; margin-bottom: 20px;">Lakukan transaksi penjualan barang ke pelanggan. Stok barang akan otomatis berkurang.</p>

    @if(session('success'))
        <p style="color: #067647; font-weight: 600; margin-bottom: 15px;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: #b42318; font-weight: 600; margin-bottom: 15px;">{{ session('error') }}</p>
    @endif

    @if($bolehInput)
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 30px;">
            <form action="{{ url('/penjualan/simpan') }}" method="POST">
                @csrf
                <table style="width: 100%; max-width: 800px; border-collapse: separate; border-spacing: 0 12px;">
                    <tr>
                        <td width="20%">Kasir / Petugas</td>
                        <td>:
                            <span style="display: inline-block; background: #e0e7ff; color: #1e40af; padding: 6px 14px; border-radius: 6px; font-weight: 700; font-size: 14px;">
                                👤 {{ session('username') }} ({{ session('nama_role') }})
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Pilih Barang</td>
                        <td>:
                            <select name="idbarang" class="form-input" style="width: 80%;" required>
                                <option value="">-- Pilih Handphone / Aksesoris --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->idbarang }}">
                                        {{ $b->nama }} | Harga Jual: Rp {{ number_format($b->harga_jual, 0, ',', '.') }} | Stok: {{ $b->stok_tersedia }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Jumlah Beli</td>
                        <td>: <input type="number" name="jumlah" class="form-input" min="1" value="1" style="width: 80%;" required></td>
                    </tr>
                    <tr>
                        <td>PPN (%)</td>
                        <td>: <input type="text" name="persen_ppn" class="form-input" value="11" readonly onfocus="this.blur()" style="width: 80%; background-color: #f1f5f9; color: #334155; font-weight: 700; cursor: default; pointer-events: none;" required></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><br><button type="submit" class="btn btn-blue" style="padding: 10px 20px; width: auto; font-size: 16px;">Proses Transaksi Penjualan</button></td>
                    </tr>
                </table>
            </form>
        </div>
    @else
        <div style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-size: 13.5px;">
            ℹ️ Anda masuk sebagai <strong>{{ session('nama_role') }}</strong> (mode pantau). Form input transaksi penjualan dinonaktifkan.
        </div>
    @endif

    <hr style="border: 1px solid #ddd; margin-bottom: 20px;">

    <h3>📋 Riwayat Transaksi Penjualan</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID Nota</th>
                <th>Waktu</th>
                <th>Kasir</th>
                <th>Barang</th>
                <th>Harga Jual Satuan</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>PPN</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @if(count($riwayat) > 0)
                @foreach($riwayat as $row)
                <tr>
                    <td>#{{ $row->idpenjualan }}</td>
                    <td>{{ $row->created_at }}</td>
                    <td>{{ $row->kasir }}</td>
                    <td><b>{{ $row->nama_barang }}</b></td>
                    <td>Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td>Rp {{ number_format($row->subtotal_nilai, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($row->ppn, 0, ',', '.') }}</td>
                    <td style="background-color: #e8f5e9;"><b>Rp {{ number_format($row->total_nilai, 0, ',', '.') }}</b></td>
                </tr>
                @endforeach
            @else
                <tr><td colspan="9" style="text-align: center;">Belum ada riwayat penjualan.</td></tr>
            @endif
        </tbody>
    </table>
@endsection
