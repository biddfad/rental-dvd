# SYSTEM ARCHITECTURE - SISTEM INFORMASI RENTAL DVD

Dokumen ini menjelaskan arsitektur sistem, aliran data, komponen teknologi, dan mekanisme keamanan pada aplikasi Rental DVD.

---

## 1. Diagram Aliran Data dan Arsitektur Konseptual

```mermaid
flowchart TD
    Client["Klien Web (Browser Dekstop / Mobile)"]
    Server["Apache Web Server / PHP Engine"]
    AuthModule["Middleware RBAC & Autentikasi Sesi"]
    
    subgraph Modul_Aplikasi ["Lapisan Fungsional Aplikasi"]
        M1["Modul Master Data DVD (CRUD)"]
        M2["Modul Master Member (CRUD)"]
        M3["Modul Transaksi Rental & Denda (CRUD)"]
        M4["Modul Akun & RBAC Management"]
        M5["Modul Laporan & Cetak Bukti"]
    end
    
    Database[(MySQL / MariaDB)]

    Client -->|Permintaan HTTP / HTTPS| Server
    Server --> AuthModule
    AuthModule -->|Role Terverifikasi: Admin / Kasir / Member| Modul_Aplikasi
    Modul_Aplikasi -->|Kueri SQL / Transaksi Data| Database
    Database -->|Dataset Hasil| Modul_Aplikasi
    Modul_Aplikasi -->|Penyajian Antarmuka HTML5 + Bootstrap 5| Client
```

---

## 2. Lapisan Arsitektur (Architecture Layers)
1. **Lapisan Presentasi (Presentation Layer):**
   - Menggunakan HTML5 semantik, CSS3 responsif via Bootstrap 5, dan JavaScript ringan untuk interaksi modal atau konfirmasi tindakan.
   - Kompatibel di perangkat mobile dan desktop untuk kemudahan pengujian demo.
2. **Lapisan Logika Bisnis (Business Logic Layer):**
   - Dibangun dengan PHP Native terstruktur secara modular.
   - Penanganan perhitungan denda otomatis: `Denda = Keterlambatan_Hari * Tarif_Denda_Per_Hari`.
   - Pengurangan dan penambahan stok inventaris DVD terikat langsung dengan status transaksi sewa.
3. **Lapisan Keamanan & Akses (Security & RBAC Layer):**
   - Perlindungan sesi aktif berbasis PHP Native Session.
   - Pemeriksaan role pada setiap akses berkas skrip PHP melalui `rbac_helper.php`.
   - Sanitasi input dan pencegahan SQL Injection serta XSS menggunakan prepared statement / sanitasi escaping.
4. **Lapisan Data (Data Access Layer):**
   - Menggunakan ekstensi `mysqli` dengan pooling koneksi terpusat pada `config/database.php`.

---

## 3. Matriks Aliran Data Berdasarkan Peran
- **Admin:** Memiliki jalur kontrol 360 derajat ke seluruh tabel master, konfigurasi denda, serta audit log transaksi.
- **Kasir:** Melakukan operasi tulis dan ubah pada tabel transaksi sewa, pembaruan data member, dan pencatatan kas masuk denda.
- **Member:** Hanya memiliki hak baca pada katalog dan riwayat pinjaman pribadi, serta hak tulis terbatas pada formulir reservasi pinjaman.

---

## 5. Arsitektur Modul Voucher & Promo (`vouchers`, `api/cek_voucher.php`)
- **Tabel `vouchers`:**
  - `id_voucher`: Primary Key
  - `kode_voucher`: Unique identifier (e.g. `HEMAT20`, `MEMBERBARU`)
  - `tipe_diskon`: Enum (`persen`, `nominal`)
  - `nilai_diskon`: Integer nilai persentase atau nominal Rupiah
  - `minimal_sewa`: Nilai minimum subtotal transaksi
  - `maksimal_diskon`: Plafon potongan maksimum untuk tipe persentase
  - `kuota`, `terpakai`, `status`: Manajemen ketersediaan dan validitas promo
- **Relasi Transaksi:**
  - Tabel `transaksi` diperkaya dengan kolom `kode_voucher` (VARCHAR 30) dan `diskon` (INT).
- **Protokol Validasi Hibrida:**
  - Sisi Klien: AJAX fetch ke endpoint `api/cek_voucher.php` untuk responsivitas instan tanpa memuat ulang halaman.
  - Sisi Server: Fungsi inti `validasi_voucher()` pada `config/rbac.php` dieksekusi ulang sebelum transaksi di-commit ke basis data.
