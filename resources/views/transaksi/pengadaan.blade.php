@extends('layouts.app')

@section('title', 'Transaksi Pengadaan - Toko Handphone')

@section('content')
    @php
        // 1 = Super Admin, 3 = Admin, 4 = Staff Gudang (boleh input), 5 = Owner (read-only)
        $bolehInput = in_array((int) session('idrole'), [1, 3, 4], true);
    @endphp

    <style>
        .select-barang:disabled,
        .input-qty:disabled,
        .input-harga {
            cursor: default !important;
            background-color: #f1f5f9;
        }
    </style>

    <h3>🚛 Input Transaksi Pengadaan (Beli dari Vendor)</h3>
    <p style="color: #666; margin-bottom: 20px;">Catat pembelian stok dari vendor di sini. Pilih vendor terlebih dahulu, lalu masukkan beberapa jenis/merk barang sekaligus dalam 1 nota pengadaan.</p>

    @if(session('success'))
        <p style="color: #067647; font-weight: 600; margin-bottom: 15px;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: #b42318; font-weight: 600; margin-bottom: 15px;">{{ session('error') }}</p>
    @endif

    @if($bolehInput)
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 30px;">
            <form action="{{ url('/pengadaan/simpan') }}" method="POST">
                @csrf

                <table style="width: 100%; border-collapse: separate; border-spacing: 0 12px; max-width: 650px; margin-bottom: 15px;">
                    <tr>
                        <td width="28%">Petugas Pengadaan</td>
                        <td>:
                            <span style="display: inline-block; background: #e0e7ff; color: #1e40af; padding: 6px 14px; border-radius: 6px; font-weight: 700; font-size: 14px;">
                                👤 {{ session('username') }} ({{ session('nama_role') }})
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Pilih Vendor</td>
                        <td>:
                            <select name="idvendor" id="select_vendor" onchange="cekVendor()" class="form-input" style="width: 80%;" required>
                                <option value="">-- Pilih Vendor --</option>
                                @foreach($vendors as $v)
                                    <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </table>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h4 style="margin: 0;">Daftar Barang yang Dipesan</h4>
                    <button type="button" onclick="tambahBaris()" class="btn btn-blue" style="padding: 6px 14px; width: auto; font-size: 14px;">+ Tambah Barang</button>
                </div>

                <table class="data-table" style="margin-bottom: 15px; background: #fff;">
                    <thead>
                        <tr>
                            <th style="width: 34%;">Pilih Barang</th>
                            <th style="width: 24%;">Harga Modal Satuan (Rp)</th>
                            <th style="width: 12%;">Qty</th>
                            <th style="width: 20%;">Subtotal</th>
                            <th style="width: 10%; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-barang">
                        <tr class="baris-barang">
                            <td>
                                <select name="idbarang[]" class="form-input select-barang" onchange="isiHargaOtomatis(this)" style="width: 100%;" required disabled>
                                    <option value="" data-harga="">-- Pilih vendor dulu --</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="harga_beli[]" class="form-input input-harga" style="width: 100%;" readonly onfocus="this.blur()" required placeholder="-">
                            </td>
                            <td>
                                <input type="number" name="jumlah[]" class="form-input input-qty" oninput="hitungBaris(this)" style="width: 100%;" min="1" value="1" required disabled>
                            </td>
                            <td>
                                <b class="subtotal-text">Rp 0</b>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" onclick="hapusBaris(this)" style="background: #dc2626; color: #fff; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr style="background: #eef6ff;">
                            <td colspan="3" style="text-align: right;"><b>Total Estimasi Pengadaan:</b></td>
                            <td colspan="2"><b id="grand-total" style="font-size: 16px; color: #1d4ed8;">Rp 0</b></td>
                        </tr>
                    </tfoot>
                </table>

                <button type="submit" class="btn btn-blue" style="padding: 10px 20px; width: auto;">Simpan Pengadaan</button>
            </form>
        </div>

        <template id="template-baris">
            <tr class="baris-barang">
                <td>
                    <select name="idbarang[]" class="form-input select-barang" onchange="isiHargaOtomatis(this)" style="width: 100%;" required disabled>
                        <option value="" data-harga="">-- Pilih vendor dulu --</option>
                    </select>
                </td>
                <td>
                    <input type="number" name="harga_beli[]" class="form-input input-harga" style="width: 100%;" readonly onfocus="this.blur()" required placeholder="-">
                </td>
                <td>
                    <input type="number" name="jumlah[]" class="form-input input-qty" oninput="hitungBaris(this)" style="width: 100%;" min="1" value="1" required disabled>
                </td>
                <td>
                    <b class="subtotal-text">Rp 0</b>
                </td>
                <td style="text-align: center;">
                    <button type="button" onclick="hapusBaris(this)" style="background: #dc2626; color: #fff; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;">Hapus</button>
                </td>
            </tr>
        </template>
    @else
        <div style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-size: 13.5px;">
            ℹ️ Anda masuk sebagai <strong>{{ session('nama_role') }}</strong> (mode pantau). Form input pengadaan dinonaktifkan.
        </div>
    @endif

    <h3>📋 Riwayat Pengadaan Barang</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID Nota</th>
                <th>Waktu</th>
                <th>Admin</th>
                <th>Vendor</th>
                <th>Barang</th>
                <th>Harga Modal</th>
                <th>Qty</th>
                <th>Subtotal Item</th>
            </tr>
        </thead>
        <tbody>
            @if(count($riwayat) > 0)
                @foreach($riwayat as $row)
                <tr>
                    <td><b>#{{ $row->idpengadaan }}</b></td>
                    <td>{{ $row->timestamp }}</td>
                    <td>{{ $row->admin }}</td>
                    <td>{{ $row->nama_vendor }}</td>
                    <td>{{ $row->nama_barang }}</td>
                    <td>Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td><b>Rp {{ number_format($row->sub_total, 0, ',', '.') }}</b></td>
                </tr>
                @endforeach
            @else
                <tr><td colspan="8" style="text-align: center;">Belum ada riwayat pengadaan.</td></tr>
            @endif
        </tbody>
    </table>

    <script>
        const daftarBarang = @json($barangs);

        function formatRupiah(angka) {
            return 'Rp ' + (Number(angka) || 0).toLocaleString('id-ID');
        }

        function isiOpsiBarang(selectEl, vendorId) {
            selectEl.innerHTML = '';

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.setAttribute('data-harga', '');

            if (vendorId === '') {
                selectEl.disabled = true;
                defaultOpt.textContent = '-- Pilih vendor dulu --';
                selectEl.appendChild(defaultOpt);
                return;
            }

            const barangVendor = daftarBarang.filter(function(item) {
                return String(item.idvendor) === String(vendorId);
            });

            if (barangVendor.length === 0) {
                selectEl.disabled = true;
                defaultOpt.textContent = '-- Tidak ada barang untuk vendor ini --';
                selectEl.appendChild(defaultOpt);
                return;
            }

            selectEl.disabled = false;
            defaultOpt.textContent = '-- Pilih Barang --';
            selectEl.appendChild(defaultOpt);

            barangVendor.forEach(function(item) {
                const opt = document.createElement('option');
                opt.value = item.idbarang;
                opt.setAttribute('data-harga', item.harga);
                opt.textContent = item.nama;
                selectEl.appendChild(opt);
            });
        }

        function cekVendor() {
            const vendorEl = document.getElementById('select_vendor');
            if (!vendorEl) return;

            const vendorId = vendorEl.value;
            const semuaSelectBarang = document.querySelectorAll('#tbody-barang .select-barang');

            semuaSelectBarang.forEach(function(selectEl) {
                isiOpsiBarang(selectEl, vendorId);
                isiHargaOtomatis(selectEl);
            });
        }

        function isiHargaOtomatis(selectEl) {
            const row = selectEl.closest('tr');
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const hargaMaster = selectedOption ? selectedOption.getAttribute('data-harga') : '';
            const inputHarga = row.querySelector('.input-harga');
            const inputQty = row.querySelector('.input-qty');

            if (selectEl.value === '') {
                inputHarga.value = '';
                inputQty.value = 1;
                inputQty.disabled = true;
            } else {
                inputHarga.value = (hargaMaster !== null && hargaMaster !== '') ? hargaMaster : 0;
                inputQty.disabled = false;
            }
            hitungBaris(inputHarga);
        }

        function hitungBaris(el) {
            const row = el.closest('tr');
            const harga = parseInt(row.querySelector('.input-harga').value) || 0;
            const qty = parseInt(row.querySelector('.input-qty').value) || 0;
            const subtotal = harga * qty;

            row.querySelector('.subtotal-text').textContent = formatRupiah(subtotal);
            hitungGrandTotal();
        }

        function hitungGrandTotal() {
            const rows = document.querySelectorAll('#tbody-barang .baris-barang');
            let total = 0;

            rows.forEach(function(row) {
                const harga = parseInt(row.querySelector('.input-harga').value) || 0;
                const qty = parseInt(row.querySelector('.input-qty').value) || 0;
                total += (harga * qty);
            });

            document.getElementById('grand-total').textContent = formatRupiah(total);
        }

        function tambahBaris() {
            const vendorId = document.getElementById('select_vendor').value;
            if (vendorId === '') {
                alert('Silakan pilih vendor terlebih dahulu sebelum menambah barang.');
                document.getElementById('select_vendor').focus();
                return;
            }

            const template = document.getElementById('template-baris');
            const clone = template.content.cloneNode(true);
            const selectEl = clone.querySelector('.select-barang');

            isiOpsiBarang(selectEl, vendorId);
            document.getElementById('tbody-barang').appendChild(clone);
        }

        function hapusBaris(btn) {
            const tbody = document.getElementById('tbody-barang');
            if (tbody.querySelectorAll('.baris-barang').length <= 1) {
                alert('Minimal harus ada 1 baris barang.');
                return;
            }
            btn.closest('tr').remove();
            hitungGrandTotal();
        }

        window.addEventListener('DOMContentLoaded', cekVendor);
    </script>
@endsection
