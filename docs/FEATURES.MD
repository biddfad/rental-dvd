# FEATURES SPECIFICATION - SISTEM INFORMASI RENTAL DVD

Dokumen ini menjelaskan seluruh spesifikasi fitur fungsional, operasi CRUD, dan kendali hak akses pengguna pada sistem.

---

## 1. Fitur Utama 1: CRUD Master Data DVD & Inventaris Kaset
- **Create (`admin/dvd_tambah.php`):**
  - Mendaftarkan kaset film baru dengan atribut: Kode unik DVD, judul film, kategori genre, tahun rilis, sutradara, tarif sewa harian, dan jumlah stok awal.
  - Memvalidasi keunikan kode DVD agar tidak terjadi duplikasi rekaman fisik.
- **Read (`admin/dvd.php`, `index.php`, `member/katalog.php`):**
  - Menampilkan daftar koleksi film lengkap dengan status ketersediaan stok fisik real-time.
  - Fitur pencarian multi-kolom (judul, sutradara, kode kaset) dan filter per kategori genre.
- **Update (`admin/dvd_edit.php`):**
  - Memperbarui metadata film, penyesuaian tarif sewa, dan penambahan atau pengurangan unit stok fisik dengan sinkronisasi stok siap sewa.
- **Delete (`admin/dvd_hapus.php`):**
  - Menghapus judul kaset dari inventaris dengan proteksi integritas: sistem menolak penghapusan apabila terdapat unit kaset yang sedang dipinjam dalam transaksi aktif.

---

## 2. Fitur Utama 2: CRUD Data Member / Pelanggan
- **Create (`kasir/member_tambah.php`):**
  - Mendaftarkan anggota rental baru lengkap dengan Nomor Identitas (KTP/SIM), nama lengkap, kontak telepon, alamat domisili, dan tanggal daftar.
  - Opsi terintegrasi pembuatan akun login web mandiri untuk member dengan role `member`.
- **Read (`kasir/member.php`):**
  - Direktori anggota aktif dengan indikator jumlah kaset yang sedang dipinjam saat ini.
- **Update (`kasir/member_edit.php`):**
  - Memperbarui kontak telepon, domisili, dan status keaktifan member (Aktif / Nonaktif).
- **Delete (`kasir/member_hapus.php`):**
  - Menolak penghapusan member jika masih memiliki pinjaman kaset aktif.
  - Jika member memiliki riwayat transaksi masa lalu, sistem mengubah status menjadi nonaktif demi menjaga integritas data akuntansi.

---

## 3. Fitur Utama 3: CRUD Transaksi Peminjaman & Pengembalian DVD
- **Create (`kasir/transaksi_tambah.php`, `member/sewa_dvd.php`):**
  - Pembuatan nota peminjaman baru dengan kode transaksi otomatis (`TRX-YYYYMM-XXXX`).
  - Pemilihan 1 atau lebih judul kaset DVD yang memiliki stok tersedia.
  - Perhitungan otomatis tanggal jatuh tempo berdasarkan durasi hari pinjam.
  - Pengurangan kuota stok kaset secara otomatis di bawah mekanisme transaksi database (`mysqli_begin_transaction`).
- **Read (`kasir/transaksi.php`, `member/riwayat.php`, `admin/dashboard.php`):**
  - Menampilkan daftar transaksi berjalan dan riwayat transaksi selesai.
  - Indikator peringatan jatuh tempo dan kalkulasi estimasi denda harian secara real-time.
- **Update (`kasir/transaksi_kembali.php`):**
  - Pemrosesan pengembalian kaset: pencatatan tanggal kembali riil, penghitungan denda telat otomatis (Rp 2.000 / hari keterlambatan).
  - Pemeriksaan kondisi fisik kaset (Baik, Rusak, Hilang) dengan opsi denda ganti rugi.
  - Pemulihan kembali stok kaset DVD yang dikembalikan utuh ke status siap sewa.
- **Delete (`kasir/transaksi_hapus.php`):**
  - Pembatalan transaksi sewa aktif keliru dengan pemulihan kembali kuota stok kaset.

---

## 4. Fitur Pendukung: Pengelolaan Akun & RBAC (`admin/users.php`)
- Pengelolaan akun petugas kasir dan administrator sistem.
- Penetapan role pengguna (`admin`, `kasir`, `member`) dengan enforcement middleware keamanan.
- Enkripsi kata sandi menggunakan algoritma BCRYPT `password_hash()` dan verifikasi aman.

---

## 5. Fitur Pendukung: Laporan & Cetak Bukti Transaksi
- **Cetak Nota / Struk (`kasir/cetak_struk.php`):**
  - Template nota kasir bergaya struk thermal dengan rincian durasi, daftar film, tarif, dan denda.
- **Rekapitulasi Keuangan (`admin/laporan.php`):**
  - Filter laporan berdasarkan rentang tanggal dan status transaksi.
  - Penghitungan grand total pendapatan sewa dan denda dengan tampilan siap cetak (Print / PDF).

---

## 6. Fitur Kode Voucher & Referral Diskon (`member/sewa_dvd.php`, `api/cek_voucher.php`)
- **Tujuan:** Memberikan kemudahan potongan harga sewa kaset film bagi member menggunakan kode promo maupun referral teman.
- **Mekanisme Validasi Asinkron (AJAX):**
  - Member dapat mengetikkan kode voucher atau mengeklik badge voucher promo aktif (`HEMAT20`, `MEMBERBARU`, `REF-BUDI`, dll.).
  - Endpoint `api/cek_voucher.php` melakukan validasi waktu-nyata status kuota, tipe diskon (persentase atau nominal tunai), batas maksimal diskon, dan batas minimum sewa.
  - Tampilan ringkasan estimasi secara langsung memunculkan baris potongan diskon hijau dan memperbarui total akhir bayar.
- **Keamanan Transaksi Sisi Server (Double-Check):**
  - Backend PHP pada `member/sewa_dvd.php` memvalidasi ulang kode voucher sebelum commit transaksi basis data.
  - Kuota voucher terpakai otomatis bertambah (`terpakai + 1`).
  - Nilai potongan dan kode voucher tersimpan di tabel `transaksi` (`kode_voucher`, `diskon`).
  - Terintegrasi penuh pada bukti nota cetak `kasir/cetak_struk.php` dan riwayat sewa member `member/riwayat.php`.
