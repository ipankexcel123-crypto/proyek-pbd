@extends('layouts.app')

@section('title', 'Retur Barang - Toko Handfone')

@section('content')
    @php
        // 1 = Super Admin, 3 = Admin, 4 = Staff Gudang (boleh input), 5 = Owner (read-only)
        $bolehInput = in_array((int) session('idrole'), [1, 3, 4], true);
    @endphp

    <style>
        .table-retur {
            width: 100%;
            border-collapse: collapse;
        }
        .table-retur th,
        .table-retur td {
            padding: 10px 8px;
            font-size: 13.5px;
            vertical-align: middle;
        }
        .table-retur th.col-center,
        .table-retur td.col-center {
            text-align: center;
            white-space: nowrap;
        }
        .input-jml-retur {
            width: 60px;
            padding: 6px 4px;
            font-size: 13px;
            text-align: center;
        }
        .input-alasan-retur {
            width: 170px;
            padding: 6px 8px;
            font-size: 13px;
        }
        .btn-retur {
            padding: 6px 12px;
            background-color: #d97706;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }
        .btn-retur:hover {
            background-color: #b45309;
        }
        .petugas-bar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 13.5px;
        }
    </style>

    <h3>↩️ Pengajuan Retur Barang ke Vendor</h3>
    <p style="color: #666; margin-bottom: 14px;">Pilih barang dari riwayat penerimaan yang rusak atau tidak sesuai untuk dikembalikan ke vendor. Stok di Kartu Stok akan otomatis terpotong.</p>

    @if(session('success'))
        <p style="color: #067647; font-weight: 600; margin-bottom: 15px;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: #b42318; font-weight: 600; margin-bottom: 15px;">{{ session('error') }}</p>
    @endif

    @if(!$bolehInput)
        <div style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 13.5px;">
            ℹ️ Anda masuk sebagai <strong>{{ session('nama_role') }}</strong> (mode pantau). Input retur barang dinonaktifkan.
        </div>
    @else
        <div class="petugas-bar">
            <span style="font-weight: 600;">Petugas Retur:</span>
            <span style="background: #e0e7ff; color: #1e40af; padding: 4px 10px; border-radius: 6px; font-weight: 700;">
                👤 {{ session('username') }} ({{ session('nama_role') }})
            </span>
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table class="data-table table-retur">
            <thead>
                <tr>
                    <th class="col-center">Waktu Terima</th>
                    <th class="col-center">Nota Pengadaan</th>
                    <th>Vendor</th>
                    <th>Barang</th>
                    <th class="col-center">Diterima</th>
                    <th class="col-center">Diretur</th>
                    <th class="col-center">Stok Gudang</th>
                    @if($bolehInput)
                        <th class="col-center">Jml Retur</th>
                        <th>Alasan Retur</th>
                        <th class="col-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @if(count($diterima) > 0)
                    @foreach($diterima as $row)
                        @php
                            $maksRetur = min((int) $row->sisa_bisa_retur, (int) $row->stok_tersedia);
                            $formId = 'form-retur-' . $row->iddetail_penerimaan;
                        @endphp
                        <tr>
                            <td class="col-center">{{ $row->tanggal_terima }}</td>
                            <td class="col-center"><b>#{{ $row->idpengadaan }}</b></td>
                            <td>{{ $row->nama_vendor }}</td>
                            <td><b>{{ $row->nama_barang }}</b></td>
                            <td class="col-center">{{ $row->jumlah_terima }}</td>
                            <td class="col-center" style="color: #d97706; font-weight: bold;">{{ $row->sudah_diretur }}</td>
                            <td class="col-center"><b>{{ $row->stok_tersedia }}</b></td>

                            @if($bolehInput)
                                @if($maksRetur > 0)
                                    <td class="col-center">
                                        <input type="number"
                                               name="jumlah"
                                               form="{{ $formId }}"
                                               class="form-input input-jml-retur"
                                               min="1"
                                               max="{{ $maksRetur }}"
                                               value="1"
                                               required>
                                    </td>
                                    <td>
                                        <input type="text"
                                               name="alasan"
                                               form="{{ $formId }}"
                                               class="form-input input-alasan-retur"
                                               maxlength="200"
                                               placeholder="Contoh: Layar cacat"
                                               required>
                                    </td>
                                    <td class="col-center">
                                        <form id="{{ $formId }}" action="{{ url('/retur/simpan') }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <input type="hidden" name="iddetail_penerimaan" value="{{ $row->iddetail_penerimaan }}">
                                            <button type="submit" class="btn-retur">Retur</button>
                                        </form>
                                    </td>
                                @else
                                    <td colspan="3" class="col-center" style="color: #64748b; font-size: 12.5px;">
                                        Stok gudang habis (sudah terjual)
                                    </td>
                                @endif
                            @endif
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="{{ $bolehInput ? 10 : 7 }}" style="text-align: center;">Tidak ada barang penerimaan yang tersedia untuk diretur.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <hr style="margin: 28px 0; border: 0; border-top: 1px solid #e2e8f0;">

    <h3 style="margin-bottom: 6px;">📋 Riwayat Retur Barang</h3>
    <p style="color: #666; margin-bottom: 14px;">Daftar barang yang telah dikembalikan ke vendor (diurutkan dari retur terbaru).</p>

    <div style="overflow-x: auto;">
        <table class="data-table table-retur">
            <thead>
                <tr>
                    <th class="col-center">Waktu Retur</th>
                    <th class="col-center">Nota Pengadaan</th>
                    <th>Petugas</th>
                    <th>Vendor</th>
                    <th>Barang</th>
                    <th class="col-center">Jumlah Retur</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody>
                @if(count($riwayat) > 0)
                    @foreach($riwayat as $r)
                    <tr>
                        <td class="col-center">{{ $r->tanggal_retur }}</td>
                        <td class="col-center"><b>#{{ $r->idpengadaan }}</b></td>
                        <td>{{ $r->petugas }}</td>
                        <td>{{ $r->nama_vendor }}</td>
                        <td><b>{{ $r->nama_barang }}</b></td>
                        <td class="col-center" style="color: #d97706; font-weight: bold;">-{{ $r->jumlah }}</td>
                        <td>{{ $r->alasan }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr><td colspan="7" style="text-align: center;">Belum ada riwayat retur barang.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
