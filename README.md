# Sistem Informasi Rental DVD

Aplikasi web Sistem Informasi Rental DVD berbasis PHP Native dan MySQL dengan desain Modern Cinematic Dark Theme, kontrol akses berbasis peran (RBAC 3 role), katalog 137 judul film mancanegara, serta fitur kode voucher/referral diskon.

## Fitur Utama

1. **Kontrol Akses Berbasis Peran (RBAC 3 Role):**
   - **Administrator (`admin`):** Dasbor analitik global, CRUD Master DVD & stok unit, CRUD Kategori genre, Manajemen User & RBAC, dan Laporan Keuangan.
   - **Petugas / Kasir (`kasir`):** Dasbor operasional harian, CRUD Data Member, Transaksi Peminjaman & Pengembalian otomatis, perhitungan denda keterlambatan/kerusakan, dan Cetak Nota Struk.
   - **Pelanggan / Member (`member`):** Penjelajahan katalog 137 judul film & filter 11 genre, pengajuan sewa mandiri, penerapan kode voucher/referral diskon real-time, riwayat peminjaman, dan pengaturan profil.
2. **Katalog & Inventaris Fisik:**
   - 137 judul film (Hollywood Blockbuster, Cinema Korea, Anime) across 11 kategori genre dengan poster resmi dan stok unit fisik (632 total unit).
3. **Sistem Kode Voucher & Referral Diskon:**
   - Validasi asinkron via `api/cek_voucher.php` serta validasi ganda pada sisi server.
   - Kode promo tersedia: `HEMAT20` (20%), `MEMBERBARU` (50%), `REF-BUDI` (Rp 5.000), `NOBARASIK` (Rp 7.000), `FILMKEREN` (30%).

## Struktur Basis Data

Berkas inisialisasi tersedia di `database.sql` (7 tabel relasional InnoDB):
- `users`, `kategori`, `dvd`, `members`, `transaksi`, `transaksi_detail`, `vouchers`.

## Akun Demo Pengujian

| Role | Username | Password |
|---|---|---|
| Administrator | `admin` | `admin123` |
| Kasir | `kasir` | `kasir123` |
| Member | `member` | `member123` |

## Cara Menjalankan Secara Lokal

1. Pastikan Apache dan MySQL aktif melalui XAMPP Control Panel.
2. Buat basis data `rental_dvd` melalui phpMyAdmin lalu impor berkas `database.sql` (atau akses `setup_db.php`).
3. Letakkan folder proyek di `htdocs/rental_dvd` atau jalankan server PHP built-in:
   ```powershell
   php -S 127.0.0.1:8000
   ```
4. Buka di browser melalui `http://localhost/rental_dvd` atau `http://127.0.0.1:8000`.

## Pengujian Sistem

Jalankan suite pengujian otomatis:
```powershell
python tests/test_suite.py
```
Seluruh 59 skenario pengujian (syntax smoke test seluruh berkas PHP, unit test logika denda & voucher, integrasi basis data, serta verifikasi RBAC) lulus 100.0%.
