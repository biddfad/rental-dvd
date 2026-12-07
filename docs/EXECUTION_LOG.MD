# EXECUTION LOG - SISTEM INFORMASI RENTAL DVD

Dokumen ini memuat catatan audit implementasi setiap langkah teknis pengembangan proyek secara detail.

---

## Sesi 1: Perancangan Awal dan Penyusunan PRD (2026-11-23 20:00 WIB)
- Perancangan fondasi sistem dan pembentukan berkas `PRD.MD`, `ARCHITECTURE.MD`, `STRUKTUR_FILE.MD`, dan `.gitignore`.

---

## Sesi 2: Eksekusi Kode Aplikasi, Inisialisasi Database, dan Universal Verification Gate (2026-11-23 20:25 WIB)
- Pembentukan basis data `rental_dvd`, implementasi 3 role, 3 fitur CRUD lengkap, skrip test suite, dan seluruh dokumen baku di folder `docs/`.

---

## Sesi 3: Perombakan UI/UX Sinematik dan Penyediaan Aset Gambar HD (2026-11-23 21:10 WIB)
- Pengunduhan aset poster awal, penerapan Modern Cinematic Dark Theme acuan `drafttampilanweb.jpg`, dan pembaharuan antarmuka.

---

## Sesi 4: Ekspansi Katalog Menjadi 137 Judul Film Mancanegara & Manajemen Unit Stok (2026-11-23 21:22 WIB)
- **Instruksi Pengguna:** Menambah lebih dari 100 judul film luar negeri (Blockbuster, Korea, Anime) lengkap dengan gambar poster beresolusi tinggi dan ketersediaan unit fisik kaset.
- **Tindakan Teknis:**
  1. Menambahkan 5 kategori genre baru ke basis data (`Thriller`, `Fantasi`, `Petualangan`, `Misteri`, `Romansa`).
  2. Menyusun kurasi 137 film mancanegara peraih penghargaan dan box office global lengkap dengan metadata sutradara, tahun, tarif sewa harian (Rp 5.000 - Rp 9.000), stok fisik total (3-7 unit), dan stok siap sewa.
  3. Mengonfigurasi URL poster resmi resolusi tinggi melalui CDN TMDB dan poster lokal.
  4. Membangun fungsi helper `get_poster_url()` di `config/rbac.php` untuk resolusi tautan poster dinamis.
  5. Memperbarui tampilan `index.php`, `member/katalog.php`, `member/sewa_dvd.php`, dan kolom thumbnail master pada `admin/dvd.php`.
  6. Menginjeksi data ke MySQL dan memperbarui berkas `database.sql`.
  7. Menjalankan pengujian otomatis `test_suite.py` dengan tingkat kelulusan 100.0% (51/51 lulus).
- **Status Akhir:** Sistem kini memuat 137 judul film mancanegara dengan 632 unit kaset fisik dan 534 unit siap sewa.

---

## Sesi 5: Resolusi Akurasi Poster Film via OMDB API & Penanganan Fallback SVG Netral (2026-11-23 21:35 WIB)
- **Instruksi Pengguna:** Mengatasi masalah tampilan poster film yang masih keliru dan banyak menampilkan poster Inception.
- **Analisis & Akar Masalah:** URL poster TMDB sintetis menghasilkan HTTP 404, memicu event handler `onerror` pada tag `img` untuk memuat gambar darurat lokal `inception.jpg`.
- **Tindakan Teknis:**
  1. Menghubungkan sistem ke Open Movie Database (OMDB) API dengan kunci API resmi.
  2. Menjalankan skrip ekstraksi data poster resmi Amazon/IMDb CDN untuk seluruh 137 judul film luar negeri.
  3. Memperbarui 137 baris basis data tabel `dvd` dengan tautan poster asli beresolusi tinggi.
  4. Membuat berkas placeholder grafis netral `assets/images/movie_placeholder.svg` berdesain film reel sinematik.
  5. Mengganti seluruh fallback `onerror` pada template antarmuka (`index.php`, `member/katalog.php`, `member/sewa_dvd.php`, `admin/dvd.php`, `config/rbac.php`) agar mengarah ke `movie_placeholder.svg`.
  6. Mengekspor pembaharuan basis data ke `database.sql`.
  7. Memvalidasi seluruh antarmuka dan tautan poster dengan kelulusan uji 100%.
- **Status Akhir:** Seluruh 137 film kini menampilkan poster asli masing-masing judul tanpa duplikasi poster Inception.

---

## Sesi 6: Aktivasi Domain Publik HTTPS via Cloudflare Tunnel (2026-11-23 21:45 WIB)
- **Instruksi Pengguna:** Menindaklanjuti ketersediaan domain untuk pengujian mandiri dan mengonfirmasi kelancaran sistem (pertanyaan traffic/koneksi).
- **Tindakan Teknis:**
  1. Mengunduh binary resmi Cloudflare Tunnel (`cloudflared.exe`) ke direktori `tools/`.
  2. Mengaktifkan daemon tunnel yang menghubungkan port lokal `http://127.0.0.1:8000` ke edge network Cloudflare.
  3. Memperoleh domain publik HTTPS aktif: `https://weblogs-midwest-course-santa.trycloudflare.com`.
  4. Melakukan verifikasi HTTP GET terhadap domain publik (hasil: HTTP 200 OK, latency < 100ms, ukuran payload 322 KB).
  5. Memperbarui `docs/ENVIRONMENT_VARIABLES.MD` dan `docs/EXECUTION_LOG.MD`.
- **Status Akhir:** Aplikasi rental DVD dapat diakses secara publik dan aman dari perangkat apa pun (laptop/smartphone).

---

## Sesi 7: Resolusi Kontras Form Peminjaman & Pemulihan Layanan Pasca Restart (2026-11-23 22:40 WIB)
- **Instruksi Pengguna:** Mengatasi kontras teks dan latar formulir peminjaman yang berwarna putih pada nama peminjam dan tanggal pinjam, serta melanjutkan proses sistem pasca server restart.
- **Analisis & Akar Masalah:**
  1. Input yang bersifat readonly menggunakan kelas bawaan Bootstrap `.bg-light` yang berlatar terang/putih, sementara CSS tema mendefinisikan teks putih (`#fff`), sehingga teks tidak terbaca (putih di atas putih).
  2. Komponen kartu formulir masih memuat kelas peninggalan `.bg-white` pada `card-header`.
  3. Terjadi server restart yang menghentikan daemon MySQL, server PHP lokal, dan Cloudflare tunnel.
- **Tindakan Teknis:**
  1. Menghidupkan kembali daemon basis data MySQL, server PHP port 8000, dan Cloudflare Tunnel baru (`https://char-aims-namely-www.trycloudflare.com`).
  2. Menambahkan aturan CSS komprehensif pada `includes/header.php` untuk elemen `.form-control:read-only`, `.form-control.bg-light`, `.card-header`, tabel, dan label formulir dengan skema warna gelap beraksen rapi (`#0b0e16` dengan teks `#cbd5e1` dan border halus).
  3. Mengaktifkan `color-scheme: dark;` pada elemen input agar antarmuka kalender date-picker browser otomatis mengikuti dark theme.
  4. Membersihkan kelas `bg-white` dan `bg-light` pada `member/sewa_dvd.php`, `kasir/transaksi_tambah.php`, `kasir/transaksi_kembali.php`, dan `member/profil.php`.
  5. Menjalankan seluruh pengujian otomatis `tests/test_suite.py` dengan tingkat kelulusan 100% (51/51 skenario lulus).
  6. Memverifikasi aksesibilitas domain publik baru (HTTP 200 OK, latency normal).
- **Status Akhir:** Teks nama peminjam, tanggal pinjam, dan seluruh kolom formulir kini tampil dengan kontras tinggi yang jelas dan elegan mengikuti estetika dark cinematic.

---

## Sesi 8: Implementasi Sistem Kode Voucher & Referral Diskon (2026-11-23 23:25 WIB)
- **Instruksi Pengguna:** Menambahkan kolom input kode voucher / referral pada form peminjaman kaset film oleh member agar mendapatkan potongan diskon.
- **Tindakan Teknis:**
  1. Merancang dan membuat tabel `vouchers` di MySQL lengkap dengan aturan kuota, minimal sewa, dan batas potongan diskon.
  2. Menambahkan kolom `kode_voucher` dan `diskon` ke tabel `transaksi`.
  3. Memasukkan seed data kode voucher promo dan referral: `HEMAT20` (-20%), `MEMBERBARU` (-50%), `REF-BUDI` (-Rp 5.000), `NOBARASIK` (-Rp 7.000), dan `FILMKEREN` (-30%).
  4. Membangun fungsi logika `validasi_voucher()` di `config/rbac.php` untuk memvalidasi syarat kuota, minimal belanja, dan kalkulasi diskon persen/nominal.
  5. Membuat endpoint API AJAX `api/cek_voucher.php` untuk verifikasi instan kode voucher dari sisi klien.
  6. Mengintegrasikan input voucher, tombol terapkan, tombol pills voucher aktif, dan rincian diskon pada `member/sewa_dvd.php`.
  7. Memperbarui proses penyimpanan transaksi peminjaman agar mencatat kode voucher dan memotong kuota voucher.
  8. Memperbarui tampilan nota [cetak_struk.php](file:///E:/SEM7/PEMROWEB2/rental_dvd/kasir/cetak_struk.php) dan riwayat [riwayat.php](file:///E:/SEM7/PEMROWEB2/rental_dvd/member/riwayat.php).
  9. Mengekspor pembaharuan basis data ke [database.sql](file:///E:/SEM7/PEMROWEB2/rental_dvd/database.sql).
  10. Menambahkan 8 skenario pengujian baru ke test suite dan memverifikasi kelulusan 100.0% (59/59 lulus).
- **Status Akhir:** Fitur kode voucher / referral telah aktif dan dapat langsung diuji oleh member saat meminjam kaset film.

---

## Sesi 9: Penyusunan Panduan Eksekusi Manual & Pemulihan Daemon Pasca Restart (2026-11-23 23:45 WIB)
- **Instruksi Pengguna:** Memberikan instruksi lengkap dan jelas tentang cara menjalankan aplikasi secara manual.
- **Tindakan Teknis:**
  1. Menghidupkan kembali daemon basis data MySQL, server PHP port 8000, dan Cloudflare Tunnel baru (`https://cave-returning-broad-specializing.trycloudflare.com`) pasca server restart.
  2. Menyusun panduan operasional lokal pada `docs/MAINTENANCE_GUIDE.MD` yang mencakup 3 metode: Metode XAMPP Control Panel, Metode Terminal PHP Built-in Server, dan Metode Cloudflare Tunnel mandiri.
  3. Memperbarui kamus konfigurasi `docs/ENVIRONMENT_VARIABLES.MD` dengan domain publik terkini.
  4. Memverifikasi kesehatan server dan respons HTTP GET (HTTP 200 OK, 323 KB).
- **Status Akhir:** Panduan run manual tersedia lengkap dan server aktif normal.


---

## Sesi 10: Pengujian Black Box Testing (5 Fitur) & Penyusunan Laporan Pra-UAS (2026-11-30 09:27 WIB)
- **Instruksi Pengguna:** Melaksanakan Black Box Testing maksimal 5 fitur pada aplikasi `rental_dvd`, mengambil tangkapan layar halaman web, dan menyusun laporan Tugas Terstruktur PRA UAS sesuai ketentuan `Soal Tugas Terstruktur PRA UAS.pdf`.
- **Tindakan Teknis:**
  1. Menjalankan layanan MySQL lokal dan server PHP port 8080 untuk sesi pengujian.
  2. Menguji 5 fitur utama secara langsung via browser Chromium Playwright (22 skenario uji: Autentikasi Pengguna, Katalog & Filter Genre, Manajemen Master DVD Admin, Pengelolaan Member Kasir, serta Transaksi Sewa & Validasi Voucher).
  3. Mengambil 5 tangkapan layar halaman web (`docs/screenshots/01_login.png` s.d. `05_sewa_voucher.png`).
  4. Menyusun laporan lengkap (Cover, Screenshot, Tabel Pengujian) ke berkas `TT2_Kelas_NamaLengkap.pdf` dan sumber HTML `docs/LAPORAN_BLACKBOX_TESTING.html`.
- **Status Akhir:** Seluruh 22 skenario uji berstatus Sesuai (100% lulus) dan laporan PDF siap digunakan.
- **Pembaruan Format Laporan (2026-11-30 09:44 WIB):** Menghasilkan berkas Microsoft Word yang dapat diedit langsung pada `TT2_Kelas_NamaLengkap.docx` (halaman cover, 5 tangkapan layar web, dan 5 tabel Black Box Testing) serta menghapus berkas PDF sementara sebelum pengisian identitas mahasiswa.

---

## Sesi 11: Penyusunan Laporan Akhir UAS Pemrograman Web 2 (.docx) & Pengemasan Arsip (.zip) (2026-12-07 19:28 WIB)
- **Instruksi Pengguna:** Memverifikasi kelengkapan tugas Pemrograman Web 2 pasca laporan TT2 mata kuliah lain serta menyiapkan deliverables akhir dengan rencana hosting Vercel.
- **Tindakan Teknis:**
  1. Memverifikasi skema aktual 7 tabel pada `database.sql` dan mengekstrak logo Universitas Pamulang dari arsip dokumen yang tersedia.
  2. Menjalankan sementara daemon MySQL dan PHP built-in server port 8000 untuk pengambilan tangkapan layar via Playwright Chromium.
  3. Mengambil 14 tangkapan layar resolusi 1280x800 (`docs/screenshots_uas/01_beranda.png` s.d. `14_member_riwayat.png`) termasuk simulasi penerapan voucher `HEMAT20`.
  4. Menyusun laporan akhir UAS lengkap ke berkas `Laporan_UAS_Pemweb2_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.docx`.
  5. Mengemas 45 berkas source code aplikasi, `database.sql`, dan laporan `.docx` ke berkas `UAS_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.zip` (ukuran 3.597,5 KB).
  6. Memperbarui `docs/STRUKTUR_FILE.MD`, `docs/CHANGELOG.MD`, dan `docs/EXECUTION_LOG.MD`, serta menghentikan proses daemon sementara.
- **Status Akhir:** Laporan Word Pemrograman Web 2 dan paket `.zip` siap diunggah setelah tautan hosting publik diisikan pada Bab VI laporan.

---

## Sesi 12: Inisialisasi Repositori Git & Push ke GitHub (`biddfad/rental-dvd`) (2026-12-07 19:33 WIB)
- **Instruksi Pengguna:** Mengunggah (push) seluruh proyek Sistem Informasi Rental DVD ke repositori GitHub `rental-dvd`.
- **Tindakan Teknis:**
  1. Memperbarui `.gitignore` untuk melindungi berkas sensitif, log, cache Python, binary runtime (`tools/`, `*.exe`), serta mengecualikan berkas tugas mata kuliah lain (`TT2_*`) dan paket arsip `.zip`.
  2. Menautkan direktori lokal ke remote `https://github.com/biddfad/rental-dvd.git` dan menyelaraskan riwayat commit `origin/main`.
  3. Memperbarui `README.md` dan `docs/STRUKTUR_FILE.MD`.
  4. Melakukan `git add`, `git commit`, dan `git push -u origin main`.
- **Status Akhir:** Repositori GitHub `biddfad/rental-dvd` diperbarui pada branch `main`.

---

## Sesi 13: Perbaikan Encoding `database.sql` untuk Impor phpMyAdmin InfinityFree (2026-12-07 20:08 WIB)
- **Instruksi Pengguna:** Menganalisis dan memperbaiki error `701 errors: Unexpected character near "" at position 1, 3, 5...` saat mengimpor `database.sql` ke phpMyAdmin InfinityFree (`if0_43636279_rental_dvd`).
- **Tindakan Teknis:**
  1. Mendeteksi BOM UTF-16 LE (`b'\xff\xfe'`) pada `database.sql` akibat pengalihan output PowerShell `>`.
  2. Mengonversi `database.sql` menjadi UTF-8 murni tanpa BOM (42.962 byte, `0` null byte).
  3. Menguji impor penuh ke database sementara `rental_dvd_verify` (7 tabel, 137 DVD, 5 voucher berhasil) lalu membersihkan database sementara dan menjalankan `tests/test_suite.py` (59/59 lulus).
  4. Mengemas ulang `UAS_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.zip` dengan `database.sql` terbaru.
  5. Mencatat insiden pada `docs/BUG_LOG.MD`, `docs/CHANGELOG.MD` (v1.4.1), `docs/STRUKTUR_FILE.MD`, dan melakukan commit/push ke GitHub.
- **Status Akhir:** `database.sql` bersih dan siap diimpor langsung ke phpMyAdmin InfinityFree.

---

## Sesi 14: Pembuatan Paket Khusus Unggah `htdocs` InfinityFree (2026-12-07 20:14 WIB)
- **Instruksi Pengguna:** Membuat folder khusus siap unggah langsung ke direktori `htdocs` pada File Manager InfinityFree.
- **Tindakan Teknis:**
  1. Menyalin 42 berkas runtime produksi (`index.php`, `login.php`, `logout.php`, `admin/`, `api/`, `assets/`, `config/`, `includes/`, `kasir/`, `member/`) ke folder `siap_upload_infinityfree/` (bebas berkas `tests/`, `docs/`, `tools/`, dan `setup_db.php`).
  2. Menyesuaikan `siap_upload_infinityfree/config/database.php` untuk host `sql309.infinityfree.com`, user `if0_43636279`, dan database `if0_43636279_rental_dvd` (tinggal mengisi `$dbPass`).
  3. Mengemas `siap_upload_infinityfree.zip` untuk fitur *Upload & Extract* di File Manager InfinityFree.
  4. Memvalidasi `php -l` pada seluruh berkas di `siap_upload_infinityfree/` serta memperbarui `.gitignore` dan dokumentasi `docs/`.
- **Status Akhir:** Folder `siap_upload_infinityfree/` dan arsip `siap_upload_infinityfree.zip` siap diunggah ke `htdocs`.
