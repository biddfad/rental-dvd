# ENVIRONMENT VARIABLES & SYSTEM CONFIGURATION

Dokumen ini memuat kamus parameter konfigurasi, konstanta sistem, dan nilai default tanpa mengekspos kredensial rahasia.

---

## 1. Konfigurasi Basis Data (`config/database.php`)

| Variabel | Tipe Data | Nilai Default Lokal | Deskripsi |
|---|---|---|---|
| `$dbHost` | String | `localhost` | Alamat host server MySQL / MariaDB (fallback: `127.0.0.1`) |
| `$dbUser` | String | `root` | Nama pengguna database lokal |
| `$dbPass` | String | `""` (kosong) | Kata sandi pengguna database |
| `$dbName` | String | `rental_dvd` | Nama basis data aplikasi |
| Port | Integer | `3306` | Port jaringan koneksi MySQL |

---

## 2. Parameter Operasional Bisnis (`config/rbac.php`)

| Parameter | Tipe Data | Nilai Default | Deskripsi |
|---|---|---|---|
| `TARIF_DENDA_PER_HARI` | Integer | `2000` | Besaran denda per hari keterlambatan pengembalian (Rupiah) |
| `DEFAULT_DURASI_SEWA` | Integer | `3` | Durasi standar peminjaman DVD (hari) |
| `ESTIMASI_DENDA_RUSAK` | Integer | `10000` | Acuan denda penggantian kaset cakram tergores/rusak fisik |
| `ESTIMASI_DENDA_HILANG`| Integer | `50000` | Acuan denda penggantian kaset DVD hilang |

---

## 3. Konfigurasi Sesi PHP
- `session.name`: Standar `PHPSESSID`
- `session.cookie_httponly`: `true`
- Masa berlaku sesi: Otomatis berakhir saat browser ditutup atau pengguna menekan tombol `logout.php`.

---

## 4. Konfigurasi Domain Publik (Cloudflare Tunnel)

| Parameter | Nilai Aktif | Deskripsi |
|---|---|---|
| Local Origin | `http://127.0.0.1:8000` | Port aplikasi web lokal PHP Development Server |
| Public HTTPS Domain | `https://cave-returning-broad-specializing.trycloudflare.com` | Domain publik terenkripsi SSL untuk pengujian dan evaluasi UAS |
| Tunnel Protocol | QUIC / HTTP2 | Protokol konektivitas berkecepatan tinggi edge Cloudflare |
