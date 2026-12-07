# CHANGELOG - SISTEM INFORMASI RENTAL DVD

Seluruh catatan pembaruan versi, penambahan fitur, dan audit perbaikan dicatat pada dokumen ini.

---

## [1.4.1] - 2026-12-07

### Diperbaiki (SQL Encoding Fix for Hosting Import)
- **Konversi Encoding `database.sql` ke UTF-8 Tanpa BOM:**
  - Memperbaiki defek UTF-16 LE bawaan pengalihan PowerShell (`0xFF 0xFE` dan null byte di setiap posisi ganjil) yang menyebabkan error `701 errors... Unexpected character near ""` saat diimpor di phpMyAdmin InfinityFree.
  - Memverifikasi ulang impor bersih seluruh 7 tabel ke MySQL serta memperbarui arsip [UAS_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.zip](file:///E:/SEM7/PEMROWEB2/rental_dvd/UAS_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.zip).
  - Menambahkan catatan defek pada `docs/BUG_LOG.MD`.

---

## [1.4.0] - 2026-12-07

### Ditambahkan (Laporan Akhir UAS Pemrograman Web 2 & Paket Pengumpulan ZIP)
- **Pengambilan 14 Tangkapan Layar Antarmuka (`docs/screenshots_uas/`):**
  - Mendokumentasikan tampilan lengkap halaman publik, login, seluruh modul Admin, seluruh modul Kasir, cetak struk, katalog Member, formulir sewa + voucher diskon `HEMAT20`, dan riwayat pinjaman.
- **Penyusunan Laporan Akhir Microsoft Word (`Laporan_UAS_Pemweb2_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.docx`):**
  - Halaman Sampul resmi Universitas Pamulang (ABID FADLI JUNAEDI, NIM 231011400168, Kelas 07TPLP003).
  - Deskripsi aplikasi, matriks RBAC 3 role, akun demo, penjelasan 7 fitur utama (CRUD & Voucher), struktur 7 tabel basis data, 14 tangkapan layar aplikasi, serta placeholder link hosting Vercel + catatan deployment PHP/MySQL.
- **Pengemasan Arsip Pengumpulan (`UAS_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.zip`):**
  - Arsip 45 berkas (3.597,5 KB) berisi seluruh source code aplikasi, `database.sql`, dan laporan akhir `.docx`.

---

## [1.3.0] - 2026-11-23

### Ditambahkan (Promo Voucher & Referral Discount System)
- **Tabel Basis Data `vouchers`:**
  - Pembuatan tabel `vouchers` lengkap dengan kolom kode, nama promo, tipe diskon (`persen` / `nominal`), kuota, pemakaian, dan status aktif.
  - Modifikasi tabel `transaksi` dengan penambahan kolom `kode_voucher` dan `diskon`.
  - Injeksi seed kode promo: `HEMAT20` (-20%), `MEMBERBARU` (-50%), `REF-BUDI` (-Rp 5.000), `NOBARASIK` (-Rp 7.000), dan `FILMKEREN` (-30%).
- **Endpoint API Asinkron (`api/cek_voucher.php`):**
  - Menyediakan endpoint AJAX untuk pengecekan validitas kode voucher secara instan tanpa perlu reload halaman.
- **Antarmuka Interaktif pada Formulir Peminjaman Member (`member/sewa_dvd.php`):**
  - Penambahan input kode voucher/referral dengan tombol *Terapkan* dan tombol pintas (pills) promo aktif.
  - Tampilan rincian subtotal, potongan diskon hijau kontras, dan total biaya akhir secara dinamis.
- **Pencatatan & Cetak Struk:**
  - Riwayat peminjaman member (`member/riwayat.php`) dan struk kasir (`kasir/cetak_struk.php`) kini menampilkan rincian tarif awal, potongan voucher, dan total bayar bersih.
- **Pengujian Otomatis:**
  - Penambahan unit test logika diskon persen, nominal, dan penolakan kode tidak valid ke dalam test suite (59/59 pengujian lulus 100.0%).

---

## [1.2.2] - 2026-11-23

### Diperbaiki (Form Styling & High-Contrast Dark Theme)
- **Resolusi Kontras Formulir Peminjaman:**
  - Mengatasi teks putih di atas latar putih pada field *Nama Peminjam* dan *Tanggal Pinjam* pada `member/sewa_dvd.php` dan `kasir/transaksi_tambah.php`.
  - Mengonfigurasi warna latar belakang input readonly menjadi `#0b0e16` dengan teks abu-abu terang kontras `#cbd5e1` dan border tipis halus.
  - Mengaktifkan `color-scheme: dark;` pada seluruh input tipe tanggal sehingga popup kalender otomatis berpenampilan gelap elegan.
- **Pembersihan Kelas Bootstrap Terang:**
  - Menghapus kelas `bg-white` pada seluruh `card-header` di modul admin, kasir, dan member.
  - Menyelaraskan seluruh ringkasan estimasi total biaya sewa dan denda dengan kontras tinggi.
- **Pemulihan Layanan & Domain Publik Baru:**
  - Memulihkan daemon MySQL dan server PHP lokal pasca server restart.
  - Menyediakan domain publik HTTPS aktif baru: `https://char-aims-namely-www.trycloudflare.com`.

---

## [1.2.1] - 2026-11-23

### Diperbaiki (Poster Accuracy & Fallback Fix)
- **Sinkronisasi 100% Poster Resmi IMDb / Amazon CDN:**
  - Menghapus seluruh URL placeholder sintesis yang sebelumnya gagal memuat (404) dan memicu fallback visual.
  - Mengintegrasikan tautan poster resmi langsung dari IMDb / Amazon Media CDN untuk seluruh **137 judul film** tanpa terkecuali (Blockbuster, Korea, Anime, Horor, dan Klasik).
  - Setiap film kini menampilkan poster asli yang 100% akurat sesuai judul aslinya (*Parasite*, *Train to Busan*, *Oppenheimer*, *Dune*, *Your Name*, *Demon Slayer*, *The Lord of the Rings*, dll.).
- **Netralisasi Fallback `onerror`:**
  - Mengganti fallback lama (`inception.jpg`) dengan vektor sinematik netral [movie_placeholder.svg](file:///E:/SEM7/PEMROWEB2/rental_dvd/assets/images/movie_placeholder.svg) di `index.php` dan `member/katalog.php`.
  - Memastikan tidak ada lagi film lain yang secara keliru menampilkan poster film Inception jika terjadi keterlambatan pemuatan jaringan.
- **Pembaruan Basis Data:**
  - Memperbarui berkas [database.sql](file:///E:/SEM7/PEMROWEB2/rental_dvd/database.sql) dengan data poster resmi IMDb terkini.
  - Verifikasi ulang test suite `tests/test_suite.py` dengan hasil 51/51 lulus (100.0%).

---

## [1.2.0] - 2026-11-23
### Ditambahkan
- Ekspansi katalog ke 137 film mancanegara dan manajemen unit stok (632 keping kaset fisik, 534 siap sewa).

---

## [1.1.0] - 2026-11-23
### Ditambahkan & Dirombak
- Perombakan antarmuka mengadopsi Modern Cinematic Dark Theme berdasarkan acuan `drafttampilanweb.jpg`.

---

## [1.0.0] - 2026-11-23
### Ditambahkan
- Rilis perdana sistem informasi rental DVD dengan RBAC 3 role, 3 fitur CRUD lengkap, basis data MySQL, dan test suite 51 pengujian.
