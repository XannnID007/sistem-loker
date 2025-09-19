# PENJELASAN SIMPEL ALGORITMA CONTENT-BASED FILTERING

## 1. APA ITU CONTENT-BASED FILTERING?

Bayangkan Anda sedang mencari pekerjaan di website. Algoritma ini seperti **asisten pribadi** yang akan:
1. Melihat profil Anda (skills, pendidikan, pengalaman)
2. Membandingkannya dengan setiap lowongan pekerjaan
3. Memberikan skor "seberapa cocok" Anda dengan pekerjaan tersebut
4. Menampilkan pekerjaan yang paling cocok di urutan teratas

## 2. BAGAIMANA CARA KERJANYA?

### Konsep Dasar
Algoritma ini bekerja seperti **mencocokkan puzzle**:
- **Puzzle 1**: Profil Anda (skills, pendidikan, pengalaman, lokasi)
- **Puzzle 2**: Kebutuhan pekerjaan (skills yang dibutuhkan, pendidikan yang diminta, dll)
- **Hasil**: Semakin banyak potongan yang cocok, semakin tinggi skornya!

## 3. 5 FAKTOR PENILAIAN

Algoritma menilai kecocokan berdasarkan 5 hal:

### 3.1 SKILLS MATCHING (35% - Paling Penting!)
**Apa yang dicek:** Apakah skills Anda cocok dengan yang dibutuhkan?

**Contoh:**
- Anda punya skills: PHP, Laravel, MySQL
- Pekerjaan butuh: PHP, Laravel, MySQL, JavaScript
- Yang cocok: PHP, Laravel, MySQL (3 dari 4)
- Skor: 75% (3/4 × 100%)

**Rumus Sederhana:**
```
Skor Skills = (Jumlah skills yang cocok / Jumlah skills yang dibutuhkan) × 100%
```

### 3.2 PENDIDIKAN (25% - Sangat Penting!)
**Apa yang dicek:** Apakah pendidikan Anda memenuhi syarat?

**Contoh:**
- Anda: S1 Teknik Informatika
- Pekerjaan butuh: S1
- Hasil: Cocok! Skor = 100%

**Tingkat Pendidikan (dari rendah ke tinggi):**
1. SMA/SMK
2. D1, D2, D3, D4
3. S1, S2, S3

**Aturan:**
- Jika pendidikan Anda **sama atau lebih tinggi** = Skor tinggi
- Jika pendidikan Anda **lebih rendah** = Skor rendah

### 3.3 PENGALAMAN KERJA (20% - Penting!)
**Apa yang dicek:** Apakah pengalaman Anda relevan dengan pekerjaan?

**Contoh:**
- Anda: "2 tahun sebagai web developer"
- Pekerjaan: "Backend Developer"
- Kata kunci yang cocok: "developer"
- Skor: Tinggi karena ada kata "developer"

**Cara Hitung:**
- Ada pengalaman = +40%
- Ada kata kunci relevan = +15% per kata
- Pengalaman spesifik dengan jenis pekerjaan = +25%

### 3.4 KESAMAAN TEKS (10% - Pendukung!)
**Apa yang dicek:** Apakah ada kata-kata yang sama antara profil Anda dan deskripsi pekerjaan?

**Contoh:**
- Profil Anda: "Saya seorang developer dengan pengalaman PHP"
- Deskripsi pekerjaan: "Kami mencari developer yang mahir PHP"
- Kata yang sama: "developer", "PHP"
- Skor: Tinggi karena banyak kata yang sama

**Rumus:**
```
Skor Teks = (Jumlah kata yang sama / Total kata unik) × 100%
```

### 3.5 LOKASI (10% - Pendukung!)
**Apa yang dicek:** Apakah lokasi Anda dekat dengan lokasi pekerjaan?

**Contoh:**
- Anda: Jakarta Selatan
- Pekerjaan: Jakarta
- Hasil: Cocok! Skor = 80% (karena sama kota)

**Aturan:**
- Lokasi sama persis = 100%
- Kota sama = 80%
- Satu di Jakarta = 60%
- Lokasi berbeda = 30%

## 4. CARA MENGHITUNG SKOR TOTAL

### Langkah 1: Hitung Skor untuk Setiap Faktor
```
Skills: 75%
Pendidikan: 100%
Pengalaman: 80%
Teks: 60%
Lokasi: 80%
```

### Langkah 2: Hitung Rata-rata
```
Skor Total = (75 + 100 + 80 + 60 + 80) ÷ 5 = 79%
```

### Langkah 3: Bonus Khusus
Jika pekerjaan ramah disabilitas dan Anda memiliki disabilitas:
```
Skor Final = 79% + 5% = 84%
```

## 5. CONTOH PERHITUNGAN LENGKAP

### Profil Anda:
- **Skills:** PHP, Laravel, MySQL, JavaScript
- **Pendidikan:** S1 Teknik Informatika
- **Pengalaman:** 2 tahun web developer
- **Lokasi:** Jakarta Selatan
- **Disabilitas:** Ya

### Lowongan Pekerjaan:
- **Judul:** Backend Developer
- **Skills dibutuhkan:** PHP, Laravel, MySQL, API
- **Pendidikan:** S1
- **Lokasi:** Jakarta
- **Ramah disabilitas:** Ya

### Perhitungan:

**1. Skills Matching:**
- Skills Anda: PHP, Laravel, MySQL, JavaScript
- Skills dibutuhkan: PHP, Laravel, MySQL, API
- Yang cocok: PHP, Laravel, MySQL (3 dari 4)
- Skor: 75%

**2. Pendidikan:**
- Anda: S1
- Dibutuhkan: S1
- Skor: 100%

**3. Pengalaman:**
- Base score: 40%
- Kata "developer" cocok: +15%
- Pengalaman web developer cocok dengan backend: +25%
- Skor: 80%

**4. Kesamaan Teks:**
- Kata yang sama: "developer", "PHP", "Laravel", "MySQL"
- Skor: 60%

**5. Lokasi:**
- Anda: Jakarta Selatan
- Pekerjaan: Jakarta
- Skor: 80%

**Skor Total:**
```
(75 + 100 + 80 + 60 + 80) ÷ 5 = 79%
```

**Skor Final dengan Bonus:**
```
79% + 5% = 84%
```

## 6. BAGAIMANA REKOMENDASI DITAMPILKAN?

### Langkah 1: Filter
Hanya pekerjaan dengan skor > 30% yang ditampilkan

### Langkah 2: Urutkan
Pekerjaan diurutkan dari skor tertinggi ke terendah

### Langkah 3: Ambil 10 Terbaik
Hanya 10 pekerjaan dengan skor tertinggi yang ditampilkan

## 7. MENGAPA ALGORITMA INI BAGUS?

### 7.1 Keunggulan:
1. **Personal:** Disesuaikan dengan profil Anda
2. **Transparan:** Anda bisa lihat mengapa pekerjaan direkomendasikan
3. **Adil:** Memberikan bonus untuk fitur ramah disabilitas
4. **Realistis:** Menggunakan variasi untuk simulasi realitas
5. **Lengkap:** Mempertimbangkan banyak faktor

### 7.2 Contoh Tampilan di Dashboard:
```
🎯 Skills yang cocok: PHP, Laravel, MySQL
✅ Pendidikan yang sesuai
♿ Fitur ramah disabilitas tersedia
💰 Gaji: Rp 5.000.000 - 8.000.000
⏰ Jenis pekerjaan: Full Time
```

## 8. TIPS UNTUK MENDAPATKAN REKOMENDASI BAIK

### 8.1 Lengkapi Profil:
- Isi semua skills yang Anda miliki
- Tulis pengalaman kerja dengan detail
- Pastikan alamat lengkap dan benar

### 8.2 Gunakan Kata Kunci yang Relevan:
- Jika Anda developer, tulis "developer" di pengalaman
- Jika Anda designer, tulis "design" di skills
- Gunakan istilah yang umum digunakan di industri

### 8.3 Update Profil Berkala:
- Tambahkan skills baru yang Anda pelajari
- Update pengalaman kerja terbaru
- Perbarui informasi pendidikan jika ada

## 9. KESIMPULAN

Algoritma Content-Based Filtering bekerja seperti **asisten pribadi** yang:
1. **Menganalisis** profil Anda
2. **Membandingkan** dengan setiap lowongan pekerjaan
3. **Memberikan skor** berdasarkan 5 faktor penting
4. **Menampilkan** pekerjaan yang paling cocok

Semakin lengkap dan akurat profil Anda, semakin baik rekomendasi yang Anda dapatkan!

---

*Penjelasan ini dibuat untuk memudahkan pemahaman tentang cara kerja algoritma Content-Based Filtering dalam sistem rekomendasi pekerjaan.*
