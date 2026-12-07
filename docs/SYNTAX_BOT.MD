# SYNTAX BOT & PANDUAN ENDPOINT RUTE SISTEM

Dokumen ini memetakan seluruh rute URL, parameter kueri, metode request HTTP, serta perizinan peran (RBAC) pada aplikasi.

---

## 1. Rute Publik & Autentikasi

| URL Path | Metode | Parameter | Hak Akses | Deskripsi |
|---|---|---|---|---|
| `index.php` | GET | `search`, `kategori` | Publik | Katalog film publik dan pencarian |
| `login.php` | GET / POST | `username`, `password` | Publik | Formulir login terpusat & tombol demo |
| `logout.php` | GET | - | Semua User | Mengakhiri sesi aktif dan redirect |
| `setup_db.php` | GET | - | Publik / CLI | Inisialisasi basis data dan data seed |

---

## 2. Rute Modul Administrator (`admin/`)

| URL Path | Metode | Parameter | Hak Akses | Deskripsi |
|---|---|---|---|---|
| `admin/dashboard.php` | GET | - | Admin | Dasbor metrik analitik dan transaksi terbaru |
| `admin/dvd.php` | GET | `search`, `kategori` | Admin | Direktori master kaset DVD |
| `admin/dvd_tambah.php` | GET / POST | `kode_dvd`, `judul`, `id_kategori`, `tahun`, `sutradara`, `harga_sewa`, `stok_total` | Admin | Formulir registrasi kaset DVD baru |
| `admin/dvd_edit.php` | GET / POST | `id` (GET), atribut DVD (POST) | Admin | Formulir perubahan data dan stok kaset |
| `admin/dvd_hapus.php` | GET | `id` | Admin | Handler hapus kaset (dengan proteksi transaksi aktif) |
| `admin/kategori.php` | GET / POST | `edit`, `hapus`, `nama_kategori`, `deskripsi` | Admin | CRUD Kategori genre film |
| `admin/users.php` | GET / POST | `edit`, `hapus`, `username`, `password`, `nama_lengkap`, `role`, `status` | Admin | CRUD Akun Pengguna & Pengaturan RBAC |
| `admin/laporan.php` | GET | `tgl_mulai`, `tgl_selesai`, `status` | Admin | Laporan rekapitulasi transaksi dan pendapatan |

---

## 3. Rute Modul Petugas Kasir (`kasir/`)

| URL Path | Metode | Parameter | Hak Akses | Deskripsi |
|---|---|---|---|---|
| `kasir/dashboard.php` | GET | - | Kasir, Admin | Dasbor operasional kasir dan peringatan jatuh tempo |
| `kasir/member.php` | GET | `search` | Kasir, Admin | Direktori data member rental |
| `kasir/member_tambah.php` | GET / POST | `nomor_identitas`, `nama_lengkap`, `no_telp`, `alamat`, `tanggal_daftar`, `buat_akun` | Kasir, Admin | Formulir registrasi member baru & opsi akun |
| `kasir/member_edit.php` | GET / POST | `id` (GET), atribut member (POST) | Kasir, Admin | Formulir edit identitas & status member |
| `kasir/member_hapus.php` | GET | `id` | Kasir, Admin | Handler hapus/nonaktifkan member |
| `kasir/transaksi.php` | GET | `search`, `status` | Kasir, Admin | Tabel seluruh transaksi sewa & pengembalian |
| `kasir/transaksi_tambah.php` | GET / POST | `id_member`, `durasi_hari`, `tanggal_sewa`, `catatan`, `dvd_ids[]` | Kasir, Admin | Formulir pembuatan transaksi peminjaman baru |
| `kasir/transaksi_kembali.php` | GET / POST | `id` (GET), `tanggal_kembali`, `denda_telat`, `kondisi[]`, `denda_kerusakan[]` | Kasir, Admin | Pemrosesan pengembalian kaset & kalkulasi denda |
| `kasir/transaksi_hapus.php` | GET | `id` | Kasir, Admin | Pembatalan transaksi sewa aktif |
| `kasir/cetak_struk.php` | GET | `id` | Kasir, Admin, Member | Tampilan nota/struk kasir ramah cetak |

---

## 4. Rute Modul Member / Pelanggan (`member/`)

| URL Path | Metode | Parameter | Hak Akses | Deskripsi |
|---|---|---|---|---|
| `member/dashboard.php` | GET | - | Member | Dasbor profil member dan status kaset yang dipinjam |
| `member/katalog.php` | GET | `search`, `kategori` | Member | Penelusuran katalog kaset siap sewa |
| `member/sewa_dvd.php` | GET / POST | `id` (GET), `durasi_hari`, `catatan` | Member | Formulir reservasi peminjaman kaset mandiri |
| `member/riwayat.php` | GET | - | Member | Riwayat transaksi peminjaman pribadi |
| `member/profil.php` | GET / POST | `nama_lengkap`, `no_telp`, `alamat`, `password_baru` | Member | Edit informasi identitas dan ubah password |
