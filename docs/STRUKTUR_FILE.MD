# STRUKTUR DIREKTORI DAN BERKAS PROYEK

Dokumen ini memetakan susunan tata kelola berkas pada Sistem Informasi Rental DVD.

```
rental_dvd/
├── .gitignore                      # Konfigurasi proteksi berkas sensitif dan artefak runtime
├── README.md                       # Dokumentasi ringkas proyek untuk repositori GitHub
├── database.sql                    # Skrip inisialisasi basis data dan data seed awal (7 tabel)
├── index.php                       # Landing page katalog publik / gerbang utama
├── login.php                       # Antarmuka dan pemroses autentikasi login terpusat
├── logout.php                      # Pemutus sesi aktif dan pembersih cookie sesi
├── setup_db.php                    # Skrip inisialisasi ulang basis data dan akun demo
├── Laporan_UAS_Pemweb2_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.docx
├── UAS_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.zip
├── siap_upload_infinityfree/       # Folder bersih khusus unggah langsung ke htdocs InfinityFree
├── siap_upload_infinityfree.zip    # Arsip paket htdocs (1,39 MB) untuk Extract di File Manager
│
├── api/
│   └── cek_voucher.php             # Endpoint JSON AJAX validasi kode voucher & referral
│
├── config/
│   ├── database.php                # Konfigurasi koneksi MySQL terpusat
│   └── rbac.php                    # Helper, kalkulasi denda/voucher, dan middleware RBAC
│
├── includes/
│   ├── header.php                  # Header HTML & CSS Modern Cinematic Dark Theme
│   ├── footer.php                  # Footer HTML dan skrip library antarmuka
│   └── navbar.php                  # Navigasi menu dinamis per role
│
├── admin/
│   ├── dashboard.php               # Dasbor utama administrator
│   ├── dvd.php                     # CRUD Master Data DVD & inventaris stok
│   ├── dvd_tambah.php              # Formulir penambahan data DVD
│   ├── dvd_edit.php                # Formulir perubahan data DVD
│   ├── dvd_hapus.php               # Handler pemrosesan hapus DVD
│   ├── kategori.php                # CRUD Master Kategori genre film
│   ├── users.php                   # Manajemen pengguna dan penetapan role
│   └── laporan.php                 # Rekapitulasi laporan sewa dan ekspor data
│
├── kasir/
│   ├── dashboard.php               # Dasbor operasional kasir rental
│   ├── member.php                  # CRUD Data Member rental
│   ├── member_tambah.php           # Formulir registrasi member baru
│   ├── member_edit.php             # Formulir pembaruan identitas member
│   ├── member_hapus.php            # Handler penghapusan member
│   ├── transaksi.php               # CRUD Transaksi Peminjaman & Pengembalian
│   ├── transaksi_tambah.php        # Formulir pembuatan transaksi sewa baru
│   ├── transaksi_kembali.php       # Formulir pengembalian dan kalkulasi denda
│   ├── transaksi_hapus.php         # Handler pembatalan/hapus transaksi
│   └── cetak_struk.php             # Halaman cetak bukti sewa dan pengembalian
│
├── member/
│   ├── dashboard.php               # Dasbor personal penyewa / member
│   ├── katalog.php                 # Penelusuran katalog 137 film & filter genre
│   ├── sewa_dvd.php                # Formulir peminjaman mandiri + kode voucher diskon
│   ├── riwayat.php                 # Riwayat pinjaman, voucher, status jatuh tempo & denda
│   └── profil.php                  # Pengaturan profil dan sandi member
│
├── assets/
│   └── images/                     # Aset poster lokal, banner hero, dan placeholder SVG
│
├── tests/
│   ├── test_suite.py               # Suite pengujian otomatis (59 skenario lulus 100%)
│   ├── run_tests.php               # Test runner unit & integrasi PHP
│   ├── build_uas_report.py         # Generator laporan akhir UAS (.docx) dan arsip (.zip)
│   ├── README.MD                   # Panduan arsitektur pengujian
│   └── TEST_LOG.MD                 # Log hasil eksekusi pengujian
│
└── docs/
    ├── screenshots_uas/            # 14 tangkapan layar antarmuka untuk laporan UAS
    ├── screenshots/                # Tangkapan layar pengujian Pra-UAS
    ├── PRD.MD                      # Product Requirement Document spesifikasi proyek
    ├── ARCHITECTURE.MD             # Arsitektur sistem, aliran data, dan kontrol keamanan
    ├── STRUKTUR_FILE.MD            # Peta berkas dan relasi direktori proyek
    ├── FEATURES.MD                 # Spesifikasi fitur lengkap aplikasi
    ├── WORKFLOW.MD                 # Diagram alir proses bisnis
    ├── SYNTAX_BOT.MD               # Kamus rute dan parameter aplikasi
    ├── ENVIRONMENT_VARIABLES.MD    # Parameter konfigurasi sistem
    ├── INTEGRATION_GUIDE.MD        # Panduan integrasi modul
    ├── MAINTENANCE_GUIDE.MD        # SOP pemeliharaan dan cara run manual
    ├── TROUBLESHOOTING.MD          # Runbook penanganan kendala
    ├── BUG_LOG.MD                  # Catatan defek fungsional & resolusinya
    ├── CHANGELOG.MD                # Riwayat perubahan dan versi pengembangan
    └── EXECUTION_LOG.MD            # Jejak audit langkah implementasi sistem
```
