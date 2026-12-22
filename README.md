# Sistem Inventori Toko Handphone

Aplikasi web inventori berbasis Laravel dan MySQL (`uts_pbd`) dengan logika transaksi dan perhitungan stok terpusat di level database.

## Fitur Utama
- Data Master (Barang, Satuan, Vendor, Role, User, Margin Penjualan)
- Autentikasi login & pembatasan hak akses (`CekRole`, termasuk `Owner` read-only)
- Pengadaan barang (dropdown barang terfilter sesuai vendor)
- Penerimaan barang dengan mutasi masuk (`M`)
- Retur barang dengan mutasi retur (`R`)
- Transaksi Kasir/Penjualan dengan PPN 11% dan mutasi keluar (`K`)
- Monitoring Kartu Stok

## Objek Database Aktif (`uts_pbd`)
- **Stored Function:** `fn_harga_jual(idbarang)`
- **Stored Procedure:** `sp_catat_pengadaan`, `sp_catat_penerimaan`, `sp_catat_penjualan`, `sp_catat_retur`
- **Trigger:** `trg_masuk_stok_penerimaan`, `trg_keluar_stok_penjualan`, `trg_retur_stok`
- **View:** `v_barang`, `v_margin_penjualan`, `v_pengadaan_pending`

## Cara Menjalankan
1. Import `database/uts_pbd.sql` ke MySQL.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database.
3. Jalankan `composer install` (jika folder `vendor` belum ada), `php artisan key:generate`, lalu `php artisan serve`.
