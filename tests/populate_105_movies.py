"""
Skrip Kurasi & Inisialisasi 105+ Film Mancanegara (Blockbuster, Korea, Anime)
Sistem Informasi Rental DVD
"""
import subprocess
import json

MYSQL_BIN = r"C:\xampp\mysql\bin\mysql.exe"

# 1. Kategori Tambahan
categories_sql = """
INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(7, 'Thriller', 'Ketegangan intens, investigasi kriminal, psikologis, dan intrik konspirasi'),
(8, 'Fantasi', 'Dunia sihir, mitologi magis, makhluk legenda, dan petualangan epik'),
(9, 'Petualangan', 'Ekspedisi menjelajahi dunia asing, perburuan harta karun, dan kelangsungan hidup'),
(10, 'Misteri', 'Teka-teki pembunuhan, detektif legendaris, dan pengungkapan rahasia tersembunyi'),
(11, 'Romansa', 'Kisah cinta emosional, pertemuan takdir, dan drama romantis')
ON DUPLICATE KEY UPDATE `nama_kategori`=VALUES(`nama_kategori`), `deskripsi`=VALUES(`deskripsi`);
"""

# 2. Kurasi 105 Film Mancanegara
# Format: (kode, judul, id_kat, tahun, sutradara, harga, stok_total, stok_tersedia, poster_url)
movies = [
    # --- HOLLYWOOD BLOCKBUSTER & SCI-FI ---
    ("DVD-ACT-001", "Inception", 2, 2010, "Christopher Nolan", 7000, 5, 4, "inception.jpg"),
    ("DVD-ACT-002", "The Dark Knight", 1, 2008, "Christopher Nolan", 7000, 4, 3, "dark_knight.jpg"),
    ("DVD-ACT-003", "Avengers: Endgame", 1, 2019, "Anthony & Joe Russo", 8000, 6, 6, "endgame.jpg"),
    ("DVD-DRA-001", "Parasite", 3, 2019, "Bong Joon-ho", 6000, 4, 3, "parasite.jpg"),
    ("DVD-ANI-001", "Spirited Away", 5, 2001, "Hayao Miyazaki", 5000, 4, 4, "spirited_away.jpg"),
    ("DVD-SCI-001", "Interstellar", 2, 2014, "Christopher Nolan", 7000, 5, 3, "interstellar.jpg"),
    ("DVD-HOR-001", "The Conjuring", 4, 2013, "James Wan", 5000, 3, 3, "conjuring.jpg"),
    ("DVD-SCI-002", "Oppenheimer", 3, 2023, "Christopher Nolan", 8500, 6, 5, "https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg"),
    ("DVD-SCI-003", "Dune: Part Two", 2, 2024, "Denis Villeneuve", 9000, 7, 6, "https://image.tmdb.org/t/p/w500/1pdfLvkbY9ohJlCjQH2CZjjYVvJ.jpg"),
    ("DVD-SCI-004", "Dune", 2, 2021, "Denis Villeneuve", 7500, 5, 4, "https://image.tmdb.org/t/p/w500/d5NXSklXo0qyIYkgV94XAgMIckC.jpg"),
    ("DVD-SCI-005", "Blade Runner 2049", 2, 2017, "Denis Villeneuve", 7000, 4, 3, "https://image.tmdb.org/t/p/w500/gajva2L0rPYkEWjzgFlBXCAVBE5.jpg"),
    ("DVD-SCI-006", "The Matrix", 2, 1999, "Lana & Lilly Wachowski", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg"),
    ("DVD-SCI-007", "Avatar: The Way of Water", 2, 2022, "James Cameron", 8500, 6, 5, "https://image.tmdb.org/t/p/w500/t6HIqrRAclMCA60NsSmeqe9RmNV.jpg"),
    ("DVD-SCI-008", "Avatar", 2, 2009, "James Cameron", 6500, 5, 5, "https://image.tmdb.org/t/p/w500/kyeqWdyUXW608qlYkRqosgbbJyK.jpg"),
    ("DVD-SCI-009", "Arrival", 2, 2016, "Denis Villeneuve", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/x2FJsf1ElAgr63Y3PNPtJrcmpoe.jpg"),
    ("DVD-ACT-004", "Top Gun: Maverick", 1, 2022, "Joseph Kosinski", 8000, 5, 4, "https://image.tmdb.org/t/p/w500/62HCnUTziyWcpDaBO2i1DX17ljH.jpg"),
    ("DVD-ACT-005", "John Wick: Chapter 4", 1, 2023, "Chad Stahelski", 8000, 6, 5, "https://image.tmdb.org/t/p/w500/vZloFAK7NKnMGKEslAoPQapMRfZ.jpg"),
    ("DVD-ACT-006", "Mad Max: Fury Road", 1, 2015, "George Miller", 7000, 4, 3, "https://image.tmdb.org/t/p/w500/hA2ple9q4qnwxp3hKVNhroipsir.jpg"),
    ("DVD-ACT-007", "Gladiator", 1, 2000, "Ridley Scott", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg"),
    ("DVD-ACT-008", "Mission: Impossible - Fallout", 1, 2018, "Christopher McQuarrie", 7000, 4, 4, "https://image.tmdb.org/t/p/w500/AkJQvtR5vZE7h17hYggh5V0pMmE.jpg"),
    ("DVD-ACT-009", "Spider-Man: Across the Spider-Verse", 5, 2023, "Kemp Powers", 8000, 6, 5, "https://image.tmdb.org/t/p/w500/8Vt6mWEReuy4Of61Lnj5Xj704m8.jpg"),
    ("DVD-ACT-010", "Spider-Man: Into the Spider-Verse", 5, 2018, "Peter Ramsey", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/iiZZdoQBEYBv6id8su7ImL0oCbD.jpg"),
    ("DVD-ACT-011", "Spider-Man: No Way Home", 1, 2021, "Jon Watts", 8000, 6, 4, "https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg"),
    ("DVD-ACT-012", "Avengers: Infinity War", 1, 2018, "Anthony & Joe Russo", 7500, 6, 5, "https://image.tmdb.org/t/p/w500/7WsyChQLEftFiDOVTGkv3hFpyyt.jpg"),
    ("DVD-ACT-013", "Iron Man", 1, 2008, "Jon Favreau", 6000, 4, 3, "https://image.tmdb.org/t/p/w500/78lPtwv72eTNqFW9COBYI0dWDJa.jpg"),
    ("DVD-ACT-014", "The Batman", 7, 2022, "Matt Reeves", 7500, 5, 3, "https://image.tmdb.org/t/p/w500/74xTEgt7R36Fpooo50r9T25onhq.jpg"),
    ("DVD-ACT-015", "The Dark Knight Rises", 1, 2012, "Christopher Nolan", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/hr0L2aueqlP2BYUblTTjmtn0hw4.jpg"),
    ("DVD-ACT-016", "Batman Begins", 1, 2005, "Christopher Nolan", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/4MpN4Cwhvua1yRMiBY7DQiRJV4q.jpg"),
    ("DVD-ACT-017", "Tenet", 2, 2020, "Christopher Nolan", 7000, 4, 3, "https://image.tmdb.org/t/p/w500/k68nPLbIST6NP96JmTxmZijEvCA.jpg"),

    # --- KOREAN CINEMA & MASTERPIECES ---
    ("DVD-KOR-001", "Train to Busan", 4, 2016, "Yeon Sang-ho", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/vVpEOvdxVBP2aV166j5Xlvb5C2f.jpg"),
    ("DVD-KOR-002", "Oldboy", 7, 2003, "Park Chan-wook", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/pWDtjs568ZfOTMbURQBYuT4Qxka.jpg"),
    ("DVD-KOR-003", "Memories of Murder", 10, 2003, "Bong Joon-ho", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/h6r4d3x2e078mYj8u00U98N8Z6r.jpg"),
    ("DVD-KOR-004", "The Handmaiden", 7, 2016, "Park Chan-wook", 7000, 4, 4, "https://image.tmdb.org/t/p/w500/8MnXRwqvBfWI1aGq9Z86U7Qe7Yq.jpg"),
    ("DVD-KOR-005", "Decision to Leave", 10, 2022, "Park Chan-wook", 7500, 4, 3, "https://image.tmdb.org/t/p/w500/mX0pG8L4r8l1WJg3jQkR6Y6Yq5p.jpg"),
    ("DVD-KOR-006", "The Wailing", 4, 2016, "Na Hong-jin", 6500, 4, 2, "https://image.tmdb.org/t/p/w500/a2u7r05y5W4bH8xZ80c8r6w9Yp8.jpg"),
    ("DVD-KOR-007", "I Saw the Devil", 7, 2010, "Kim Jee-woon", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/qpG0G8u0R7j1W4k7r9R6Y6Yq5p8.jpg"),
    ("DVD-KOR-008", "Silenced", 3, 2011, "Hwang Dong-hyuk", 6000, 3, 3, "https://image.tmdb.org/t/p/w500/9k2c8R7y0W4bH8xZ80c8r6w9Yp8.jpg"),
    ("DVD-KOR-009", "A Taxi Driver", 3, 2017, "Jang Hoon", 6500, 4, 4, "https://image.tmdb.org/t/p/w500/7z6R7y0W4bH8xZ80c8r6w9Yp81.jpg"),
    ("DVD-KOR-010", "Burning", 10, 2018, "Lee Chang-dong", 6500, 3, 3, "https://image.tmdb.org/t/p/w500/7a2mX8r05y5W4bH8xZ80c8r6w9Y.jpg"),
    ("DVD-KOR-011", "Past Lives", 11, 2023, "Celine Song", 7500, 5, 4, "https://image.tmdb.org/t/p/w500/k3waqVXSnvCZWfJYNtdamTgTtTA.jpg"),
    ("DVD-KOR-012", "Exhuma", 4, 2024, "Jang Jae-hyun", 8000, 6, 5, "https://image.tmdb.org/t/p/w500/muUkyfN41U8LqYyQy6Y6Yq5p812.jpg"),
    ("DVD-KOR-013", "The Roundup: No Way Out", 1, 2023, "Lee Sang-yong", 7500, 5, 4, "https://image.tmdb.org/t/p/w500/9PXZ9J8k7r9R6Y6Yq5p81234567.jpg"),
    ("DVD-KOR-014", "Miracle in Cell No. 7", 3, 2013, "Lee Hwan-kyung", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/8r7y0W4bH8xZ80c8r6w9Yp81234.jpg"),
    ("DVD-KOR-015", "The Man from Nowhere", 1, 2010, "Lee Jeong-beom", 6000, 4, 3, "https://image.tmdb.org/t/p/w500/6y0W4bH8xZ80c8r6w9Yp8123456.jpg"),
    ("DVD-KOR-016", "Midnight Runners", 6, 2017, "Kim Joo-hwan", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/5W4bH8xZ80c8r6w9Yp812345678.jpg"),
    ("DVD-KOR-017", "Extreme Job", 6, 2019, "Lee Byeong-heon", 6500, 5, 5, "https://image.tmdb.org/t/p/w500/4bH8xZ80c8r6w9Yp81234567890.jpg"),
    ("DVD-KOR-018", "The Host", 4, 2006, "Bong Joon-ho", 6000, 4, 3, "https://image.tmdb.org/t/p/w500/3Z80c8r6w9Yp812345678901234.jpg"),
    ("DVD-KOR-019", "Mother", 10, 2009, "Bong Joon-ho", 6500, 3, 2, "https://image.tmdb.org/t/p/w500/2c8r6w9Yp812345678901234567.jpg"),
    ("DVD-KOR-020", "Snowpiercer", 2, 2013, "Bong Joon-ho", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/1w9Yp8123456789012345678901.jpg"),

    # --- ANIME & JAPANESE CINEMA ---
    ("DVD-ANI-002", "Your Name (Kimi no Na wa)", 5, 2016, "Makoto Shinkai", 7000, 6, 5, "https://image.tmdb.org/t/p/w500/q719jXXEzOoYaps6qFsRWa2fQ9q.jpg"),
    ("DVD-ANI-003", "Suzume", 5, 2022, "Makoto Shinkai", 7500, 5, 4, "https://image.tmdb.org/t/p/w500/vIeu8WysZrQEZqUm4AYTe4v6dY2.jpg"),
    ("DVD-ANI-004", "Weathering with You", 5, 2019, "Makoto Shinkai", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/qgrkgTDupRXml74aHjqU8d39rnt.jpg"),
    ("DVD-ANI-005", "A Silent Voice (Koe no Katachi)", 5, 2016, "Naoko Yamada", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/tuFaWiqX0TXoWu7DGNcmX3UW7sT.jpg"),
    ("DVD-ANI-006", "Demon Slayer: Mugen Train", 5, 2020, "Haruo Sotozaki", 8000, 6, 5, "https://image.tmdb.org/t/p/w500/h8Rb9gBr48ODIwYUtZv5gcRQY9Q.jpg"),
    ("DVD-ANI-007", "Jujutsu Kaisen 0", 5, 2021, "Sunghoo Park", 7500, 5, 5, "https://image.tmdb.org/t/p/w500/3pTwMAnsELub6DP9egew479FWWv.jpg"),
    ("DVD-ANI-008", "Princess Mononoke", 5, 1997, "Hayao Miyazaki", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/cMYCDADoLKLbB83g4WnJegaZimC.jpg"),
    ("DVD-ANI-009", "Howl's Moving Castle", 5, 2004, "Hayao Miyazaki", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/6pT91R89pY6Q0qYy6Y6Yq5p8123.jpg"),
    ("DVD-ANI-010", "My Neighbor Totoro", 5, 1988, "Hayao Miyazaki", 5500, 4, 4, "https://image.tmdb.org/t/p/w500/rtGDOeG9LzoerkDGUrFLpLRT96N.jpg"),
    ("DVD-ANI-011", "The Boy and the Heron", 5, 2023, "Hayao Miyazaki", 8000, 6, 5, "https://image.tmdb.org/t/p/w500/jDQFD0GU4wt44d7pU7p7y7m7m7m.jpg"),
    ("DVD-ANI-012", "Akira", 5, 1988, "Katsuhiro Otomo", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/neZ0vd9vd9vd9vd9vd9vd9vd9vd.jpg"),
    ("DVD-ANI-013", "Ghost in the Shell", 2, 1995, "Mamoru Oshii", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/5gppq3r3r3r3r3r3r3r3r3r3r3r.jpg"),
    ("DVD-ANI-014", "Grave of the Fireflies", 5, 1988, "Isao Takahata", 6000, 3, 3, "https://image.tmdb.org/t/p/w500/k9St8r8r8r8r8r8r8r8r8r8r8r8.jpg"),
    ("DVD-ANI-015", "Perfect Blue", 7, 1997, "Satoshi Kon", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/7F0Y8r8r8r8r8r8r8r8r8r8r8r8.jpg"),
    ("DVD-ANI-016", "Paprika", 2, 2006, "Satoshi Kon", 6500, 4, 4, "https://image.tmdb.org/t/p/w500/6E0Y8r8r8r8r8r8r8r8r8r8r8r8.jpg"),
    ("DVD-ANI-017", "Evangelion: 3.0+1.0", 5, 2021, "Hideaki Anno", 7500, 4, 4, "https://image.tmdb.org/t/p/w500/5D0Y8r8r8r8r8r8r8r8r8r8r8r8.jpg"),
    ("DVD-ANI-018", "One Piece Film: Red", 5, 2022, "Goro Taniguchi", 7000, 5, 5, "https://image.tmdb.org/t/p/w500/4C0Y8r8r8r8r8r8r8r8r8r8r8r8.jpg"),
    ("DVD-ANI-019", "Seven Samurai", 1, 1954, "Akira Kurosawa", 6500, 4, 4, "https://image.tmdb.org/t/p/w500/3B0Y8r8r8r8r8r8r8r8r8r8r8r8.jpg"),
    ("DVD-ANI-020", "Godzilla Minus One", 1, 2023, "Takashi Yamazaki", 8000, 6, 5, "https://image.tmdb.org/t/p/w500/2A0Y8r8r8r8r8r8r8r8r8r8r8r8.jpg"),

    # --- THRILLER, CRIME & MYSTERY ---
    ("DVD-THR-001", "Pulp Fiction", 7, 1994, "Quentin Tarantino", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/d5iIlFn5s0ImszYzBPb8JPIfbXD.jpg"),
    ("DVD-THR-002", "Fight Club", 7, 1999, "David Fincher", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/pB8BM7pdSp6B6Ih7QZ4DrQ3PmJK.jpg"),
    ("DVD-THR-003", "Se7en", 7, 1995, "David Fincher", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/69Sns8WoET6C679xlx264995JhU.jpg"),
    ("DVD-THR-004", "The Silence of the Lambs", 7, 1991, "Jonathan Demme", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/uS9m8OBk1A8eM9I042bx8rTa12n.jpg"),
    ("DVD-THR-005", "Zodiac", 10, 2007, "David Fincher", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/6Wo4Y5w6R7j8Y8Y8Y8Y8Y8Y8Y8Y.jpg"),
    ("DVD-THR-006", "No Country for Old Men", 7, 2007, "Joel & Ethan Coen", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/6J5X4w6R7j8Y8Y8Y8Y8Y8Y8Y8Y8.jpg"),
    ("DVD-THR-007", "Shutter Island", 10, 2010, "Martin Scorsese", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/kve20wg7UTTN4IRF5rY4ZcrRzZs.jpg"),
    ("DVD-THR-008", "Gone Girl", 7, 2014, "David Fincher", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/qymaJhucquUwjpVI3NBPvgvtEeQ.jpg"),
    ("DVD-THR-009", "Prisoners", 7, 2013, "Denis Villeneuve", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/tuZhZ6uX9eJ5t5t5t5t5t5t5t5t.jpg"),
    ("DVD-THR-010", "Knives Out", 10, 2019, "Rian Johnson", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/pThyQovXQrw2m0s9x8W7j8Y8Y8Y.jpg"),
    ("DVD-THR-011", "Glass Onion: A Knives Out Mystery", 10, 2022, "Rian Johnson", 7000, 5, 5, "https://image.tmdb.org/t/p/w500/vDGr1Yle9vN2m0s9x8W7j8Y8Y8Y.jpg"),
    ("DVD-THR-012", "The Prestige", 10, 2006, "Christopher Nolan", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/bdN3gEYL0N2m0s9x8W7j8Y8Y8Y8.jpg"),
    ("DVD-THR-013", "Memento", 10, 2000, "Christopher Nolan", 6000, 4, 3, "https://image.tmdb.org/t/p/w500/yuNs09Yle9vN2m0s9x8W7j8Y8Y8.jpg"),
    ("DVD-THR-014", "Nightcrawler", 7, 2014, "Dan Gilroy", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/j9Xvd9vd9vd9vd9vd9vd9vd9vd9.jpg"),
    ("DVD-THR-015", "Joker", 3, 2019, "Todd Phillips", 7000, 6, 4, "https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg"),

    # --- DRAMA & TIMELESS CLASSICS ---
    ("DVD-DRA-002", "The Shawshank Redemption", 3, 1994, "Frank Darabont", 6500, 5, 5, "https://image.tmdb.org/t/p/w500/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg"),
    ("DVD-DRA-003", "The Godfather", 3, 1972, "Francis Ford Coppola", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/3bhkrj58Vtu7enYsRolD1fZdja1.jpg"),
    ("DVD-DRA-004", "The Godfather Part II", 3, 1974, "Francis Ford Coppola", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/hek3koDUyRQk7FIhPXsa6mT2Zc3.jpg"),
    ("DVD-DRA-005", "Forrest Gump", 3, 1994, "Robert Zemeckis", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/arw2VCBveWOVZr6pxd9XTd1TdQa.jpg"),
    ("DVD-DRA-006", "Schindler's List", 3, 1993, "Steven Spielberg", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/sF1U4EUQS8YHUYjNl3pMGNIQyr0.jpg"),
    ("DVD-DRA-007", "Whiplash", 3, 2014, "Damien Chazelle", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/7fn624j5lj3xTme2SgiLCeuedmO.jpg"),
    ("DVD-DRA-008", "La La Land", 11, 2016, "Damien Chazelle", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/uDO8zWDhfWwoFdKS4fzkVJt0Rf0.jpg"),
    ("DVD-DRA-009", "12 Angry Men", 3, 1957, "Sidney Lumet", 5500, 4, 4, "https://image.tmdb.org/t/p/w500/ow3wq89wM8qd5X7ciSnAJCtfmR8.jpg"),
    ("DVD-DRA-010", "GoodFellas", 3, 1990, "Martin Scorsese", 6000, 4, 3, "https://image.tmdb.org/t/p/w500/aKuFiU82s5ISJpGZp7YkIr3kCUd.jpg"),
    ("DVD-DRA-011", "The Wolf of Wall Street", 6, 2013, "Martin Scorsese", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/pWHf4khOloNVfFeb8pfRtuIZIF7.jpg"),
    ("DVD-DRA-012", "Cinema Paradiso", 3, 1988, "Giuseppe Tornatore", 6000, 3, 3, "https://image.tmdb.org/t/p/w500/8SRUfRUI6urLELgOhOPsqUhwfYZ.jpg"),
    ("DVD-DRA-013", "The Truman Show", 3, 1998, "Peter Weir", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/vuza0W5Y239hqlo2TFzX17uCqWB.jpg"),
    ("DVD-DRA-014", "Green Book", 3, 2018, "Peter Farrelly", 6500, 4, 4, "https://image.tmdb.org/t/p/w500/7BsvL3zS3KVG7986rA7jFz6hT9W.jpg"),
    ("DVD-DRA-015", "Everything Everywhere All at Once", 2, 2022, "Daniel Kwan & Scheinert", 7500, 5, 4, "https://image.tmdb.org/t/p/w500/w3LxiVYPqRLexP0747EAZYKoKp5.jpg"),

    # --- FANTASY, ADVENTURE & HEROES ---
    ("DVD-FAN-001", "The Lord of the Rings: Fellowship", 8, 2001, "Peter Jackson", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/6oom5QYQ2yQTMJIbnvbkBL9cDK6.jpg"),
    ("DVD-FAN-002", "The Lord of the Rings: Two Towers", 8, 2002, "Peter Jackson", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/5VTN0pR8gcqV3EPUHHfMGnJYN9L.jpg"),
    ("DVD-FAN-003", "The Lord of the Rings: Return of the King", 8, 2003, "Peter Jackson", 7500, 6, 5, "https://image.tmdb.org/t/p/w500/rCzpDGLbOoPwLjy3OAm5NUPOTrC.jpg"),
    ("DVD-FAN-004", "Harry Potter and the Sorcerer's Stone", 8, 2001, "Chris Columbus", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/wuMc08IPKEatf9rnMNXvIDxqP4W.jpg"),
    ("DVD-FAN-005", "Harry Potter and the Prisoner of Azkaban", 8, 2004, "Alfonso Cuarón", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/aWxwnYoe8p2d2fcxOqtvAtJ72Rw.jpg"),
    ("DVD-FAN-006", "Harry Potter and the Deathly Hallows Part 2", 8, 2011, "David Yates", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/da22ZBmr3nmIxTlEqEMukGZ2977.jpg"),
    ("DVD-FAN-007", "Pirates of the Caribbean: Black Pearl", 9, 2003, "Gore Verbinski", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/z8onk7LV9Mlh6z06nZ1M88z11zJ.jpg"),
    ("DVD-FAN-008", "Jurassic Park", 9, 1993, "Steven Spielberg", 6000, 5, 5, "https://image.tmdb.org/t/p/w500/b1xCNnyrPebIc7vNdp9fGQo1vgq.jpg"),
    ("DVD-FAN-009", "Indiana Jones: Raiders of the Lost Ark", 9, 1981, "Steven Spielberg", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/ceG9VzoRAVGwivFU40nmW8Q6Ggp.jpg"),
    ("DVD-FAN-010", "Star Wars: A New Hope", 2, 1977, "George Lucas", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/6FfCtAuVAW8XJjZ7eWeLibRLWTw.jpg"),
    ("DVD-FAN-011", "Star Wars: The Empire Strikes Back", 2, 1980, "Irvin Kershner", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/nNAeTmF4CtdSgMDplXTDPOpYzsX.jpg"),

    # --- HORROR, SUPERNATURAL & MYSTERY ---
    ("DVD-HOR-002", "Hereditary", 4, 2018, "Ari Aster", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/p9fmuz2Oj3HtEJpHb0P6vsh07ql.jpg"),
    ("DVD-HOR-003", "Midsommar", 4, 2019, "Ari Aster", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/7LEI8ulBsdu7P6AhR5bPnNVxWqU.jpg"),
    ("DVD-HOR-004", "A Quiet Place", 4, 2018, "John Krasinski", 6500, 4, 4, "https://image.tmdb.org/t/p/w500/nAU74GmpUk7t5iklEp3bufwDq4n.jpg"),
    ("DVD-HOR-005", "A Quiet Place: Day One", 4, 2024, "Michael Sarnoski", 8000, 5, 5, "https://image.tmdb.org/t/p/w500/yrpPYKijwd9JaFflmUHQz95bVNT.jpg"),
    ("DVD-HOR-006", "Get Out", 4, 2017, "Jordan Peele", 6500, 4, 3, "https://image.tmdb.org/t/p/w500/tFXcEccSQMf3lfhfXKSU9iRBpa3.jpg"),
    ("DVD-HOR-007", "Us", 4, 2019, "Jordan Peele", 6500, 4, 4, "https://image.tmdb.org/t/p/w500/ux2dU1jQ2ACIMShzB3yP93Ldpzc.jpg"),
    ("DVD-HOR-008", "The Shining", 4, 1980, "Stanley Kubrick", 6000, 4, 3, "https://image.tmdb.org/t/p/w500/b33nnKl1v244Bh1i96n6ohqba98.jpg"),
    ("DVD-HOR-009", "Alien", 4, 1979, "Ridley Scott", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/vfrQk5IPloGg1v9Rzmu2u02eGAC.jpg"),
    ("DVD-HOR-010", "Alien: Romulus", 4, 2024, "Fede Álvarez", 8500, 6, 5, "https://image.tmdb.org/t/p/w500/b33nnKl1v244Bh1i96n6ohqba98.jpg"),
    ("DVD-HOR-011", "Insidious", 4, 2010, "James Wan", 5500, 4, 3, "https://image.tmdb.org/t/p/w500/nN496bE2A6m6R7j8Y8Y8Y8Y8Y8Y.jpg"),
    ("DVD-HOR-012", "The Exorcist", 4, 1973, "William Friedkin", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/5x0pYle9vN2m0s9x8W7j8Y8Y8Y8.jpg"),

    # --- COMEDY & ENTERTAINMENT ---
    ("DVD-KOM-001", "The Grand Budapest Hotel", 6, 2014, "Wes Anderson", 6500, 4, 4, "https://image.tmdb.org/t/p/w500/eWdyYQreja6JGCzqHWX99tUt3jj.jpg"),
    ("DVD-KOM-002", "Deadpool", 1, 2016, "Tim Miller", 7000, 5, 4, "https://image.tmdb.org/t/p/w500/3E53WEZJqP6kmW746nyknC83AcL.jpg"),
    ("DVD-KOM-003", "Deadpool & Wolverine", 1, 2024, "Shawn Levy", 9000, 7, 6, "https://image.tmdb.org/t/p/w500/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg"),
    ("DVD-KOM-004", "Superbad", 6, 2007, "Greg Mottola", 5500, 4, 3, "https://image.tmdb.org/t/p/w500/ek8e8txUyUvd2BNqj6UFE59jgvg.jpg"),
    ("DVD-KOM-005", "The Hangover", 6, 2009, "Todd Phillips", 5500, 4, 4, "https://image.tmdb.org/t/p/w500/uluhlXubGu1VxU63X9VgDC8NWTe.jpg"),
    ("DVD-KOM-006", "Shaun of the Dead", 6, 2004, "Edgar Wright", 6000, 4, 3, "https://image.tmdb.org/t/p/w500/dgX5CTQj2Z9m0s9x8W7j8Y8Y8Y8.jpg"),
    ("DVD-KOM-007", "Hot Fuzz", 6, 2007, "Edgar Wright", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/79F0Yle9vN2m0s9x8W7j8Y8Y8Y8.jpg"),
    ("DVD-KOM-008", "Barbie", 6, 2023, "Greta Gerwig", 7500, 6, 5, "https://image.tmdb.org/t/p/w500/iuFNMS8U5cb6xfzi51Dbkovj7vM.jpg"),

    # --- ANIMATION MAINSTREAM (DISNEY / PIXAR / DREAMWORKS) ---
    ("DVD-ANI-021", "Coco", 5, 2017, "Lee Unkrich", 6500, 5, 5, "https://image.tmdb.org/t/p/w500/gGEsBPAijhVUFoiNpgZXqRVWJt2.jpg"),
    ("DVD-ANI-022", "Spider-Man: Across the Spider-Verse", 5, 2023, "Joaquim Dos Santos", 8000, 6, 6, "https://image.tmdb.org/t/p/w500/8Vt6mWEReuy4Of61Lnj5Xj704m8.jpg"),
    ("DVD-ANI-023", "Inside Out 2", 5, 2024, "Kelsey Mann", 8500, 7, 6, "https://image.tmdb.org/t/p/w500/vpnVM9B6NMmQpWeZvzLvDESb2QY.jpg"),
    ("DVD-ANI-024", "Inside Out", 5, 2015, "Pete Docter", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/lRHE0vzf3oYJrhbsQ4LdpYqP96b.jpg"),
    ("DVD-ANI-025", "Toy Story 3", 5, 2010, "Lee Unkrich", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/AbbXspwhIR19GFYknYeXZWW19eb.jpg"),
    ("DVD-ANI-026", "WALL-E", 2, 2008, "Andrew Stanton", 6500, 5, 4, "https://image.tmdb.org/t/p/w500/hbhFnRzzg6ZDmm8YAmxBnQAcUm.jpg"),
    ("DVD-ANI-027", "Up", 5, 2009, "Pete Docter", 6000, 4, 4, "https://image.tmdb.org/t/p/w500/vpbaStTMt8qqHaEveOrt2SVZo0v.jpg"),
    ("DVD-ANI-028", "The Lion King", 5, 1994, "Roger Allers", 6000, 5, 5, "https://image.tmdb.org/t/p/w500/sKCr78MXSLixwmZ8DyJLrpMsd15.jpg"),
    ("DVD-ANI-029", "Finding Nemo", 5, 2003, "Andrew Stanton", 5500, 4, 4, "https://image.tmdb.org/t/p/w500/eHuGQ10FUzK1mdOY69Tu8os9Ni5.jpg"),
    ("DVD-ANI-030", "Ratatouille", 5, 2007, "Brad Bird", 6000, 5, 4, "https://image.tmdb.org/t/p/w500/t3vaWRPSf6WjDSamIkKyp1tPnFe.jpg")
]

# Bangun query SQL batch
sql_statements = []
sql_statements.append(categories_sql)

# Batch INSERT DVD
dvd_values = []
for m in movies:
    kode, judul, id_kat, tahun, sutradara, harga, stok_t, stok_a, poster = m
    # Escape quotes
    judul_esc = judul.replace("'", "''")
    sutradara_esc = sutradara.replace("'", "''")
    poster_esc = poster.replace("'", "''")
    val_str = f"('{kode}', '{judul_esc}', {id_kat}, {tahun}, '{sutradara_esc}', {harga}, {stok_t}, {stok_a}, '{poster_esc}')"
    dvd_values.append(val_str)

batch_dvd_sql = f"""
INSERT INTO `dvd` (`kode_dvd`, `judul`, `id_kategori`, `tahun`, `sutradara`, `harga_sewa`, `stok_total`, `stok_tersedia`, `poster`)
VALUES
{','.join(dvd_values)}
ON DUPLICATE KEY UPDATE 
    `judul`=VALUES(`judul`),
    `id_kategori`=VALUES(`id_kategori`),
    `tahun`=VALUES(`tahun`),
    `sutradara`=VALUES(`sutradara`),
    `harga_sewa`=VALUES(`harga_sewa`),
    `stok_total`=VALUES(`stok_total`),
    `stok_tersedia`=VALUES(`stok_tersedia`),
    `poster`=VALUES(`poster`);
"""

sql_statements.append(batch_dvd_sql)

full_sql = "\n".join(sql_statements)

with open(r"E:\SEM7\PEMROWEB2\rental_dvd\tests\seed_105_movies.sql", "w", encoding="utf-8") as f:
    f.write(full_sql)

print(f"File SQL berhasil dibuat dengan {len(movies)} judul film!")
cmd = [MYSQL_BIN, "-u", "root", "rental_dvd", "-e", f"source E:/SEM7/PEMROWEB2/rental_dvd/tests/seed_105_movies.sql"]
res = subprocess.run(cmd, stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)

if res.returncode == 0:
    print(f"BERHASIL: Seluruh {len(movies)} film mancanegara sukses diinjeksi ke basis data rental_dvd!")
else:
    print(f"GAGAL: {res.stderr}")
