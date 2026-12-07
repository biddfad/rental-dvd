"""
Pass Kedua: Sinkronisasi 26 Judul dengan Judul Kanonik
Sistem Informasi Rental DVD
"""
import os
import urllib.request
import urllib.parse
import json
import subprocess
import time

MYSQL_BIN = r"C:\xampp\mysql\bin\mysql.exe"
API_KEY = os.environ.get("OMDB_API_KEY", "")

canonical_names = {
    54: "Demon Slayer: Kimetsu no Yaiba - The Movie: Mugen Train",
    98: "The Lord of the Rings: The Fellowship of the Ring",
    99: "The Lord of the Rings: The Two Towers",
    104: "Pirates of the Caribbean: The Curse of the Black Pearl",
    106: "Raiders of the Lost Ark",
    116: "Alien",
    117: "Alien: Romulus",
    118: "Insidious",
    119: "The Exorcist",
    120: "The Grand Budapest Hotel",
    121: "Deadpool",
    122: "Deadpool & Wolverine",
    123: "Superbad",
    124: "The Hangover",
    125: "Shaun of the Dead",
    126: "Hot Fuzz",
    127: "Barbie",
    128: "Coco",
    129: "Spider-Man: Across the Spider-Verse",
    130: "Inside Out 2",
    131: "Inside Out",
    132: "Toy Story 3",
    133: "WALL-E",
    134: "Up",
    135: "The Lion King",
    136: "Finding Nemo",
    137: "Ratatouille"
}

for id_dvd, search_title in canonical_names.items():
    clean_query = urllib.parse.quote(search_title)
    url = f"http://www.omdbapi.com/?t={clean_query}&apikey={API_KEY}"
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
        with urllib.request.urlopen(req, timeout=5) as response:
            data = json.loads(response.read().decode())
            if data.get("Response") == "True" and data.get("Poster") and data.get("Poster") != "N/A":
                poster_url = data["Poster"]
                poster_esc = poster_url.replace("'", "''")
                update_sql = f"UPDATE dvd SET poster = '{poster_esc}' WHERE id_dvd = {id_dvd};"
                subprocess.run([MYSQL_BIN, "-u", "root", "rental_dvd", "-e", update_sql], check=True)
                print(f"[OK] {id_dvd}. {search_title} -> {poster_url[:60]}...")
            else:
                print(f"[GAGAL] {id_dvd}. {search_title}")
    except Exception as e:
        print(f"[ERROR] {id_dvd}. {e}")
    time.sleep(0.08)

print("Selesai pass kedua!")
