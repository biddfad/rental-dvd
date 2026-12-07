# WORKFLOW DAN SIKLUS SISTEM - SISTEM INFORMASI RENTAL DVD

Dokumen ini mendokumentasikan alur eksekusi, siklus hidup transaksi, dan mekanisme checkpoints pada aplikasi.

---

## 1. Alur Autentikasi dan Pengendalian Akses (RBAC Lifecycle)

```mermaid
flowchart TD
    Start([Pengguna Mengakses Sistem]) --> Login[Input Username & Password di login.php]
    Login --> AuthCheck{Kredensial Valid?}
    AuthCheck -- Tidak --> LoginFail[Tampilkan Pesan Error]
    AuthCheck -- Ya --> RoleBranch{Identifikasi Role}
    
    RoleBranch -- admin --> AdminDash[Arahkan ke admin/dashboard.php]
    RoleBranch -- kasir --> KasirDash[Arahkan ke kasir/dashboard.php]
    RoleBranch -- member --> MemberDash[Arahkan ke member/dashboard.php]

    AdminDash --> AdminAccess[Akses: DVD, Kategori, Member, Transaksi, Users, Laporan]
    KasirDash --> KasirAccess[Akses: Member, Transaksi, Cetak Struk]
    MemberDash --> MemberAccess[Akses: Katalog, Sewa Mandiri, Riwayat, Profil]
```

---

## 2. Siklus Hidup Transaksi Peminjaman dan Pengembalian DVD

```mermaid
sequenceDiagram
    autonumber
    actor Pelanggan as Member / Kasir
    participant App as Web Application (PHP)
    participant DB as Basis Data (MySQL)

    Note over Pelanggan,DB: SIKLUS PEMINJAMAN (SEWA)
    Pelanggan->>App: Pilih Member & 1 atau lebih Judul DVD
    App->>DB: Periksa Ketersediaan Stok (stok_tersedia > 0)
    DB-->>App: Stok Dikonfirmasi Siap
    opt Input Kode Voucher / Referral
        Pelanggan->>App: Masukkan Kode Promo (AJAX ke api/cek_voucher.php)
        App->>DB: Cek Validitas, Kuota, & Minimal Sewa
        DB-->>App: Data Voucher Sah
        App-->>Pelanggan: Terapkan Potongan Diskon Instan
    end
    App->>DB: INSERT transaksi (status='sewa', diskon, kode_voucher)
    App->>DB: INSERT transaksi_detail (kaset terpilih)
    App->>DB: UPDATE dvd (stok_tersedia = stok_tersedia - 1)
    App->>DB: UPDATE vouchers (terpakai = terpakai + 1)
    DB-->>App: Commit Transaksi
    App-->>Pelanggan: Tampilkan Nota / Struk Bukti Sewa

    Note over Pelanggan,DB: SIKLUS PENGEMBALIAN & KALKULASI DENDA
    Pelanggan->>App: Input Tanggal Kembali & Cek Fisik Kaset
    App->>App: Hitung Selisih Hari vs Batas Jatuh Tempo
    alt Terlambat Kembali
        App->>App: Denda = Hari_Telat * Rp 2.000 + Biaya_Kerusakan
    else Tepat Waktu
        App->>App: Denda Telat = Rp 0
    end
    App->>DB: UPDATE transaksi (status='kembali', total_denda=...)
    App->>DB: UPDATE transaksi_detail (kondisi_kembali=...)
    App->>DB: UPDATE dvd (stok_tersedia = stok_tersedia + 1)
    DB-->>App: Commit Transaksi
    App-->>Pelanggan: Cetak Struk Pelunasan Pengembalian
```

---

## 3. Checkpoints Keamanan & Integritas Transaksi
- **Checkpoint 1 (Stok Lock):** Memastikan stok tidak menjadi negatif ketika dua penyewa mengajukan kaset yang sama secara bersamaan.
- **Checkpoint 2 (Foreign Key Shield):** Menolak penghapusan member atau DVD yang memiliki kaitan transaksi berjalan berstatus sewa.
- **Checkpoint 3 (RBAC Enforcement):** Setiap skrip modul memeriksa sesi secara absolut menggunakan fungsi `wajib_role()` di awal eksekusi berkas.
