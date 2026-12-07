"""
Sinkronisasi Poster Resmi IMDb / Amazon CDN untuk 137 Film
Sistem Informasi Rental DVD
"""
import os
import urllib.request
import urllib.parse
import json
import subprocess
import time
import re

MYSQL_BIN = r"C:\xampp\mysql\bin\mysql.exe"
API_KEY = os.environ.get("OMDB_API_KEY", "")

# Ambil seluruh daftar film dari MySQL
cmd = [MYSQL_BIN, "-u", "root", "rental_dvd", "-e", "SELECT id_dvd, judul, tahun FROM dvd ORDER BY id_dvd ASC;"]
res = subprocess.run(cmd, stdout=subprocess.PIPE, text=True, check=True)
lines = res.stdout.strip().split("\n")[1:]

updated = 0
failed = 0

print(f"Memulai sinkronisasi poster resmi untuk {len(lines)} judul film...\n")

for line in lines:
    parts = line.split("\t")
    if len(parts) >= 3:
        id_dvd = parts[0]
        judul = parts[1]
        tahun = parts[2]

        # Bersihkan judul dari tanda kurung
        search_title = re.sub(r"\(.*?\)", "", judul).strip()
        # Bersihkan subtitle setelah titik dua jika terlalu panjang
        clean_query = urllib.parse.quote(search_title)

        url = f"http://www.omdbapi.com/?t={clean_query}&apikey={API_KEY}"
        
        poster_url = None
        try:
            req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
            with urllib.request.urlopen(req, timeout=5) as response:
                data = json.loads(response.read().decode())
                if data.get("Response") == "True" and data.get("Poster") and data.get("Poster") != "N/A":
                    poster_url = data["Poster"]
        except Exception as e:
            pass

        # Fallback coba dengan judul asli jika pembersihan gagal
        if not poster_url and search_title != judul:
            try:
                clean_raw = urllib.parse.quote(judul)
                url_raw = f"http://www.omdbapi.com/?t={clean_raw}&apikey={API_KEY}"
                req = urllib.request.Request(url_raw, headers={"User-Agent": "Mozilla/5.0"})
                with urllib.request.urlopen(req, timeout=5) as response:
                    data = json.loads(response.read().decode())
                    if data.get("Response") == "True" and data.get("Poster") and data.get("Poster") != "N/A":
                        poster_url = data["Poster"]
            except Exception:
                pass

        if poster_url:
            # Update MySQL
            poster_esc = poster_url.replace("'", "''")
            update_sql = f"UPDATE dvd SET poster = '{poster_esc}' WHERE id_dvd = {id_dvd};"
            subprocess.run([MYSQL_BIN, "-u", "root", "rental_dvd", "-e", update_sql], check=True)
            print(f"[OK] {id_dvd}. {judul} -> DITEMUKAN POSTER RESMI")
            updated += 1
        else:
            print(f"[LEWAT] {id_dvd}. {judul} -> Tidak ditemukan di OMDB")
            failed += 1

        # Delay kecil untuk kesopanan API
        time.sleep(0.08)

print("\n" + "="*50)
print(f"SELESAI: {updated} film berhasil diperbarui dengan poster resmi IMDb. ({failed} terlewat)")
print("="*50)
