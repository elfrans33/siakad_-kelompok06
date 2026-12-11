# Validasi lanjutan statistik SiAkad

> **Riwayat pengujian sebelum perubahan data.** Angka di bawah adalah hasil pada kondisi sebelumnya, bukan snapshot akhir. Hasil SQL terbaru dan perubahan data dicatat di [PENGUJIAN.md](PENGUJIAN.md).


**Mini Project Basis Data Lanjut — Kelompok 06**  
**Branch:** `fitur/statistik`  
**Penanggung jawab modul:** Nilam (`nilamsekar`)  
**Pelaksanaan pengujian:** bukti eksekusi yang dikirim Elfrans; peninjauan oleh Nilam belum dikonfirmasi.  
**Tanggal pengujian:** 11 Desember 2026  
**Lingkungan:** XAMPP, phpMyAdmin, database `db_akademik`, aplikasi PHP di localhost.  
**Status:** 7 dari 7 query berhasil dieksekusi; perbandingan dengan bukti aplikasi tersedia untuk poin 2c, 2f, 2g, 2h dan 2j (batas 55).

## 1. Tujuan

Memvalidasi hasil statistik akademik terhadap data sumber, menguji filter semester dan angkatan, serta memeriksa kondisi batas kelulusan dan penanganan nilai NULL. Dokumen ini melengkapi [dokumentasi pengujian 2c–2j](PENGUJIAN_2C_2J.md), bukan menggantikannya.

## 2. Cara pengujian

1. Jalankan Apache dan MySQL di XAMPP.
2. Buka phpMyAdmin, pilih `db_akademik`, lalu buka tab SQL.
3. Jalankan tujuh query SELECT dari [`03_validasi_statistik.sql`](../database/03_validasi_statistik.sql) satu per satu.
4. Bandingkan hasil SQL dengan bukti tampilan SiAkad pada semester dan filter yang sesuai.
5. Catat hasil aktual dan simpan bukti. Query tidak mengubah data maupun struktur tabel.

## 3. Ringkasan hasil

| No. | Poin | Hasil aktual SQL | Status eksekusi | Perbandingan aplikasi |
| --- | --- | --- | --- | --- |
| 1 | 2a | 4 prodi, total 13 mahasiswa | Berhasil | Dashboard belum dibandingkan pada bukti ini |
| 2 | 2c | 8 MK; 6 memiliki rata-rata, 2 NULL | Berhasil | Sesuai |
| 3 | 2f | 4 peserta Basis Data angkatan 2024 | Berhasil | Sesuai dengan daftar peserta |
| 4 | 2g | 8 MK; Basis Data 5 peserta, maksimum 92, minimum 50 | Berhasil | Sesuai |
| 5 | 2h | 3 MK tanpa peserta pada ganjil 2026/2027 | Berhasil | Sesuai |
| 6 | 2h | 5 MK tanpa peserta pada genap 2025/2026 | Berhasil | Sesuai |
| 7 | 2j | Batas 50, 51, 55 dan nilai NULL | Berhasil | Batas 55 sesuai; batas 50 dan 51 belum dibandingkan dengan UI |

## 4. Detail hasil dan bukti

### 4.1. Poin 2a — Jumlah mahasiswa per program studi

| Program studi | Jumlah mahasiswa |
| --- | ---: |
| Informatika | 7 |
| Sistem Informasi | 3 |
| Teknik Komputer | 2 |
| Manajemen Informatika | 1 |
| **Total (penjumlahan hasil)** | **13** |

**Analisis:** `COUNT(*)` dan `GROUP BY prodi` mengelompokkan mahasiswa berdasarkan program studi. Hasil diurutkan dari jumlah terbesar. Query berhasil; pencocokan angka dengan Dashboard masih perlu dilakukan.

![Hasil SQL 2a](bukti-pengujian/validasi-statistik/01-jumlah-mahasiswa-per-prodi.webp)

### 4.2. Poin 2c — Rata-rata nilai semua semester

| Kode MK | Mata kuliah | Jumlah nilai terisi | Rata-rata |
| --- | --- | ---: | ---: |
| IF205 | Kecerdasan Buatan | 1 | 90,00 |
| IF204 | Jaringan Komputer | 1 | 88,00 |
| IF203 | Pemrograman Web | 3 | 78,00 |
| SI201 | Analisis dan Perancangan Sistem | 2 | 76,50 |
| IF201 | Basis Data | 6 | 73,50 |
| IF202 | Struktur Data | 4 | 68,75 |
| IF232 | Matematika Diskrit | 0 | NULL |
| IF233 | Matematika Komputasi | 0 | NULL |

**Analisis:** `AVG()` mengabaikan nilai NULL dan `ROUND(..., 2)` membulatkan hasil. Seluruh rata-rata cocok dengan grafik aplikasi sebelumnya; dua mata kuliah tanpa nilai ditampilkan sebagai tanda “–” pada aplikasi.

![Hasil SQL 2c](bukti-pengujian/validasi-statistik/02-rata-rata-semua-semester.webp)

### 4.3. Poin 2f — Peserta berdasarkan angkatan

Filter: Basis Data (`IF201`), angkatan 2024, semester `2026-2027-ganjil`.

| NIM | Nama | Angkatan | Nilai |
| --- | --- | ---: | ---: |
| 2401010001 | Andi Pratama | 2024 | 50,00 |
| 2401010002 | Bella Safitri | 2024 | 92,00 |
| 2401010003 | Candra Wibowo | 2024 | 74,00 |
| 2402020004 | Dian Permata | 2024 | 52,00 |

**Analisis:** `JOIN` dan `WHERE` menghasilkan empat peserta dengan angkatan 2024. Nama, NIM, angkatan, dan nilai cocok dengan bukti daftar peserta aplikasi. Semester tidak terlihat pada potongan screenshot aplikasi, tetapi query SQL secara eksplisit menggunakan semester ganjil.

![Hasil SQL 2f](bukti-pengujian/validasi-statistik/03-peserta-basis-data-2024.webp)

### 4.4. Poin 2g — Jumlah peserta, nilai tertinggi dan terendah

Semester `2026-2027-ganjil`.

| Kode MK | Mata kuliah | Peserta | Tertinggi | Terendah |
| --- | --- | ---: | ---: | ---: |
| IF201 | Basis Data | 5 | 92,00 | 50,00 |
| IF202 | Struktur Data | 4 | 81,00 | 50,00 |
| IF203 | Pemrograman Web | 4 | 87,00 | 68,00 |
| IF204 | Jaringan Komputer | 1 | 88,00 | 88,00 |
| IF205 | Kecerdasan Buatan | 0 | NULL | NULL |
| IF232 | Matematika Diskrit | 0 | NULL | NULL |
| IF233 | Matematika Komputasi | 0 | NULL | NULL |
| SI201 | Analisis dan Perancangan Sistem | 2 | 83,00 | 70,00 |

**Analisis:** `COUNT(k.nim)` menghitung peserta termasuk yang belum memiliki nilai. `MAX()` dan `MIN()` mengabaikan NULL. Seluruh baris cocok dengan ringkasan Statistik MK pada semester ganjil.

![Hasil SQL 2g](bukti-pengujian/validasi-statistik/04-ringkasan-statistik-ganjil.webp)

### 4.5. Poin 2h — Mata kuliah tanpa peserta semester ganjil

Semester `2026-2027-ganjil`.

| Kode MK | Mata kuliah | Peserta |
| --- | --- | ---: |
| IF205 | Kecerdasan Buatan | 0 |
| IF232 | Matematika Diskrit | 0 |
| IF233 | Matematika Komputasi | 0 |

**Analisis:** `LEFT JOIN` mempertahankan mata kuliah tanpa KRS yang cocok pada semester terpilih, lalu `HAVING COUNT(k.nim) = 0` memilih mata kuliah tanpa peserta. Tiga mata kuliah cocok dengan tampilan aplikasi.

![Hasil SQL 2h ganjil](bukti-pengujian/validasi-statistik/05-tanpa-peserta-ganjil.webp)

### 4.6. Poin 2h — Mata kuliah tanpa peserta semester genap

Semester `2025-2026-genap`.

| Kode MK | Mata kuliah | Peserta |
| --- | --- | ---: |
| IF203 | Pemrograman Web | 0 |
| IF204 | Jaringan Komputer | 0 |
| IF232 | Matematika Diskrit | 0 |
| IF233 | Matematika Komputasi | 0 |
| SI201 | Analisis dan Perancangan Sistem | 0 |

**Analisis:** Perubahan semester menghasilkan lima mata kuliah tanpa peserta. Daftar tersebut cocok dengan ringkasan Statistik MK semester genap.

![Hasil SQL 2h genap](bukti-pengujian/validasi-statistik/06-tanpa-peserta-genap.webp)

### 4.7. Poin 2j — Validasi batas kelulusan dan nilai NULL

Semester `2026-2027-ganjil`.

| Kode MK | Mata kuliah | Gagal batas 50 | Gagal batas 51 | Gagal batas 55 | Belum dinilai |
| --- | --- | ---: | ---: | ---: | ---: |
| IF201 | Basis Data | 0 | 1 | 2 | 0 |
| IF202 | Struktur Data | 0 | 1 | 1 | 1 |
| IF203 | Pemrograman Web | 0 | 0 | 0 | 1 |
| IF204 | Jaringan Komputer | 0 | 0 | 0 | 0 |
| IF205 | Kecerdasan Buatan | 0 | 0 | 0 | 0 |
| IF232 | Matematika Diskrit | 0 | 0 | 0 | 0 |
| IF233 | Matematika Komputasi | 0 | 0 | 0 | 0 |
| SI201 | Analisis dan Perancangan Sistem | 0 | 0 | 0 | 0 |

**Analisis:** Aturan gagal adalah `nilai_angka < batas`. Nilai 50 tidak gagal pada batas 50, tetapi gagal pada batas 51. Pada batas 55, Basis Data memiliki dua mahasiswa tidak lulus dan Struktur Data satu mahasiswa tidak lulus, cocok dengan tampilan aplikasi sebelumnya. Struktur Data dan Pemrograman Web masing-masing memiliki satu entri belum dinilai. Nilai NULL tidak menambah jumlah gagal pada query. Hasil batas 50 dan 51 baru diverifikasi di SQL, belum pada tampilan aplikasi.

![Hasil SQL 2j](bukti-pengujian/validasi-statistik/07-validasi-batas-kelulusan.webp)

## 5. Catatan teknis dan tindak lanjut

- Ketujuh screenshot memperlihatkan eksekusi query berhasil. Peringatan phpMyAdmin tentang tidak adanya kolom unik hanya membatasi fitur edit hasil, bukan error eksekusi.
- Perbandingan Dashboard untuk 2a, perubahan batas lulus 50 dan 51 pada UI, serta pencarian mata kuliah yang tidak ada masih perlu dilakukan bila ingin melengkapi seluruh skenario rencana awal.
- Validasi ini tidak mencakup pengujian SQL baru untuk poin 2b, 2d, 2e, dan 2i, maupun seluruh skenario sistem.
- Sebelum publikasi, pastikan data mahasiswa pada bukti merupakan data demo yang boleh dibagikan. Nilam dapat meninjau hasil, menjalankan ulang skenario yang belum dibandingkan, dan melakukan commit atas pekerjaan yang benar-benar dilakukannya.

## 6. Kesimpulan

Tujuh query SELECT berhasil dijalankan tanpa error. Bukti SQL konsisten dengan hasil tampilan aplikasi sebelumnya untuk rata-rata nilai, daftar peserta, ringkasan statistik, mata kuliah tanpa peserta, dan jumlah tidak lulus pada batas 55. Pengujian SQL juga memperlihatkan bahwa nilai yang sama dengan batas tidak dihitung gagal dan nilai NULL tidak dihitung sebagai nilai gagal. Perbandingan UI yang belum dilakukan dicatat sebagai tindak lanjut, bukan dianggap lulus.
