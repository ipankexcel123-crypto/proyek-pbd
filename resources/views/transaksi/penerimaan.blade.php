@extends('layouts.app')

@section('title', 'Penerimaan Barang - Toko Handfone')

@section('content')
    @php
        // 1 = Super Admin, 3 = Admin, 4 = Staff Gudang (boleh input), 5 = Owner (read-only)
        $bolehInput = in_array((int) session('idrole'), [1, 3, 4], true);
    @endphp

    <style>
        .batch-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .batch-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .table-penerimaan {
            width: 100%;
            border-collapse: collapse;
        }

        .table-penerimaan th,
        .table-penerimaan td {
            padding: 10px 8px;
            font-size: 13.5px;
            vertical-align: middle;
        }

        .table-penerimaan th.col-center,
        .table-penerimaan td.col-center {
            text-align: center;
            white-space: nowrap;
        }

        .table-penerimaan td.col-vendor {
            min-width: 115px;
            line-height: 1.35;
        }

        .table-penerimaan td.col-barang {
            min-width: 135px;
            line-height: 1.35;
        }

        .input-jml-terima {
            width: 60px;
            padding: 6px 4px;
            font-size: 13px;
            text-align: center;
        }

        .btn-terima-satuan {
            padding: 6px 12px;
            background-color: #059669;
            width: auto;
            font-size: 13px;
            white-space: nowrap;
        }

        .chk-terima {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
    </style>

    <h3>📦 Konfirmasi Penerimaan Barang (Partial Receiving)</h3>
    <p style="color: #666; margin-bottom: 16px;">Isi jumlah barang yang datang pada masing-masing baris, lalu klik <b>Terima</b> untuk satu barang atau centang beberapa barang dan klik <b>Terima Sekaligus</b>.</p>

    @if(session('success'))
        <p style="color: #067647; font-weight: 600; margin-bottom: 15px;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: #b42318; font-weight: 600; margin-bottom: 15px;">{{ session('error') }}</p>
    @endif

    @if(!$bolehInput)
        <div style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 13.5px;">
            ℹ️ Anda masuk sebagai <strong>{{ session('nama_role') }}</strong> (mode pantau). Konfirmasi penerimaan barang dinonaktifkan.
        </div>
    @elseif(count($pendings) > 0)
        <form id="form-batch-terima" action="{{ url('/penerimaan/simpan-sekaligus') }}" method="POST" class="batch-bar">
            @csrf
            <div class="batch-controls">
                <span style="font-weight: 600; font-size: 13.5px;">Petugas Penerima:</span>
                <span style="display: inline-block; background: #e0e7ff; color: #1e40af; padding: 6px 14px; border-radius: 6px; font-weight: 700; font-size: 13.5px;">
                    👤 {{ session('username') }} ({{ session('nama_role') }})
                </span>
            </div>

            <div class="batch-controls">
                <span id="info-terpilih" style="font-size: 13px; color: #475569;">0 barang dipilih</span>
                <button type="submit" class="btn btn-blue" style="width: auto; padding: 8px 16px; font-size: 13.5px;">
                    Terima Sekaligus
                </button>
            </div>
        </form>
    @endif

    <div style="overflow-x: auto;">
        <table class="data-table table-penerimaan">
            <thead>
                <tr>
                    @if($bolehInput)
                        <th class="col-center" style="width: 36px;">
                            <input type="checkbox" id="check-all" class="chk-terima" onclick="togglePilihSemua(this)" title="Pilih Semua">
                        </th>
                    @endif
                    <th class="col-center">Nota</th>
                    <th>Vendor</th>
                    <th>Barang</th>
                    <th class="col-center">Pesan</th>
                    <th class="col-center">Diterima</th>
                    <th class="col-center">Sisa</th>
                    <th class="col-center">Status</th>
                    @if($bolehInput)
                        <th class="col-center">Jml Terima</th>
                        <th class="col-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @if(count($pendings) > 0)
                    @foreach($pendings as $index => $row)
                    <tr class="row-penerimaan">
                        @if($bolehInput)
                            <td class="col-center">
                                <input type="checkbox" name="selected[]" value="{{ $index }}" form="form-batch-terima" class="chk-terima chk-item" onchange="updateCounter()">
                                <input type="hidden" name="items[{{ $index }}][idpengadaan]" value="{{ $row->idpengadaan }}" form="form-batch-terima">
                                <input type="hidden" name="items[{{ $index }}][idbarang]" value="{{ $row->idbarang }}" form="form-batch-terima">
                            </td>
                        @endif
                        <td class="col-center"><b>#{{ $row->idpengadaan }}</b></td>
                        <td class="col-vendor">{{ $row->nama_vendor }}</td>
                        <td class="col-barang"><b>{{ $row->nama_barang }}</b></td>
                        <td class="col-center">{{ $row->pesanan_awal }}</td>
                        <td class="col-center" style="color: #059669; font-weight: bold;">{{ $row->sudah_diterima }}</td>
                        <td class="col-center" style="color: #dc2626; font-weight: bold;">{{ $row->sisa_belum_terima }}</td>
                        <td class="col-center">
                            @if($row->sudah_diterima == 0)
                                <span style="background: #fef08a; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">Pending</span>
                            @else
                                <span style="background: #bae6fd; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">Parsial</span>
                            @endif
                        </td>
                        @if($bolehInput)
                            <td class="col-center">
                                <input type="number"
                                       name="items[{{ $index }}][jumlah_datang]"
                                       form="form-batch-terima"
                                       class="form-input input-jml-terima"
                                       min="1"
                                       max="{{ $row->sisa_belum_terima }}"
                                       value="{{ $row->sisa_belum_terima }}"
                                       required>
                            </td>
                            <td class="col-center">
                                <form action="{{ url('/penerimaan/simpan') }}" method="POST" onsubmit="return siapkanTerimaSatuan(this)" style="margin: 0;">
                                    @csrf
                                    <input type="hidden" name="idpengadaan" value="{{ $row->idpengadaan }}">
                                    <input type="hidden" name="idbarang" value="{{ $row->idbarang }}">
                                    <input type="hidden" name="jumlah_datang" class="hidden-jumlah">
                                    <button type="submit" class="btn btn-blue btn-terima-satuan">Terima</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                @else
                    <tr><td colspan="{{ $bolehInput ? 10 : 7 }}" style="text-align: center;">Tidak ada pesanan barang yang sedang menunggu pengiriman.</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <hr style="margin: 28px 0; border: 0; border-top: 1px solid #e2e8f0;">

    <h3 style="margin-bottom: 6px;">📋 Riwayat Penerimaan Barang</h3>
    <p style="color: #666; margin-bottom: 14px;">Daftar barang yang sudah diterima dan masuk ke stok gudang (diurutkan dari penerimaan terbaru).</p>

    <div style="overflow-x: auto;">
        <table class="data-table table-penerimaan">
            <thead>
                <tr>
                    <th class="col-center">Waktu Terima</th>
                    <th class="col-center">Nota Pengadaan</th>
                    <th>Petugas</th>
                    <th>Vendor</th>
                    <th>Barang</th>
                    <th class="col-center">Jumlah Diterima</th>
                    <th class="col-center">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @if(count($riwayat) > 0)
                    @foreach($riwayat as $r)
                    <tr>
                        <td class="col-center">{{ $r->tanggal_terima }}</td>
                        <td class="col-center"><b>#{{ $r->idpengadaan }}</b></td>
                        <td>{{ $r->admin_penerima ?? '-' }}</td>
                        <td class="col-vendor">{{ $r->nama_vendor ?? '-' }}</td>
                        <td class="col-barang"><b>{{ $r->nama_barang }}</b></td>
                        <td class="col-center" style="color: #059669; font-weight: bold;">+{{ $r->jumlah_diterima }}</td>
                        <td class="col-center"><b>{{ $r->stok_akhir }}</b></td>
                    </tr>
                    @endforeach
                @else
                    <tr><td colspan="7" style="text-align: center;">Belum ada riwayat penerimaan barang.</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <script>
        function togglePilihSemua(source) {
            var checkboxes = document.querySelectorAll('.chk-item');
            checkboxes.forEach(function(cb) {
                cb.checked = source.checked;
            });
            updateCounter();
        }

        function updateCounter() {
            var all = document.querySelectorAll('.chk-item');
            var checked = document.querySelectorAll('.chk-item:checked');
            var info = document.getElementById('info-terpilih');
            var checkAll = document.getElementById('check-all');

            if (info) {
                info.textContent = checked.length + ' barang dipilih';
            }
            if (checkAll && all.length > 0) {
                checkAll.checked = (checked.length === all.length);
            }
        }

        function siapkanTerimaSatuan(formEl) {
            var row = formEl.closest('tr');
            var inputJml = row.querySelector('.input-jml-terima');

            if (!inputJml || parseInt(inputJml.value) <= 0) {
                alert('Jumlah penerimaan harus minimal 1.');
                if (inputJml) inputJml.focus();
                return false;
            }

            formEl.querySelector('.hidden-jumlah').value = inputJml.value;
            return true;
        }
    </script>
@endsection
