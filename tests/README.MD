# ARSITEKTUR DAN PANDUAN PENGUJIAN (TESTS README)

Dokumen ini menjelaskan arsitektur pengujian otomatis, cakupan tingkatan tes, dan instruksi eksekusi pada Sistem Informasi Rental DVD.

---

## 1. Taksonomi Tingkatan Pengujian
1. **Level 1 - Syntax & Import Smoke Testing:**
   - Memindai seluruh berkas skrip PHP secara rekursif menggunakan `php -l`.
   - Memastikan tidak ada kesalahan parsing, missing semicolon, atau unclosed tag.
2. **Level 2 - Functional Unit Testing:**
   - Menguji fungsi `hitung_denda_telat()` untuk skenario tepat waktu dan telat n-hari.
   - Menguji fungsi formatting mata uang `format_rupiah()`.
   - Menguji parser tanggal `format_tanggal_id()`.
   - Menguji verifikasi password hash BCRYPT dan kompatibilitas plaintext.
3. **Level 3 - Database Integration Testing:**
   - Memvalidasi koneksi aktif ke basis data `rental_dvd`.
   - Memverifikasi keberadaan 6 tabel inti (`users`, `kategori`, `dvd`, `members`, `transaksi`, `transaksi_detail`).
   - Memvalidasi keterisian data awal (seeding) untuk 3 role demo akun, data master film, dan member.
4. **Level 4 - RBAC Invariant Security Testing:**
   - Memverifikasi bahwa role admin dan kasir memiliki izin yang tepat.
   - Memastikan role member dilarang mengakses modul operasional kasir/admin.

---

## 2. Cara Menjalankan Pengujian
Eksekusi pengujian otomatis dapat dijalankan melalui terminal:
```bash
python E:\SEM7\PEMROWEB2\rental_dvd\tests\test_suite.py
```
Atau menjalankan runner PHP secara langsung:
```bash
C:\xampp\php\php.exe E:\SEM7\PEMROWEB2\rental_dvd\tests\run_tests.php
```
