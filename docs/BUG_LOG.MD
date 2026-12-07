# BUG LOG - SISTEM INFORMASI RENTAL DVD

Dokumen ini mencatat seluruh defek logika, konfigurasi, atau format berkas beserta akar masalah dan solusi permanennya.

---

## [BUG-001] Gagal Impor `database.sql` di phpMyAdmin InfinityFree (`Unexpected character near "" at position 1, 3, 5...`)
- **Tanggal Ditemukan:** 2026-12-07
- **Gejala:** Saat mengimpor `database.sql` melalui phpMyAdmin pada server `sql309.infinityfree.com` (`if0_43636279_rental_dvd`), muncul pesan `701 errors were found during analysis: Unexpected character (near "" at position 1, 3, 5, ...)`.
- **Akar Masalah:** Berkas `database.sql` sebelumnya dihasilkan menggunakan operator pengalihan `>` di Windows PowerShell 5.1 (`mysqldump ... > database.sql`), yang secara bawaan menulis encoding **UTF-16 LE** dengan byte order mark (`0xFF 0xFE`) dan byte null (`0x00`) di setiap posisi ganjil. Parser UTF-8 phpMyAdmin membaca byte null tersebut sebagai karakter tidak valid.
- **Solusi Teknis:** Mengonversi `database.sql` dari `utf-16` menjadi **UTF-8 murni tanpa BOM** (`0` null byte, ukuran 42.962 byte) serta memverifikasi ulang impor nyata ke instance MySQL lokal (7 tabel, 137 film, 5 voucher berhasil diimpor) dan memperbarui arsip ZIP pengumpulan.
- **Status:** Selesai / Teratasi.
