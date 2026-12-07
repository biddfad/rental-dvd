# TROUBLESHOOTING RUNBOOK - SISTEM INFORMASI RENTAL DVD

Dokumen ini memuat prosedur mitigasi cepat untuk menangani kendala teknis yang mungkin terjadi selama pengoperasian sistem.

---

## 1. Kendala Koneksi Database ("Koneksi Database Gagal")
- **Gejala:** Muncul pesan `No connection could be made because the target machine actively refused it`.
- **Penyebab:** Layanan daemon MySQL belum aktif pada XAMPP.
- **Solusi:**
  1. Buka XAMPP Control Panel dan klik tombol **Start** pada modul MySQL.
  2. Atau jalankan via terminal:
     ```bash
     C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --standalone
     ```
  3. Buka file `setup_db.php` di browser untuk memastikan database `rental_dvd` sudah terbentuk.

---

## 2. Kendala Akses Ditolak (403 / Redirect Loop)
- **Gejala:** Pengguna kasir atau member terlempar kembali ke login atau dashboard saat membuka menu tertentu.
- **Penyebab:** Peran akun pengguna tidak memiliki izin (enforced by RBAC `wajib_role()`).
- **Solusi:**
  1. Pastikan login menggunakan akun dengan peran yang sesuai:
     - Admin: `admin` / `admin123`
     - Kasir: `kasir` / `kasir123`
     - Member: `member` / `member123`
  2. Periksa status akun di tabel `users` apakah berstatus `aktif`.

---

## 3. Stok DVD Tidak Berkurang / Berlebih
- **Penyebab:** Transaksi sewa terputus di tengah jalan saat eksekusi statement SQL.
- **Solusi:**
  - Sistem telah dilengkapi mekanisme atomic transaction (`mysqli_begin_transaction` dan `mysqli_commit`).
  - Jika terjadi pembatalan transaksi, gunakan tombol **Batal** pada `kasir/transaksi.php` yang secara otomatis mengembalikan kuota `stok_tersedia`.
