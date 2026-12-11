# Dokumentasi Pengujian SiAkad — Soal 2c–2j

> **Riwayat pengujian sebelum perubahan data.** Angka di bawah adalah hasil pada kondisi sebelumnya, bukan snapshot akhir. Hasil SQL terbaru dan perubahan data dicatat di [PENGUJIAN.md](PENGUJIAN.md).


**Mini Project Basis Data Lanjut | Kelompok 06**  
**Tanggal pengujian:** 11 Desember 2026  
**Lingkungan:** aplikasi PHP di localhost (`http://localhost/siakad/`), XAMPP dan MariaDB.

## 1. Tujuan dan ruang lingkup

Pengujian ini mendokumentasikan tampilan hasil fitur akademik dan statistik SiAkad untuk soal 2c sampai 2j. Bukti berasal dari tangkapan layar aplikasi kelompok. Status “Sesuai” berarti hasil yang terlihat memenuhi fungsi yang diuji pada contoh tersebut; belum mencakup pemeriksaan langsung query SQL, seluruh data database, atau semua kondisi batas.

## 2. Ringkasan hasil

| Soal | Fitur | Hasil yang terlihat | Status |
| --- | --- | --- | --- |
| 2c | Rata-rata nilai per mata kuliah | Rata-rata semua semester ditampilkan dengan dua desimal. | Sesuai |
| 2d | Beban mengajar dosen | Dua dosen mengampu minimal dua mata kuliah. | Sesuai |
| 2e | Total SKS per semester | Andi Pratama mengambil 10 dari batas 24 SKS. | Sesuai |
| 2f | Daftar peserta MK dan filter angkatan | Basis Data, angkatan 2024, menampilkan 4 peserta; skenario awal Pemrograman Web menampilkan 0 data. | Sesuai |
| 2g | Jumlah peserta, nilai maksimum dan minimum | Ringkasan per MK tampil sesuai semester terpilih. | Sesuai |
| 2h | Mata kuliah tanpa peserta | Tiga MK pada ganjil dan lima MK pada genap ditandai tidak ada peserta. | Sesuai |
| 2i | Rata-rata tertimbang SKS | Andi Pratama memperoleh 69,00 untuk nilai yang telah terisi. | Sesuai |
| 2j | Jumlah mahasiswa tidak lulus per MK | Batas 55: Basis Data 2, Struktur Data 1 pada semester ganjil. | Sesuai |

## 3. Detail pengujian dan bukti

### 2c — Rata-rata nilai per mata kuliah

- **Menu:** Statistik MK → Rata-rata semua semester.
- **Langkah:** Buka Statistik MK, amati grafik rata-rata; ubah semester untuk melihat apakah grafik semua semester tetap konsisten.
- **Hasil:** IF205 = 90,00; IF204 = 88,00; IF203 = 78,00; SI201 = 76,50; IF201 = 73,50; IF202 = 68,75. IF232 dan IF233 ditampilkan dengan tanda “–”. Nilai rata-rata yang terisi ditampilkan dua desimal. Grafik pada bukti semester ganjil dan genap memperlihatkan angka yang sama untuk mata kuliah yang terlihat.
- **Konsep SQL:** `AVG()` dan `ROUND(..., 2)`.
- **Status:** Sesuai pada tampilan.

![Statistik ganjil dan rata-rata semua semester](bukti-pengujian/2c-2j/01-statistik-ganjil.webp)

### 2d — Beban mengajar dosen minimal dua mata kuliah

- **Menu:** Dosen → Beban mengajar dosen.
- **Langkah:** Isi minimal mata kuliah dengan angka 2, klik Terapkan, periksa jumlah MK.
- **Hasil:** Dr. Maya Sari (D002) mengampu 3 mata kuliah dan Dr. Arif Nugroho (D001) mengampu 2 mata kuliah. Kedua baris memenuhi batas minimal 2.
- **Konsep SQL:** `COUNT()`, `GROUP BY`, dan `HAVING`.
- **Status:** Sesuai pada tampilan.

![Beban mengajar dosen](bukti-pengujian/2c-2j/02-beban-mengajar-dosen.webp)

### 2e — Total SKS mahasiswa per semester

- **Menu:** KRS & Nilai / Akademik Mhs.
- **Langkah:** Pilih Andi Pratama (2401010001), semester `2026-2027-ganjil`, lalu klik Terapkan atau Tampilkan.
- **Hasil:** Total 10 SKS dari batas 24 SKS, yaitu Basis Data (3 SKS), Struktur Data (4 SKS), dan Jaringan Komputer (3 SKS). Mata kuliah yang nilainya belum terisi tetap termasuk dalam total SKS KRS.
- **Perhitungan:** 3 + 4 + 3 = **10 SKS**.
- **Konsep SQL:** `SUM(sks)` dengan filter mahasiswa dan semester.
- **Status:** Sesuai dengan perhitungan manual.

![KRS dan total SKS](bukti-pengujian/2c-2j/03-krs-total-sks.webp)

### 2f — Daftar peserta mata kuliah berdasarkan angkatan

- **Menu:** Statistik MK → Daftar peserta mata kuliah.
- **Langkah:** Pilih mata kuliah Basis Data dan angkatan 2024, kosongkan kolom pencarian, lalu klik Tampilkan.
- **Hasil:** Sistem menampilkan 4 peserta. Seluruh baris memiliki angkatan 2024, sesuai filter yang dipilih.

| NIM | Nama | Angkatan | Nilai |
| --- | --- | ---: | ---: |
| 2401010001 | Andi Pratama | 2024 | 50,00 |
| 2401010002 | Bella Safitri | 2024 | 92,00 |
| 2401010003 | Candra Wibowo | 2024 | 74,00 |
| 2402020004 | Dian Permata | 2024 | 52,00 |

- **Konsep SQL:** `JOIN`, seleksi mata kuliah/angkatan, dan `ORDER BY`.
- **Status:** Sesuai pada tampilan; filter angkatan tertentu menghasilkan daftar peserta yang terisi. Semester aktif tidak terlihat pada potongan screenshot tambahan.

![Daftar peserta Basis Data angkatan 2024](bukti-pengujian/2c-2j/09-peserta-basis-data-angkatan-2024.webp)

**Skenario tambahan — hasil kosong:** Pada bukti awal, Pemrograman Web dengan angkatan Semua dan kolom pencarian kosong menampilkan “Tidak ada data” (0 data). Ringkasan semester genap pada bukti terpisah juga menunjukkan Pemrograman Web tanpa peserta, tetapi semester aktif tidak terlihat pada potongan screenshot daftar peserta. Bukti awal tetap disimpan untuk mendokumentasikan tampilan ketika hasil kosong.

![Daftar peserta kosong — bukti awal 2f](bukti-pengujian/2c-2j/06-peserta-mk-kosong.webp)

### 2g — Nilai tertinggi, terendah, dan jumlah peserta

- **Menu:** Statistik MK → Ringkasan per mata kuliah.
- **Langkah:** Pilih semester `2026-2027-ganjil`, batas lulus 55, klik Terapkan, lalu amati kolom Peserta, Tertinggi, dan Terendah.

| Mata kuliah | Peserta | Tertinggi | Terendah |
| --- | ---: | ---: | ---: |
| Basis Data | 5 | 92,00 | 50,00 |
| Struktur Data | 4 | 81,00 | 50,00 |
| Pemrograman Web | 4 | 87,00 | 68,00 |
| Jaringan Komputer | 1 | 88,00 | 88,00 |
| Analisis dan Perancangan Sistem | 2 | 83,00 | 70,00 |

- **Hasil tambahan:** Pada semester `2025-2026-genap`, Basis Data, Struktur Data, dan Kecerdasan Buatan masing-masing memiliki 1 peserta; nilai tertinggi dan terendah masing-masing sama, yaitu 88,00; 74,00; dan 90,00.
- **Konsep SQL:** `MAX()`, `MIN()`, `COUNT()`.
- **Status:** Sesuai pada tampilan; hasil berubah mengikuti semester.

![Ringkasan statistik semester genap](bukti-pengujian/2c-2j/04-statistik-genap.webp)

### 2h — Mata kuliah tanpa peserta

- **Menu:** Statistik MK → Ringkasan per mata kuliah.
- **Langkah:** Bandingkan semester ganjil dan genap, amati baris “Tidak ada peserta (0)”.
- **Hasil semester ganjil 2026/2027:** Kecerdasan Buatan, Matematika Diskrit, Matematika Komputasi (3 MK).
- **Hasil semester genap 2025/2026:** Pemrograman Web, Jaringan Komputer, Matematika Diskrit, Matematika Komputasi, Analisis dan Perancangan Sistem (5 MK).
- **Konsep SQL:** `LEFT JOIN` dengan syarat semester pada `ON` untuk mempertahankan mata kuliah tanpa peserta.
- **Status:** Sesuai pada tampilan; mata kuliah tanpa peserta tetap ditampilkan.

![Ringkasan mata kuliah tanpa peserta pada semester genap](bukti-pengujian/2c-2j/05-ringkasan-mk-genap.webp)

### 2i — Rata-rata nilai tertimbang SKS

- **Menu:** Akademik Mhs / KRS & Nilai.
- **Langkah:** Pilih Andi Pratama, semester `2026-2027-ganjil`, lalu klik Tampilkan.
- **Data:** Basis Data (3 SKS, nilai 50), Struktur Data (4 SKS, belum dinilai), Jaringan Komputer (3 SKS, nilai 88).
- **Rumus:** jumlah (nilai × SKS) dibagi jumlah SKS mata kuliah yang sudah memiliki nilai.
- **Perhitungan manual:** (50 × 3 + 88 × 3) / (3 + 3) = 414 / 6 = **69,00**.
- **Hasil:** Sistem menampilkan 69,00. Struktur Data tidak dimasukkan ke rata-rata karena nilai belum terisi. Total SKS KRS tetap 10.
- **Konsep SQL:** `SUM(nilai_angka * sks) / SUM(sks)` dengan penyaringan nilai yang tidak `NULL`.
- **Status:** Sesuai dengan perhitungan manual.

![Profil akademik dan rata-rata tertimbang](bukti-pengujian/2c-2j/07-profil-akademik.webp)

### 2j — Jumlah mahasiswa tidak lulus per mata kuliah

- **Menu:** Statistik MK → Ringkasan per mata kuliah.
- **Langkah:** Pilih semester `2026-2027-ganjil`, isi batas lulus 55, klik Terapkan, lalu amati kolom Tidak Lulus.
- **Hasil:** Basis Data = 2; Struktur Data = 1; Pemrograman Web, Jaringan Komputer, serta Analisis dan Perancangan Sistem = 0. Pada bukti semester genap, seluruh mata kuliah yang memiliki peserta menampilkan 0 tidak lulus.
- **Aturan:** Nilai di bawah 55 tidak lulus; nilai `NULL` tidak dianggap gagal. Angka merupakan jumlah per mata kuliah, bukan jumlah mahasiswa unik seluruh semester.
- **Konsep SQL:** seleksi nilai di bawah batas lulus, agregasi jumlah, dan `HAVING` sesuai kebutuhan query.
- **Status:** Sesuai pada tampilan; pengujian nilai tepat 55 dan validasi SQL langsung belum terdokumentasi.

![Statistik ganjil dengan batas lulus 55](bukti-pengujian/2c-2j/08-statistik-ganjil-batas-55.webp)

## 4. Kesimpulan dan tindak lanjut

Seluruh delapan poin (2c–2j) memiliki bukti tampilan yang sesuai dengan skenario pengujian. Total SKS dan rata-rata tertimbang juga cocok dengan perhitungan manual pada contoh Andi Pratama. Pengujian tambahan 2f menunjukkan empat peserta Basis Data angkatan 2024. Dengan demikian, dokumentasi bukti tampilan 2c–2j telah lengkap untuk skenario yang ditampilkan. Pemeriksaan query SQL terhadap data sumber dan pengujian kondisi batas tetap dapat dilakukan untuk memperkuat dokumentasi.

Dokumentasi ini merupakan catatan hasil pengujian kelompok berdasarkan screenshot yang diberikan, bukan pernyataan bahwa seluruh pengujian dilakukan oleh satu anggota tertentu.
