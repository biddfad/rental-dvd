# INTEGRATION & HOSTING GUIDE - SISTEM INFORMASI RENTAL DVD

Dokumen ini memuat panduan integrasi basis data, migrasi skema, dan langkah deployment ke layanan hosting web publik.

---

## 1. Kamus Data dan Relasi Skema (Entity-Relationship)

```mermaid
erDiagram
    USERS ||--o{ TRANSAKSI : melayani_petugas
    USERS ||--o| MEMBERS : memiliki_akun
    KATEGORI ||--o{ DVD : mengelompokkan
    MEMBERS ||--o{ TRANSAKSI : melakukan
    TRANSAKSI ||--|{ TRANSAKSI_DETAIL : memuat
    DVD ||--o{ TRANSAKSI_DETAIL : disewa

    USERS {
        int id_user PK
        string username UK
        string password
        string nama_lengkap
        string role
        string status
    }
    KATEGORI {
        int id_kategori PK
        string nama_kategori UK
        string deskripsi
    }
    DVD {
        int id_dvd PK
        string kode_dvd UK
        string judul
        int id_kategori FK
        int tahun
        string sutradara
        int harga_sewa
        int stok_total
        int stok_tersedia
    }
    MEMBERS {
        int id_member PK
        int id_user FK
        string nomor_identitas UK
        string nama_lengkap
        string no_telp
        string alamat
        date tanggal_daftar
        string status
    }
    TRANSAKSI {
        int id_transaksi PK
        string kode_transaksi UK
        int id_member FK
        int id_petugas FK
        date tanggal_sewa
        date tanggal_jatuh_tempo
        date tanggal_kembali
        int total_biaya
        int total_denda
        string status
    }
    TRANSAKSI_DETAIL {
        int id_detail PK
        int id_transaksi FK
        int id_dvd FK
        int harga_sewa
        string kondisi_kembali
        int denda_kerusakan
    }
```

---

## 2. Prosedur Deployment ke Web Hosting (Shared Hosting / cPanel / VPS)
1. **Ekspor Basis Data:**
   - Gunakan berkas `database.sql` yang telah disediakan pada root proyek.
   - Buat database baru pada phpMyAdmin atau cPanel MySQL Database Wizard.
   - Impor seluruh tabel dan data seed dari `database.sql`.
2. **Unggah Berkas Aplikasi:**
   - Unggah seluruh folder `rental_dvd` (atau ekstrak berkas `.zip`) ke dalam direktori `public_html/` atau direktori subdomain terkait.
3. **Konfigurasi Koneksi:**
   - Buka berkas `config/database.php` pada File Manager cPanel.
   - Sesuaikan nilai `$dbUser`, `$dbPass`, dan `$dbName` sesuai kredensial database hosting.
4. **Verifikasi Jalur URL:**
   - Akses URL live (contoh: `https://rentaldvd.subdomain.com/` atau `https://subdomain.domain.id/`).
   - Uji login menggunakan ketiga akun demo: `admin`, `kasir`, dan `member`.
