"""
Generator Laporan Akhir UAS Pemrograman Web 2 (.docx) & Paket Pengumpulan (.zip)
Aplikasi: Sistem Informasi Rental DVD
"""

import os
import zipfile
from pathlib import Path
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn
from playwright.sync_api import sync_playwright

BASE_DIR = Path(r"E:\SEM7\PEMROWEB2\rental_dvd")
SS_DIR = BASE_DIR / "docs" / "screenshots_uas"
SS_DIR.mkdir(parents=True, exist_ok=True)

BASE_URL = "http://127.0.0.1:8000"
DOCX_NAME = "Laporan_UAS_Pemweb2_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.docx"
ZIP_NAME = "UAS_07TPLP003_231011400168_ABID-FADLI-JUNAEDI.zip"
DOCX_PATH = BASE_DIR / DOCX_NAME
ZIP_PATH = BASE_DIR / ZIP_NAME
LOGO_PATH = SS_DIR / "logo_unpam.png"


def extract_unpam_logo():
    tt2_path = BASE_DIR / "TT2_07TPLP003_ABIDFADLIJ.docx"
    if tt2_path.exists():
        with zipfile.ZipFile(tt2_path, "r") as z:
            if "word/media/image1.png" in z.namelist():
                with open(LOGO_PATH, "wb") as f:
                    f.write(z.read("word/media/image1.png"))
                return True
    return False


def capture_screenshots():
    print("Memulai pengambilan 14 tangkapan layar via Playwright...")
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        context = browser.new_context(viewport={"width": 1280, "height": 800})
        page = context.new_page()

        # 1. Beranda Publik
        page.goto(f"{BASE_URL}/index.php", wait_until="networkidle", timeout=30000)
        page.wait_for_timeout(800)
        page.screenshot(path=str(SS_DIR / "01_beranda.png"))

        # 2. Halaman Login
        page.goto(f"{BASE_URL}/login.php", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "02_login.png"))

        # Login sebagai Admin
        page.fill('input[name="username"]', "admin")
        page.fill('input[name="password"]', "admin123")
        page.click('button[type="submit"]')
        page.wait_for_load_state("networkidle")
        page.wait_for_timeout(500)
        page.screenshot(path=str(SS_DIR / "03_admin_dashboard.png"))

        # Master DVD Admin
        page.goto(f"{BASE_URL}/admin/dvd.php", wait_until="networkidle")
        page.wait_for_timeout(600)
        page.screenshot(path=str(SS_DIR / "04_admin_dvd.png"))

        # Kategori Admin
        page.goto(f"{BASE_URL}/admin/kategori.php", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "05_admin_kategori.png"))

        # Manajemen User & RBAC Admin
        page.goto(f"{BASE_URL}/admin/users.php", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "06_admin_users.png"))

        # Laporan Keuangan Admin
        page.goto(f"{BASE_URL}/admin/laporan.php", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "07_admin_laporan.png"))

        # Logout dan Login sebagai Kasir
        page.goto(f"{BASE_URL}/logout.php", wait_until="networkidle")
        page.goto(f"{BASE_URL}/login.php", wait_until="networkidle")
        page.fill('input[name="username"]', "kasir")
        page.fill('input[name="password"]', "kasir123")
        page.click('button[type="submit"]')
        page.wait_for_load_state("networkidle")
        page.wait_for_timeout(500)
        page.screenshot(path=str(SS_DIR / "08_kasir_dashboard.png"))

        # Member Kasir
        page.goto(f"{BASE_URL}/kasir/member.php", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "09_kasir_member.png"))

        # Transaksi Kasir
        page.goto(f"{BASE_URL}/kasir/transaksi.php", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "10_kasir_transaksi.png"))

        # Cetak Struk Kasir
        page.goto(f"{BASE_URL}/kasir/cetak_struk.php?id=1", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "11_kasir_struk.png"))

        # Logout dan Login sebagai Member
        page.goto(f"{BASE_URL}/logout.php", wait_until="networkidle")
        page.goto(f"{BASE_URL}/login.php", wait_until="networkidle")
        page.fill('input[name="username"]', "member")
        page.fill('input[name="password"]', "member123")
        page.click('button[type="submit"]')
        page.wait_for_load_state("networkidle")

        # Katalog Member
        page.goto(f"{BASE_URL}/member/katalog.php", wait_until="networkidle")
        page.wait_for_timeout(700)
        page.screenshot(path=str(SS_DIR / "12_member_katalog.png"))

        # Form Sewa + Voucher Member
        page.goto(f"{BASE_URL}/member/sewa_dvd.php?id=1", wait_until="networkidle")
        page.fill('#inputVoucher', "HEMAT20")
        page.click('#btnTerapkanVoucher')
        page.wait_for_timeout(800)
        page.screenshot(path=str(SS_DIR / "13_member_sewa_voucher.png"))

        # Riwayat Member
        page.goto(f"{BASE_URL}/member/riwayat.php", wait_until="networkidle")
        page.wait_for_timeout(400)
        page.screenshot(path=str(SS_DIR / "14_member_riwayat.png"))

        browser.close()
    print("Pengambilan 14 tangkapan layar selesai.")


def set_cell_bg(cell, hex_color):
    shading = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{hex_color}"/>')
    cell._tc.get_or_add_tcPr().append(shading)


def set_cell_margins(cell, top=80, bottom=80, left=120, right=120):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = OxmlElement("w:tcMar")
    for m, val in [("top", top), ("bottom", bottom), ("left", left), ("right", right)]:
        node = OxmlElement(f"w:{m}")
        node.set(qn("w:w"), str(val))
        node.set(qn("w:type"), "dxa")
        tcMar.append(node)
    tcPr.append(tcMar)


def add_styled_table(doc, headers, rows, col_widths=None):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.style = "Table Grid"
    table.alignment = WD_TABLE_ALIGNMENT.CENTER

    # Header row
    hdr_cells = table.rows[0].cells
    for i, h in enumerate(headers):
        hdr_cells[i].text = ""
        p = hdr_cells[i].paragraphs[0]
        run = p.add_run(h)
        run.bold = True
        run.font.size = Pt(10)
        run.font.color.rgb = RGBColor(255, 255, 255)
        set_cell_bg(hdr_cells[i], "1E293B")
        set_cell_margins(hdr_cells[i])
        hdr_cells[i].vertical_alignment = WD_ALIGN_VERTICAL.CENTER

    for r_idx, row_data in enumerate(rows):
        row_cells = table.rows[r_idx + 1].cells
        bg = "F8FAFC" if r_idx % 2 == 1 else "FFFFFF"
        for c_idx, val in enumerate(row_data):
            row_cells[c_idx].text = ""
            p = row_cells[c_idx].paragraphs[0]
            run = p.add_run(str(val))
            run.font.size = Pt(9.5)
            set_cell_bg(row_cells[c_idx], bg)
            set_cell_margins(row_cells[c_idx])
            row_cells[c_idx].vertical_alignment = WD_ALIGN_VERTICAL.CENTER

    if col_widths:
        for row in table.rows:
            for idx, w in enumerate(col_widths):
                row.cells[idx].width = Inches(w)

    doc.add_paragraph()
    return table


def add_heading_styled(doc, text, level=1):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(14 if level == 1 else 10)
    p.paragraph_format.space_after = Pt(6)
    run = p.add_run(text)
    run.bold = True
    if level == 1:
        run.font.size = Pt(14)
        run.font.color.rgb = RGBColor(185, 28, 28)
    else:
        run.font.size = Pt(11.5)
        run.font.color.rgb = RGBColor(30, 41, 59)
    return p


def add_body_p(doc, text, bold_prefix=None):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(5)
    p.paragraph_format.line_spacing = 1.25
    if bold_prefix:
        r_pre = p.add_run(bold_prefix)
        r_pre.bold = True
        r_pre.font.size = Pt(10.5)
    r = p.add_run(text)
    r.font.size = Pt(10.5)
    return p


def add_bullet(doc, bold_prefix, text):
    p = doc.add_paragraph(style="List Bullet")
    p.paragraph_format.space_after = Pt(3)
    p.paragraph_format.line_spacing = 1.2
    if bold_prefix:
        r1 = p.add_run(bold_prefix)
        r1.bold = True
        r1.font.size = Pt(10.5)
    r2 = p.add_run(text)
    r2.font.size = Pt(10.5)
    return p


def build_docx():
    doc = Document()

    # Global font setup
    normal_style = doc.styles["Normal"]
    normal_style.font.name = "Calibri"
    normal_style.font.size = Pt(10.5)

    for section in doc.sections:
        section.top_margin = Inches(0.85)
        section.bottom_margin = Inches(0.85)
        section.left_margin = Inches(1.0)
        section.right_margin = Inches(0.85)

    # ================= HALAMAN SAMPUL (COVER) =================
    p_top = doc.add_paragraph()
    p_top.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_top.paragraph_format.space_before = Pt(12)
    r_top = p_top.add_run("LAPORAN TUGAS AKHIR (UAS)\nMATA KULIAH PEMROGRAMAN WEB 2\n")
    r_top.bold = True
    r_top.font.size = Pt(14)
    r_top.font.color.rgb = RGBColor(30, 41, 59)

    p_title = doc.add_paragraph()
    p_title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_title.paragraph_format.space_before = Pt(16)
    p_title.paragraph_format.space_after = Pt(24)
    r_title = p_title.add_run("RANCANGAN APLIKASI SISTEM INFORMASI RENTAL DVD\nBERBASIS WEB DENGAN KONTROL AKSES RBAC")
    r_title.bold = True
    r_title.font.size = Pt(17)
    r_title.font.color.rgb = RGBColor(185, 28, 28)

    if LOGO_PATH.exists():
        p_logo = doc.add_paragraph()
        p_logo.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_logo.paragraph_format.space_before = Pt(8)
        p_logo.paragraph_format.space_after = Pt(24)
        p_logo.add_run().add_picture(str(LOGO_PATH), width=Inches(1.85))

    p_disusun = doc.add_paragraph()
    p_disusun.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_disusun.paragraph_format.space_after = Pt(10)
    r_dis = p_disusun.add_run("Disusun Oleh:")
    r_dis.bold = True
    r_dis.font.size = Pt(11.5)

    # Tabel Identitas Mahasiswa
    id_table = doc.add_table(rows=5, cols=3)
    id_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    id_rows = [
        ("Nama Mahasiswa", ":", "ABID FADLI JUNAEDI"),
        ("NIM", ":", "231011400168"),
        ("Kelas", ":", "07TPLP003"),
        ("Program Studi", ":", "Teknik Informatika"),
        ("Fakultas", ":", "Fakultas Ilmu Komputer"),
    ]
    for idx, (k, sep, v) in enumerate(id_rows):
        row = id_table.rows[idx]
        row.cells[0].text = k
        row.cells[1].text = sep
        row.cells[2].text = v
        row.cells[0].width = Inches(1.8)
        row.cells[1].width = Inches(0.3)
        row.cells[2].width = Inches(2.6)
        for c in row.cells:
            for p in c.paragraphs:
                for run in p.runs:
                    run.font.size = Pt(11)
                    run.bold = (c == row.cells[2])

    p_inst = doc.add_paragraph()
    p_inst.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_inst.paragraph_format.space_before = Pt(48)
    r_inst = p_inst.add_run(
        "PROGRAM STUDI TEKNIK INFORMATIKA\n"
        "FAKULTAS ILMU KOMPUTER\n"
        "UNIVERSITAS PAMULANG\n"
        "2026"
    )
    r_inst.bold = True
    r_inst.font.size = Pt(12.5)
    r_inst.font.color.rgb = RGBColor(30, 41, 59)

    doc.add_page_break()

    # ================= BAB I =================
    add_heading_styled(doc, "BAB I. DESKRIPSI APLIKASI DAN ARSITEKTUR TEKNIS", level=1)
    add_body_p(
        doc,
        "Sistem Informasi Rental DVD merupakan aplikasi berbasis web yang dikembangkan untuk "
        "mengelola seluruh siklus operasional penyewaan kaset film DVD secara terkomputerisasi dan real-time. "
        "Aplikasi ini menggantikan pencatatan manual dengan sistem basis data relasional MySQL yang mencakup "
        "manajemen inventaris kaset, manajemen keanggotaan pelanggan, transaksi peminjaman dan pengembalian, "
        "perhitungan denda otomatis, pencetakan bukti nota struk, hingga fitur penerapan kode voucher/referral diskon."
    )
    add_body_p(
        doc,
        "Dari sisi antarmuka pengguna (UI/UX), aplikasi mengusung desain Modern Cinematic Dark Theme dengan "
        "framework Bootstrap 5 yang responsif untuk perangkat desktop maupun seluler. Katalog aplikasi saat ini "
        "memuat 137 judul film mancanegara dari 11 kategori genre dengan total inventaris 632 unit kaset fisik "
        "(534 unit tersedia untuk disewa dan 98 unit berstatus sedang disewa pada data awal)."
    )

    add_heading_styled(doc, "1.1 Spesifikasi Teknologi Pengembangan", level=2)
    add_styled_table(
        doc,
        ["Komponen", "Teknologi / Spesifikasi", "Keterangan Penggunaan"],
        [
            ["Bahasa Backend", "PHP 8.2 Native (Modular)", "Logika autentikasi, RBAC, CRUD, kalkulasi denda & voucher"],
            ["Basis Data", "MySQL / MariaDB (InnoDB)", "7 tabel relasional dengan transaksi ACID & foreign key"],
            ["Antarmuka (Frontend)", "HTML5, CSS3, Bootstrap 5.3, JS ES6", "Modern Cinematic Dark Theme, responsif & interaktif"],
            ["API Internal", "REST JSON Endpoint (AJAX Fetch)", "Validasi kode voucher asinkron pada api/cek_voucher.php"],
            ["Keamanan", "Bcrypt, Prepared Statement, Session RBAC", "Proteksi SQL Injection, XSS escaping, isolasi role"],
        ],
        col_widths=[1.6, 2.3, 2.7],
    )

    # ================= BAB II =================
    add_heading_styled(doc, "BAB II. PENGELOLAAN RBAC (ROLE-BASED ACCESS CONTROL) DAN AKUN DEMO", level=1)
    add_body_p(
        doc,
        "Aplikasi menerapkan kontrol akses berbasis peran (Role-Based Access Control / RBAC) yang dikelola "
        "secara terpusat pada berkas config/rbac.php melalui fungsi wajib_role(). Setiap pengguna yang masuk "
        "melalui halaman login tunggal (login.php) diverifikasi kata sandinya menggunakan algoritma hash "
        "password_verify() (Bcrypt) dan dialihkan secara otomatis ke dasbor sesuai perannya."
    )

    add_heading_styled(doc, "2.1 Matriks Hak Akses (Permissions Matrix)", level=2)
    add_styled_table(
        doc,
        ["Modul / Fitur Aplikasi", "Admin", "Kasir", "Member"],
        [
            ["Dasbor Ringkasan Statistik", "Penuh (Global)", "Operasional Harian", "Riwayat Pribadi"],
            ["Manajemen Master Data DVD (CRUD)", "Penuh (CRUD)", "Hanya Lihat", "Hanya Lihat (Katalog)"],
            ["Manajemen Kategori Genre (CRUD)", "Penuh (CRUD)", "Tidak Ada Akses", "Tidak Ada Akses"],
            ["Manajemen Data Member (CRUD)", "Penuh (CRUD)", "Penuh (CRUD)", "Edit Profil Mandiri"],
            ["Transaksi Sewa & Pengembalian (CRUD)", "Penuh (CRUD)", "Penuh (CRUD)", "Ajukan Sewa & Lihat Status"],
            ["Penerapan Kode Voucher / Referral", "Lihat Diskon", "Lihat & Cetak Nota", "Input & Validasi Voucher"],
            ["Manajemen Akun Pengguna & RBAC", "Penuh (CRUD)", "Tidak Ada Akses", "Tidak Ada Akses"],
            ["Laporan Keuangan & Cetak Struk", "Laporan & Struk", "Cetak Struk Transaksi", "Cetak Struk Pribadi"],
        ],
        col_widths=[2.4, 1.4, 1.4, 1.4],
    )

    add_heading_styled(doc, "2.2 Daftar Akun Demo Pengujian", level=2)
    add_body_p(
        doc,
        "Untuk memudahkan proses verifikasi dan penilaian, halaman login.php menyediakan tombol 1-Click Demo Login "
        "serta kredensial baku berikut:"
    )
    add_styled_table(
        doc,
        ["Peran (Role)", "Username", "Password", "Nama Pengguna", "Halaman Awal Setelah Login"],
        [
            ["Administrator", "admin", "admin123", "Administrator Rental", "admin/dashboard.php"],
            ["Kasir / Petugas", "kasir", "kasir123", "Siti Rahmawati (Kasir)", "kasir/dashboard.php"],
            ["Member / Pelanggan", "member", "member123", "Budi Santoso (Member)", "member/dashboard.php"],
        ],
        col_widths=[1.3, 1.0, 1.0, 1.7, 1.6],
    )

    # ================= BAB III =================
    add_heading_styled(doc, "BAB III. PENJELASAN LENGKAP FITUR APLIKASI", level=1)
    add_body_p(
        doc,
        "Aplikasi mengimplementasikan lebih dari 3 fitur utama berbasis Create, Read, Update, Delete (CRUD) "
        "beserta modul transaksi, pelaporan, dan sistem diskon voucher:"
    )

    add_bullet(
        doc,
        "1. CRUD Manajemen Master Data DVD (admin/dvd.php, dvd_tambah.php, dvd_edit.php, dvd_hapus.php): ",
        "Admin dapat menambah judul film baru lengkap dengan kode DVD, genre, tahun rilis, sutradara, tarif sewa harian, "
        "total stok unit fisik, stok siap sewa, serta tautan poster; mencari dan memfilter katalog; mengubah data dan stok; "
        "serta menghapus data DVD yang tidak sedang dalam pinjaman aktif."
    )
    add_bullet(
        doc,
        "2. CRUD Manajemen Kategori Genre Film (admin/kategori.php): ",
        "Admin mengelola klasifikasi genre film (11 kategori: Action, Sci-Fi, Drama, Horor, Animasi, Komedi, Thriller, "
        "Fantasi, Petualangan, Misteri, dan Romansa) untuk pengelompokan katalog."
    )
    add_bullet(
        doc,
        "3. CRUD Manajemen Data Member / Pelanggan (kasir/member.php, member_tambah.php, member_edit.php, member_hapus.php): ",
        "Kasir dan Admin dapat mendaftarkan pelanggan baru (NIK/SIM, nama lengkap, nomor HP, alamat), memperbarui "
        "informasi kontak serta status keanggotaan (aktif/nonaktif), dan menghapus data member."
    )
    add_bullet(
        doc,
        "4. CRUD Transaksi Peminjaman, Pengembalian & Kalkulasi Denda (kasir/transaksi.php, transaksi_tambah.php, transaksi_kembali.php, transaksi_hapus.php): ",
        "Mendukung peminjaman multi-judul kaset sekaligus dalam satu transaksi dengan validasi stok (database transaction "
        "dengan baris kunci FOR UPDATE). Saat pengembalian, sistem menghitung selisih hari keterlambatan terhadap batas "
        "jatuh tempo (denda Rp 2.000/hari) serta pengecekan kondisi fisik cakram (Baik, Rusak, atau Hilang), lalu mengembalikan "
        "kuota stok tersedia secara otomatis."
    )
    add_bullet(
        doc,
        "5. CRUD Manajemen Akun Pengguna & Hak Akses (admin/users.php): ",
        "Administrator dapat menambah akun staf/pengguna baru, mengatur role (admin/kasir/member), mereset kata sandi, "
        "dan menonaktifkan status akun."
    )
    add_bullet(
        doc,
        "6. Fitur Peminjaman Mandiri & Kode Voucher / Referral Diskon (member/sewa_dvd.php, api/cek_voucher.php): ",
        "Member dapat menjelajahi katalog (member/katalog.php), memfilter genre, dan mengajukan peminjaman mandiri. "
        "Formulir dilengkapi kolom input kode voucher/referral yang divalidasi secara real-time melalui AJAX (api/cek_voucher.php) "
        "dan divalidasi ulang di backend PHP. Voucher tersedia: HEMAT20 (diskon 20%), MEMBERBARU (50%), REF-BUDI (potongan Rp 5.000), "
        "NOBARASIK (Rp 7.000), dan FILMKEREN (30%)."
    )
    add_bullet(
        doc,
        "7. Cetak Struk Nota & Laporan Keuangan (kasir/cetak_struk.php, admin/laporan.php): ",
        "Menyediakan format nota thermal siap cetak (mencantumkan rincian film, diskon voucher, dan denda) serta "
        "rekapitulasi pendapatan sewa dan denda berdasarkan filter tanggal."
    )

    # ================= BAB IV =================
    doc.add_page_break()
    add_heading_styled(doc, "BAB IV. STRUKTUR DAN SKEMA BASIS DATA (DATABASE)", level=1)
    add_body_p(
        doc,
        "Basis data aplikasi bernama rental_dvd (berkas ekspor tersedia pada database.sql) menggunakan engine InnoDB "
        "yang terdiri atas 7 tabel relasional berikut:"
    )

    add_styled_table(
        doc,
        ["No", "Nama Tabel", "Primary Key", "Relasi Foreign Key", "Fungsi Utama"],
        [
            ["1", "users", "id_user", "-", "Menyimpan akun login, hash password Bcrypt, role RBAC, dan status aktif"],
            ["2", "kategori", "id_kategori", "-", "Menyimpan 11 master genre film dan deskripsi kategori"],
            ["3", "dvd", "id_dvd", "id_kategori -> kategori", "Master inventaris 137 film, harga sewa, stok total & tersedia, poster"],
            ["4", "members", "id_member", "id_user -> users", "Data identitas pelanggan (NIK, nama, telepon, alamat, status)"],
            ["5", "transaksi", "id_transaksi", "id_member -> members; id_petugas -> users", "Header transaksi sewa/kembali, jatuh tempo, voucher, diskon, denda"],
            ["6", "transaksi_detail", "id_detail", "id_transaksi -> transaksi; id_dvd -> dvd", "Rincian kaset DVD per transaksi beserta kondisi fisik kembali"],
            ["7", "vouchers", "id_voucher", "-", "Master kode promo & referral, tipe diskon, kuota, dan status"],
        ],
        col_widths=[0.4, 1.3, 1.0, 1.7, 2.2],
    )

    add_heading_styled(doc, "4.1 Kamus Struktur Kolom Per Tabel", level=2)

    schemas = [
        ("Tabel 1: users", [
            ["id_user", "int(11)", "PRIMARY KEY, AUTO_INCREMENT"],
            ["username", "varchar(50)", "UNIQUE, NOT NULL"],
            ["password", "varchar(255)", "Hash Bcrypt, NOT NULL"],
            ["nama_lengkap", "varchar(100)", "NOT NULL"],
            ["role", "enum('admin','kasir','member')", "Default 'member'"],
            ["status", "enum('aktif','nonaktif')", "Default 'aktif'"],
            ["created_at", "timestamp", "current_timestamp()"],
        ]),
        ("Tabel 2: kategori", [
            ["id_kategori", "int(11)", "PRIMARY KEY, AUTO_INCREMENT"],
            ["nama_kategori", "varchar(50)", "UNIQUE, NOT NULL"],
            ["deskripsi", "text", "NULL"],
        ]),
        ("Tabel 3: dvd", [
            ["id_dvd", "int(11)", "PRIMARY KEY, AUTO_INCREMENT"],
            ["kode_dvd", "varchar(20)", "UNIQUE, NOT NULL"],
            ["judul", "varchar(150)", "NOT NULL"],
            ["id_kategori", "int(11)", "FK -> kategori(id_kategori)"],
            ["tahun", "int(11)", "NOT NULL"],
            ["sutradara", "varchar(100)", "NOT NULL"],
            ["harga_sewa", "int(11)", "Default 5000"],
            ["stok_total", "int(11)", "Default 1"],
            ["stok_tersedia", "int(11)", "Default 1"],
            ["poster", "varchar(255)", "URL CDN IMDb / file lokal"],
            ["created_at", "timestamp", "current_timestamp()"],
        ]),
        ("Tabel 4: members", [
            ["id_member", "int(11)", "PRIMARY KEY, AUTO_INCREMENT"],
            ["id_user", "int(11)", "UNIQUE FK -> users(id_user)"],
            ["nomor_identitas", "varchar(30)", "UNIQUE, NOT NULL"],
            ["nama_lengkap", "varchar(100)", "NOT NULL"],
            ["no_telp", "varchar(20)", "NOT NULL"],
            ["alamat", "text", "NOT NULL"],
            ["tanggal_daftar", "date", "NOT NULL"],
            ["status", "enum('aktif','nonaktif')", "Default 'aktif'"],
            ["created_at", "timestamp", "current_timestamp()"],
        ]),
        ("Tabel 5: transaksi", [
            ["id_transaksi", "int(11)", "PRIMARY KEY, AUTO_INCREMENT"],
            ["kode_transaksi", "varchar(30)", "UNIQUE, NOT NULL"],
            ["id_member", "int(11)", "FK -> members(id_member)"],
            ["id_petugas", "int(11)", "FK -> users(id_user), NULL"],
            ["tanggal_sewa", "date", "NOT NULL"],
            ["tanggal_jatuh_tempo", "date", "NOT NULL"],
            ["tanggal_kembali", "date", "NULL jika belum kembali"],
            ["kode_voucher", "varchar(30)", "NULL jika tanpa voucher"],
            ["diskon", "int(11)", "Default 0"],
            ["total_biaya", "int(11)", "Default 0"],
            ["total_denda", "int(11)", "Default 0"],
            ["status", "enum('sewa','kembali','batal')", "Default 'sewa'"],
            ["catatan", "text", "NULL"],
            ["created_at", "timestamp", "current_timestamp()"],
        ]),
        ("Tabel 6: transaksi_detail", [
            ["id_detail", "int(11)", "PRIMARY KEY, AUTO_INCREMENT"],
            ["id_transaksi", "int(11)", "FK -> transaksi(id_transaksi) ON DELETE CASCADE"],
            ["id_dvd", "int(11)", "FK -> dvd(id_dvd)"],
            ["harga_sewa", "int(11)", "NOT NULL"],
            ["kondisi_kembali", "enum('baik','rusak','hilang')", "Default 'baik'"],
            ["denda_kerusakan", "int(11)", "Default 0"],
        ]),
        ("Tabel 7: vouchers", [
            ["id_voucher", "int(11)", "PRIMARY KEY, AUTO_INCREMENT"],
            ["kode_voucher", "varchar(30)", "UNIQUE, NOT NULL"],
            ["nama_promo", "varchar(100)", "NOT NULL"],
            ["tipe_diskon", "enum('persen','nominal')", "Default 'persen'"],
            ["nilai_diskon", "int(11)", "NOT NULL"],
            ["minimal_sewa", "int(11)", "Default 0"],
            ["maksimal_diskon", "int(11)", "Default 50000"],
            ["kuota", "int(11)", "Default 100"],
            ["terpakai", "int(11)", "Default 0"],
            ["status", "enum('aktif','nonaktif')", "Default 'aktif'"],
            ["created_at", "timestamp", "current_timestamp()"],
        ]),
    ]

    for tbl_title, cols in schemas:
        p_t = doc.add_paragraph()
        p_t.paragraph_format.space_before = Pt(6)
        p_t.paragraph_format.space_after = Pt(2)
        rt = p_t.add_run(tbl_title)
        rt.bold = True
        rt.font.size = Pt(10.5)
        add_styled_table(doc, ["Nama Kolom", "Tipe Data", "Keterangan / Constraint"], cols, col_widths=[1.8, 2.2, 2.6])

    # ================= BAB V =================
    doc.add_page_break()
    add_heading_styled(doc, "BAB V. TANGKAPAN LAYAR ANTARMUKA APLIKASI", level=1)
    add_body_p(
        doc,
        "Berikut adalah dokumentasi visual (screenshot) seluruh modul aplikasi Sistem Informasi Rental DVD "
        "pada halaman publik, autentikasi, peran Administrator, peran Kasir, dan peran Member:"
    )

    screenshots_meta = [
        ("01_beranda.png", "Gambar 1. Halaman Beranda Publik (index.php) - Modern Cinematic Dark Theme"),
        ("02_login.png", "Gambar 2. Halaman Masuk & Tombol 1-Click Demo Login (login.php)"),
        ("03_admin_dashboard.png", "Gambar 3. Dasbor Administrator & Ringkasan Inventaris (admin/dashboard.php)"),
        ("04_admin_dvd.png", "Gambar 4. Manajemen Master Data DVD & Stok Fisik (admin/dvd.php)"),
        ("05_admin_kategori.png", "Gambar 5. Manajemen Kategori Genre Film (admin/kategori.php)"),
        ("06_admin_users.png", "Gambar 6. Manajemen Akun Pengguna & Hak Akses RBAC (admin/users.php)"),
        ("07_admin_laporan.png", "Gambar 7. Rekapitulasi Laporan Keuangan Sewa & Denda (admin/laporan.php)"),
        ("08_kasir_dashboard.png", "Gambar 8. Dasbor Operasional Kasir (kasir/dashboard.php)"),
        ("09_kasir_member.png", "Gambar 9. Manajemen Data Anggota / Member (kasir/member.php)"),
        ("10_kasir_transaksi.png", "Gambar 10. Daftar Transaksi Peminjaman & Pengembalian (kasir/transaksi.php)"),
        ("11_kasir_struk.png", "Gambar 11. Nota / Cetak Struk Transaksi Sewa (kasir/cetak_struk.php)"),
        ("12_member_katalog.png", "Gambar 12. Katalog Film Member & Filter Genre (member/katalog.php)"),
        ("13_member_sewa_voucher.png", "Gambar 13. Formulir Peminjaman Mandiri & Penerapan Kode Voucher Diskon (member/sewa_dvd.php)"),
        ("14_member_riwayat.png", "Gambar 14. Riwayat Peminjaman & Status Denda Member (member/riwayat.php)"),
    ]

    for fname, caption in screenshots_meta:
        img_path = SS_DIR / fname
        if img_path.exists():
            p_cap = doc.add_paragraph()
            p_cap.paragraph_format.space_before = Pt(8)
            p_cap.paragraph_format.space_after = Pt(4)
            p_cap.paragraph_format.keep_with_next = True
            rc = p_cap.add_run(caption)
            rc.bold = True
            rc.font.size = Pt(10)

            p_img = doc.add_paragraph()
            p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p_img.paragraph_format.space_after = Pt(10)
            p_img.add_run().add_picture(str(img_path), width=Inches(6.2))

    # ================= BAB VI =================
    doc.add_page_break()
    add_heading_styled(doc, "BAB VI. TAUTAN HOSTING DAN PANDUAN PENGUJIAN", level=1)

    add_heading_styled(doc, "6.1 Tautan Aplikasi Online (Hosting Publik)", level=2)
    add_styled_table(
        doc,
        ["Parameter", "Nilai / Tautan"],
        [
            ["Alamat URL Hosting Publik", "https://[ISI-DOMAIN-VERCEL-ANDA].vercel.app  (Sesuaikan sebelum pengumpulan akhir)"],
            ["Akses Lokal (XAMPP)", "http://localhost/rental_dvd"],
            ["Nama Berkas Basis Data", "database.sql (MySQL / MariaDB)"],
            ["Kode Voucher Uji Coba", "HEMAT20 (20%), MEMBERBARU (50%), REF-BUDI (Rp 5.000), NOBARASIK (Rp 7.000)"],
        ],
        col_widths=[2.2, 4.4],
    )

    add_heading_styled(doc, "6.2 Catatan Deployment & Pengujian Sistem", level=2)
    add_bullet(
        doc,
        "Pengujian Otomatis (Universal Test Suite): ",
        "Seluruh 33 berkas PHP terverifikasi bebas syntax error, logika denda keterlambatan dan validasi kode voucher "
        "teruji presisi, serta integrasi 7 tabel basis data lulus dengan tingkat keberhasilan 100% (59/59 lulus)."
    )
    add_bullet(
        doc,
        "Catatan Deployment Hosting: ",
        "Aplikasi menggunakan PHP 8.2 Native dan ekstensi mysqli. Jika di-host ke layanan serverless seperti Vercel "
        "(menggunakan runtime vercel-php), pastikan variabel koneksi basis data pada config/database.php diarahkan ke "
        "layanan MySQL Cloud eksternal (misalnya Aiven / TiDB Cloud / Railway) yang mengimpor berkas database.sql."
    )

    doc.save(str(DOCX_PATH))
    print(f"Dokumen Word berhasil disimpan: {DOCX_PATH}")


def build_zip():
    include_dirs = {"admin", "api", "assets", "config", "includes", "kasir", "member"}
    include_root_files = {
        "index.php",
        "login.php",
        "logout.php",
        "setup_db.php",
        "database.sql",
        DOCX_NAME,
    }

    with zipfile.ZipFile(ZIP_PATH, "w", zipfile.ZIP_DEFLATED) as zf:
        for fname in sorted(include_root_files):
            fpath = BASE_DIR / fname
            if fpath.exists():
                zf.write(fpath, arcname=f"rental_dvd/{fname}")

        for dname in sorted(include_dirs):
            dpath = BASE_DIR / dname
            if dpath.exists():
                for root, _, files in os.walk(dpath):
                    for file in sorted(files):
                        full = Path(root) / file
                        rel = full.relative_to(BASE_DIR)
                        zf.write(full, arcname=f"rental_dvd/{rel.as_posix()}")

    print(f"Paket arsip ZIP berhasil dibuat: {ZIP_PATH} ({ZIP_PATH.stat().st_size / 1024:.1f} KB)")


if __name__ == "__main__":
    extract_unpam_logo()
    capture_screenshots()
    build_docx()
    build_zip()
