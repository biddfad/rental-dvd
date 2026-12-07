# PRODUCT REQUIREMENT DOCUMENT (PRD) - SISTEM INFORMASI RENTAL DVD

Dokumen ini mendefinisikan ruang lingkup produk, kebutuhan pengguna, batasan arsitektur, dan spesifikasi fungsional untuk pemenuhan tugas akhir mata kuliah Pemrograman Web 2.

---

## 1. Latar Belakang dan Tujuan
Sistem Informasi Rental DVD merupakan aplikasi berbasis web yang dirancang untuk mengelola inventaris film/DVD, proses pendaftaran anggota (member), transaksi sewa dan pengembalian, serta otomasi perhitungan denda keterlambatan atau kerusakan DVD.

Tujuan utama pengembangan sistem ini meliputi:
1. Memenuhi seluruh parameter evaluasi Proyek Akhir Mata Kuliah Pemrograman Web 2 (Pekan 14).
2. Mengotomatiskan pencatatan sirkulasi DVD secara real-time dan akurat.
3. Menyediakan kontrol hak akses berbasis peran (Role-Based Access Control / RBAC) untuk membatasi wewenang operasional antar-pengguna sistem.
4. Memudahkan penyewa (member) untuk mengecek ketersediaan katalog DVD secara daring.

---

## 2. Ruang Lingkup Pengguna dan Role Persona (Minimal 3 Role)
Sistem memiliki 3 tingkat hak akses (role) yang terisolasi secara tegas:

1. **Role 1: Administrator (Super Admin)**
   - Akses penuh terhadap seluruh modul sistem dan dasbor analitik.
   - Mengelola master data DVD, kategori genre, dan stok unit fisik.
   - Mengelola akun pengguna sistem dan penugasan role (RBAC).
   - Melihat dan mengekspor laporan transaksi sewa, pendapatan, dan rekapitulasi denda.

2. **Role 2: Petugas Rental (Kasir / Operator)**
   - Mengelola data anggota (member) rental secara operasional.
   - Melayani pencatatan transaksi peminjaman DVD (verifikasi stok, penetapan batas waktu kembali).
   - Melayani proses pengembalian DVD, pengecekan kondisi fisik DVD, dan kalkulasi denda keterlambatan.
   - Mencetak struk / bukti transaksi peminjaman dan pengembalian.

3. **Role 3: Pelanggan (Member / Penyewa)**
   - Mendaftar mandiri atau masuk menggunakan akun terdaftar.
   - Menjelajahi katalog DVD, mencari berdasarkan judul, aktor, sutradara, atau genre, serta melihat status ketersediaan.
   - Mengajukan reservasi peminjaman DVD secara daring.
   - Memantau riwayat peminjaman mandiri, tanggal jatuh tempo, dan rincian denda aktif.

---

## 3. Pengelolaan RBAC (Role-Based Access Control)

### 3.1. Kebijakan Keamanan Sesi dan Autentikasi
- Setiap pengguna wajib melewati verifikasi kredensial pada halaman login tunggal (`login.php`).
- Sesi aktif menyimpan identitas unik pengguna (`user_id`), nama pengguna, dan pengenal role (`role_id` / `role_name`).
- Seluruh file modul operasional dilindungi oleh middleware sesi (`auth_check.php` / `rbac_helper.php`). Akses tidak sah secara otomatis dialihkan ke halaman login dengan notifikasi penolakan akses (HTTP 403 / Redirect).

### 3.2. Matriks Otorisasi Fitur (Permissions Matrix)

| Modul / Fitur | Administrator | Petugas Rental | Member |
|---|---|---|---|
| Dasbor Ringkasan Sistem | Penuh (Global) | Terbatas (Operasional) | Personal (Riwayat) |
| Kelola Master DVD (CRUD) | Ya (Penuh) | Hanya Lihat (Read) | Hanya Lihat (Read) |
| Kelola Kategori Genre (CRUD) | Ya (Penuh) | Hanya Lihat (Read) | Tidak |
| Kelola Data Member (CRUD) | Ya (Penuh) | Ya (Penuh) | Edit Profil Mandiri |
| Transaksi Peminjaman (CRUD) | Ya (Penuh) | Ya (Penuh) | Create (Reservasi Daring) |
| Transaksi Pengembalian & Denda | Ya (Penuh) | Ya (Penuh) | Hanya Lihat Status |
| Kelola User & Hak Akses (RBAC) | Ya (Penuh) | Tidak | Tidak |
| Laporan & Cetak Rekap | Ya (Penuh) | Cetak Bukti Transaksi | Tidak |

---

## 4. Kebutuhan Fungsional (Functional Requirements)

Sistem wajib mengimplementasikan minimal 3 fitur lengkap yang memiliki fungsionalitas Create, Read, Update, Delete (CRUD):

### 4.1. Fitur 1 (CRUD) - Manajemen Master Data DVD & Inventaris
- **Create:** Menambahkan data judul DVD baru, tahun rilis, sutradara, genre, harga sewa per hari, jumlah total stok, serta unggah berkas cover poster.
- **Read:** Menampilkan katalog dan tabel data DVD dengan fitur pencarian judul, filter kategori genre, dan status ketersediaan stok (Tersedia / Sedang Disewa).
- **Update:** Memperbarui metadata film, penyesuaian tarif sewa, penambahan/pengurangan unit stok fisik, dan pergantian berkas poster.
- **Delete:** Menghapus data DVD yang tidak lagi disewakan (dengan validasi integritas relasi foreign key pada transaksi aktif).

### 4.2. Fitur 2 (CRUD) - Manajemen Data Member / Pelanggan
- **Create:** Pendaftaran identitas member baru (Nomor KTP/SIM, Nama Lengkap, Nomor WhatsApp/Telepon, Alamat Domisili, Tanggal Bergabung).
- **Read:** Menampilkan direktori seluruh member aktif, riwayat rental per member, status penalti atau denda tertunggak, serta paginasi data.
- **Update:** Mengubah data profil pelanggan, pembaruan kontak telepon, dan penyesuaian status keanggotaan (Aktif / Ditangguhkan).
- **Delete:** Menonaktifkan atau menghapus akun member yang telah menyelesaikan seluruh kewajiban pinjaman dan denda.

### 4.3. Fitur 3 (CRUD) - Manajemen Transaksi Peminjaman dan Pengembalian DVD
- **Create:** Membuat transaksi sewa baru (pemilihan member, pemilihan 1 atau lebih judul DVD, tanggal sewa, estimasi tanggal pengembalian, kalkulasi total tarif sewa, serta pengurangan kuota stok DVD secara otomatis).
- **Read:** Menampilkan daftar transaksi sewa aktif, filter transaksi telat kembali, dan riwayat transaksi selesai.
- **Update:** Pemrosesan pengembalian DVD: pencatatan tanggal kembali riil, pengecekan kondisi fisik DVD (Bagus / Rusak / Hilang), penghitungan otomatis denda keterlambatan per hari, konfirmasi pelunasan, dan penambahan kembali kuota stok DVD.
- **Delete:** Pembatalan transaksi sewa yang belum diproses/keliru input sebelum DVD dibawa keluar oleh pelanggan.

### 4.4. Fitur 4 (Pendukung) - Manajemen Akun Pengguna & RBAC
- **Create:** Penambahan akun operator/petugas baru oleh Administrator.
- **Read:** Daftar seluruh akun staf sistem beserta status aktif dan role.
- **Update:** Penggantian kata sandi dan perpindahan hak akses/role staf.
- **Delete:** Penonaktifan akun staf yang sudah tidak bekerja.

### 4.5. Fitur 5 (Pendukung) - Pelaporan dan Bukti Transaksi
- Penyajian laporan transaksi berdasarkan rentang tanggal (harian, mingguan, bulanan).
- Cetak bukti sewa dan nota pengembalian/denda dalam format ramah cetak (Print / PDF).

---

## 5. Perancangan Struktur Basis Data (Entity Schema)

Sistem menggunakan basis data relasional MySQL/MariaDB dengan struktur tabel utama:

1. `users` : Menyimpan kredensial otentikasi pengguna (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `status_aktif`, `created_at`).
2. `kategori` : Klasifikasi genre film (`id_kategori`, `nama_kategori`, `keterangan`).
3. `dvd` : Master data kaset/cakram DVD (`id_dvd`, `id_kategori`, `kode_dvd`, `judul`, `tahun_rilis`, `sutradara`, `harga_sewa_per_hari`, `stok_total`, `stok_tersedia`, `poster_image`).
4. `members` : Profil pelanggan rental (`id_member`, `id_user`, `nomor_identitas`, `nama_lengkap`, `no_telp`, `alamat`, `tanggal_daftar`, `status_member`).
5. `transaksi_sewa` : Induk transaksi peminjaman (`id_transaksi`, `kode_transaksi`, `id_member`, `id_petugas`, `tanggal_sewa`, `tanggal_jatuh_tempo`, `tanggal_kembali_aktual`, `total_biaya_sewa`, `total_denda`, `status_transaksi`, `catatan`).
6. `transaksi_detail` : Relasi DVD yang dipinjam dalam satu transaksi (`id_detail`, `id_transaksi`, `id_dvd`, `kondisi_kembali`, `subtotal_denda`).

---

## 6. Batasan Sistem dan Arsitektur Teknis (System Constraints)
- **Bahasa Pemrograman:** PHP Native (procedural / modular) yang bersih, terstruktur, dan mudah dipahami.
- **Basis Data:** MySQL / MariaDB (Port 3306).
- **Web Server:** Apache HTTP Server (via XAMPP lokal) dan Nginx/Apache pada shared hosting / VPS.
- **Antarmuka Pengguna (UI):** Bootstrap 5 / Modern CSS yang sepenuhnya responsif pada perangkat desktop, tablet, dan smartphone.
- **Hosting Target:** Layanan web hosting publik dengan dukungan PHP 7.4 - 8.2+ dan basis data MySQL (dapat menggunakan subdomain gratis/berbayar).

---

## 7. Rencana Akun Demo Pengujian (Demo Accounts)

Untuk mempermudah proses evaluasi oleh dosen pengampu, sistem menyediakan akun demo terkonfigurasi:

1. **Akun Administrator:**
   - Username: `admin`
   - Kata Sandi: `admin123`
   - Hak Akses: Super Administrator (Semua Modul & RBAC)

2. **Akun Petugas Rental:**
   - Username: `kasir`
   - Kata Sandi: `kasir123`
   - Hak Akses: Petugas Kasir Operasional (Member, Peminjaman, Pengembalian, Denda)

3. **Akun Pelanggan (Member):**
   - Username: `member`
   - Kata Sandi: `member123`
   - Hak Akses: Penyewa (Katalog Film, Reservasi Daring, Riwayat Pinjaman Pribadi)

---

## 8. Spesifikasi Deliverables dan Jadwal Penilaian

Sesuai instruksi tugas akhir Pemrograman Web 2:
1. **Waktu Penilaian:** Dimulai pada Pekan 14.
2. **Dokumentasi Aplikasi (.docx):**
   - Disusun dalam format Microsoft Word (.docx).
   - Memuat: Deskripsi aplikasi dan penjelasan fitur, tangkapan layar (screenshot) seluruh antarmuka, struktur dan skema basis data (ERD & tabel), tautan hosting aktif, serta daftar akun demo.
3. **Pengemasan dan Pengunggahan Berkas:**
   - Tautan Unggah: `siklik.id/5fWV3hcG`.
   - Format Penamaan Berkas: `UAS_KELAS_NIM_NAMA-MAHASISWA.zip` (berisi source code aplikasi, berkas skrip `database.sql`, dan dokumen laporan `.docx`).
