# TEST LOG AUDIT - SISTEM INFORMASI RENTAL DVD

Dokumen ini memuat catatan riwayat eksekusi pengujian otomatis sistem secara berkala.

---

## Log Eksekusi [2026-11-23 23:29 WIB]
- **Target Pengujian:** Seluruh modul backend, endpoint `api/cek_voucher.php`, helper validasi voucher, skema tabel `vouchers`, dan integrasi transaksi diskon.
- **Perintah Eksekusi:** `python E:\SEM7\PEMROWEB2\rental_dvd\tests\test_suite.py`
- **Total Pengujian:** 59
- **Pengujian Lulus (Passed):** 59
- **Pengujian Gagal (Failed):** 0
- **Tingkat Kelulusan (Pass Rate):** 100.0%

### Rincian Komponen Terverifikasi Baru:
1. Level 1 (Syntax Smoke Test - 33 Berkas):
   - Tambahan berkas endpoint: `api/cek_voucher.php` (PASS)
2. Level 2 (Functional Unit Testing - 9 Komponen):
   - `voucher_persen_hemat20`: Diskon 20% terhitung presisi (PASS)
   - `voucher_persen_memberbaru`: Diskon 50% terhitung presisi (PASS)
   - `voucher_nominal_ref_budi`: Diskon nominal Rp 5.000 terhitung presisi (PASS)
   - `voucher_invalid_rejected`: Kode tidak valid ditolak dengan aman (PASS)
3. Level 3 (Database Integration - 15 Komponen):
   - Verifikasi tabel fisik `vouchers` (PASS)
   - Kolom `transaksi.kode_voucher` & `transaksi.diskon` (PASS)

---

## Log Eksekusi [2026-11-23 20:22 WIB]
- **Target Pengujian:** Seluruh modul backend, helper RBAC, dan integrasi MySQL.
- **Perintah Eksekusi:** `python E:\SEM7\PEMROWEB2\rental_dvd\tests\test_suite.py`
- **Total Pengujian:** 51
- **Pengujian Lulus (Passed):** 51
- **Pengujian Gagal (Failed):** 0
- **Tingkat Kelulusan (Pass Rate):** 100.0%

### Rincian Komponen Terverifikasi:
1. Level 1 (Syntax Smoke Test - 32 Berkas):
   - `index.php`, `login.php`, `logout.php`, `setup_db.php`
   - `config/database.php`, `config/rbac.php`
   - `includes/header.php`, `includes/footer.php`, `includes/navbar.php`
   - `admin/dashboard.php`, `admin/dvd.php`, `admin/dvd_tambah.php`, `admin/dvd_edit.php`, `admin/dvd_hapus.php`, `admin/kategori.php`, `admin/users.php`, `admin/laporan.php`
   - `kasir/dashboard.php`, `kasir/member.php`, `kasir/member_tambah.php`, `kasir/member_edit.php`, `kasir/member_hapus.php`, `kasir/transaksi.php`, `kasir/transaksi_tambah.php`, `kasir/transaksi_kembali.php`, `kasir/transaksi_hapus.php`, `kasir/cetak_struk.php`
   - `member/dashboard.php`, `member/katalog.php`, `member/sewa_dvd.php`, `member/riwayat.php`, `member/profil.php`
2. Level 2 (Functional Unit Testing - 5 Komponen):
   - `denda_tepat_waktu`, `denda_5_hari_telat`, `format_rupiah`, `format_tanggal`, `password_verify`
3. Level 3 (Database Integration - 12 Komponen):
   - Koneksi MySQL aktif, verifikasi 6 tabel fisik, 3 akun demo aktif, master kaset terisi, member terisi
4. Level 4 (RBAC Invariant Security - 2 Komponen):
   - Izin admin/kasir, pembatasan ketat member pada modul internal


---

## Log Eksekusi Black Box Testing Browser [2026-11-30 09:24 WIB]
- **Target Pengujian:** 5 Fitur Utama Aplikasi Web `rental_dvd` via Chromium Playwright (`http://127.0.0.1:8080`).
- **Fitur Diuji:** Autentikasi Pengguna (5 skenario), Katalog & Filter Genre (4 skenario), Manajemen Master Data DVD Admin (5 skenario), Pengelolaan Data Member Kasir (4 skenario), Transaksi Sewa & Validasi Voucher (4 skenario).
- **Total Pengujian:** 22
- **Pengujian Lulus (Sesuai):** 22
- **Pengujian Gagal:** 0
- **Tingkat Kelulusan (Pass Rate):** 100.0%
- **Artefak Laporan:** `TT2_Kelas_NamaLengkap.pdf` dan `docs/LAPORAN_BLACKBOX_TESTING.html`
