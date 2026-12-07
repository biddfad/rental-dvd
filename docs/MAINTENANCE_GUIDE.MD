# MAINTENANCE GUIDE - SISTEM INFORMASI RENTAL DVD

Dokumen ini memuat standar operasional prosedur pemeliharaan rutin, rotasi kredensial, dan pencadangan basis data.

---

## 1. SOP Pencadangan Basis Data Berkala (Database Backup)
Untuk mencegah kehilangan data transaksi historis:
1. **Via CLI (mysqldump):**
   ```bash
   mysqldump -u root -p rental_dvd > backup_rental_dvd_YYYYMMDD.sql
   ```
2. **Via phpMyAdmin:**
   - Masuk ke basis data `rental_dvd`.
   - Pilih menu **Export** -> Format **SQL** -> Klik **Go**.

---

## 2. Pemulihan Basis Data (Database Restore)
Jika terjadi anomali atau migrasi ke server baru:
```bash
mysql -u root -p rental_dvd < backup_rental_dvd_YYYYMMDD.sql
```
Atau akses `setup_db.php` melalui browser untuk mengembalikan skema dan akun demo bawaan ke kondisi awal.

---

## 3. Audit Integritas Stok Kaset
Lakukan pencocokan stok fisik kaset DVD di rak toko dengan data sistem:
- Kueri audit kaset yang tidak sesuai:
  ```sql
  SELECT id_dvd, judul, stok_total, stok_tersedia,
         (SELECT COUNT(*) FROM transaksi_detail td JOIN transaksi t ON td.id_transaksi = t.id_transaksi WHERE td.id_dvd = dvd.id_dvd AND t.status = 'sewa') as sedang_disewa
  FROM dvd
  HAVING (stok_tersedia + sedang_disewa) != stok_total;
  ```

---

## 4. Panduan Menjalankan Aplikasi Secara Manual (Local Runbook)

### Metode A: Menggunakan XAMPP Control Panel (Paling Mudah)
1. **Buka Aplikasi XAMPP Control Panel:**
   - Cari dan buka **XAMPP Control Panel** dari menu Start Windows.
2. **Nyalakan Layanan:**
   - Klik tombol **Start** pada baris **Apache**.
   - Klik tombol **Start** pada baris **MySQL**.
3. **Buka Aplikasi di Browser:**
   - Folder proyek sudah terhubung langsung ke htdocs XAMPP melalui junction.
   - Buka browser (Chrome / Edge / Firefox) dan ketik alamat:
     `http://localhost/rental_dvd`
4. **Login ke Sistem:**
   - Masuk menggunakan salah satu akun demo (tersedia tombol 1-Click Login di halaman login).

### Metode B: Menggunakan Terminal / PowerShell (PHP Built-in Server)
1. **Pastikan MySQL Aktif:**
   - Pastikan MySQL di XAMPP Control Panel sudah berstatus **Running** (hijau).
2. **Buka Terminal / PowerShell:**
   - Masuk ke folder proyek:
     ```powershell
     cd E:\SEM7\PEMROWEB2\rental_dvd
     ```
3. **Jalankan Perintah Server:**
   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000
   ```
4. **Buka di Browser:**
   - Kunjungi: `http://127.0.0.1:8000`

### Metode C: Menjalankan Domain Publik Online Mandiri (Cloudflare Tunnel)
Jika ingin membagikan tampilan aplikasi ke HP atau dosen penguji:
1. Pastikan server web di port 8000 sudah berjalan (Metode B).
2. Buka jendela PowerShell baru di folder proyek, lalu ketik:
   ```powershell
   .\tools\cloudflared.exe tunnel --url http://127.0.0.1:8000
   ```
3. Salin tautan domain `https://xxxx.trycloudflare.com` yang muncul pada jendela terminal. Tautan tersebut langsung aktif dan dapat diakses dari smartphone atau internet luar.
