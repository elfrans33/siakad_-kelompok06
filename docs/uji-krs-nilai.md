# Dokumentasi pengujian KRS, nilai, dan profil akademik SiAkad

**Mini Project Basis Data Lanjut — Kelompok 06**  
**Branch:** `fitur/krs-nilai`  
**Penanggung jawab modul:** Wulan (`septiwulan-debug`)  
**Pelaksanaan pengujian:** tangkapan layar hasil pengujian yang dikirim Elfrans; peninjauan oleh Wulan belum dikonfirmasi.  
**Tanggal pengujian:** 11 Desember 2026  
**Lingkungan:** SiAkad demo lokal (`localhost/siakad`), XAMPP, PHP dan MySQL/MariaDB.  
**Status:** 14 tangkapan layar asli tersedia. Query 1–7 telah dibuktikan pada phpMyAdmin; query 8 dilaporkan berhasil oleh pengguna, tetapi screenshot hasilnya belum tersedia.

## 1. Tujuan

Mendokumentasikan fungsi KRS per semester, penambahan dan penghapusan KRS, validasi duplikasi dan batas 24 SKS, penyimpanan nilai per mata kuliah, validasi rentang nilai 0–100, penanganan nilai kosong, profil akademik, transkrip, serta pratinjau cetak KRS. Fokus query adalah 2e (total SKS) dan 2i (rata-rata tertimbang).

## 2. Ringkasan hasil pengujian

| No. | Skenario | Hasil aktual pada antarmuka | Status bukti |
| --- | --- | --- | --- |
| 1 | KRS Bella ganjil | 10 SKS, rata-rata 86,10 | Sesuai |
| 2 | Penambahan KRS genap | Notifikasi berhasil, total 7 SKS | Sesuai; rincian MK tidak terlihat |
| 3 | Duplikasi MK dalam semester sama | Ditolak | Sesuai |
| 4 | Penambahan melebihi 24 SKS | Ditolak, total tetap 24 | Sesuai |
| 5 | Simpan nilai per MK | Andi 84,00 (A), notifikasi berhasil | Sesuai; nilai sebelum perubahan tidak terlihat |
| 6 | Input nilai 110 | Ditolak browser | Sesuai pada formulir |
| 7 | Input nilai -5 | Ditolak browser | Sesuai pada formulir |
| 8 | Nilai kosong | Nilai dan huruf tampil “–” | Sesuai pada UI |
| 9 | Hapus data berelasi | Pesan penolakan muncul | Sesuai pada UI |
| 10 | Perubahan/penghapusan KRS | Andi ganjil menjadi 6 SKS; daftar akhir berisi dua MK | Terindikasi berhasil; aksi hapus tidak terekam |
| 11 | Batas tepat 24 SKS | Andi genap 24 SKS, notifikasi berhasil | Sesuai |
| 12 | Profil dan transkrip | Bella 10 SKS, 86,10; MK berulang lintas semester tampil | Sesuai |
| 13 | Tampilan KRS akademik | Andi 6 SKS, 86,00 | Sesuai |
| 14 | Pratinjau cetak | KRS tampil satu halaman | Sesuai; penyimpanan PDF belum dibuktikan |

## 3. Bukti pengujian antarmuka

### 3.1. KRS Bella semester ganjil

**Hasil aktual:** Bella Safitri, 10/24 SKS, rata-rata tertimbang 86,10; Basis Data 92,00 (A).

![KRS Bella semester ganjil](bukti-pengujian/krs-nilai/01-krs-bella-ganjil.webp)

### 3.2. Penyimpanan KRS semester genap

**Hasil aktual:** Notifikasi “Perubahan berhasil disimpan”; Bella semester genap 7/24 SKS, rata-rata belum tersedia. Baris MK tidak terlihat pada gambar.

![Penyimpanan KRS semester genap](bukti-pengujian/krs-nilai/02-penambahan-krs-genap.webp)

### 3.3. Validasi duplikasi KRS

**Hasil aktual:** Notifikasi “Mata kuliah sudah diambil pada semester ini”; Bella semester ganjil tetap 10/24 SKS.

![Validasi duplikasi KRS](bukti-pengujian/krs-nilai/03-penolakan-krs-duplikat.webp)

### 3.4. Validasi batas 24 SKS

**Hasil aktual:** Bella semester genap 24/24 SKS; percobaan penambahan ditolak dengan pesan “Total SKS melebihi batas 24.”

![Validasi batas 24 SKS](bukti-pengujian/krs-nilai/04-penolakan-lebih-24-sks.webp)

### 3.5. Penyimpanan nilai per mata kuliah

**Hasil aktual:** Basis Data semester ganjil; Andi Pratama 84,00 (A), Bella 92,00 (A), Candra 74,00 (B). Notifikasi penyimpanan berhasil. Nilai sebelum perubahan tidak terlihat.

![Penyimpanan nilai per mata kuliah](bukti-pengujian/krs-nilai/05-penyimpanan-nilai-per-mk.webp)

### 3.6. Validasi nilai di atas 100

**Hasil aktual:** Browser menolak input 110 dengan pesan batas maksimum 100. Ini bukti validasi formulir, bukan pengujian langsung server.

![Validasi nilai di atas 100](bukti-pengujian/krs-nilai/06-penolakan-nilai-110.webp)

### 3.7. Validasi nilai negatif

**Hasil aktual:** Browser menolak input -5 dengan pesan batas minimum 0. Ini bukti validasi formulir, bukan pengujian langsung server.

![Validasi nilai negatif](bukti-pengujian/krs-nilai/07-penolakan-nilai-negatif.webp)

### 3.8. Tampilan nilai kosong

**Hasil aktual:** Struktur Data semester ganjil: nilai dan huruf Andi ditampilkan “–”; Bella 81 (A), Candra 70 (B), Eka 50 (D). SQL untuk memeriksa NULL disediakan terpisah.

![Tampilan nilai kosong](bukti-pengujian/krs-nilai/08-tampilan-nilai-null.webp)

### 3.9. Penolakan penghapusan data berelasi

**Hasil aktual:** Menu Mata Kuliah menampilkan pesan bahwa data tidak dapat dihapus karena masih memiliki relasi (KRS atau mata kuliah pengampu). Gambar tidak menunjukkan baris yang dipilih.

![Penolakan penghapusan data berelasi](bukti-pengujian/krs-nilai/09-penolakan-hapus-data-berelasi.webp)

### 3.10. KRS Andi setelah perubahan

**Hasil aktual:** Notifikasi berhasil disimpan; Andi semester ganjil 6/24 SKS dan rata-rata 86,00. Konsisten dengan daftar akhir pada bukti 13; tombol hapus saat ditekan tidak terlihat.

![KRS Andi setelah perubahan](bukti-pengujian/krs-nilai/10-krs-andi-setelah-perubahan.webp)

### 3.11. KRS pada batas 24 SKS

**Hasil aktual:** Andi semester genap mencapai 24/24 SKS; notifikasi berhasil disimpan dan rata-rata ditampilkan “–”.

![KRS pada batas 24 SKS](bukti-pengujian/krs-nilai/11-krs-andi-24-sks.webp)

### 3.12. Profil akademik dan transkrip Bella

**Hasil aktual:** Bella semester ganjil 10 SKS dan rata-rata 86,10. Transkrip menampilkan Basis Data pada 2025-2026-genap (88) dan 2026-2027-ganjil (92).

![Profil akademik dan transkrip Bella](bukti-pengujian/krs-nilai/12-profil-akademik-bella.webp)

### 3.13. Kartu Rencana Studi Andi

**Hasil aktual:** Semester ganjil: Basis Data 3 SKS nilai 84 (A), Jaringan Komputer 3 SKS nilai 88 (A); total 6 SKS, rata-rata 86,00.

![Kartu Rencana Studi Andi](bukti-pengujian/krs-nilai/13-krs-akademik-andi.webp)

### 3.14. Pratinjau cetak KRS

**Hasil aktual:** Dialog cetak browser menampilkan satu halaman KRS Andi, 6 SKS dan rata-rata 86,00. Bukti pratinjau, bukan bukti PDF telah disimpan atau cetak fisik.

![Pratinjau cetak KRS](bukti-pengujian/krs-nilai/14-pratinjau-cetak-krs.webp)

## 4. Analisis query 2e dan 2i

### 4.1. Poin 2e — Total SKS per semester

```sql
SELECT COALESCE(SUM(m.sks), 0) AS total_sks
FROM krs k
INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
WHERE k.nim = '2401010002' AND k.semester = '2026-2027-ganjil';
```

**Hasil antarmuka:** Bella Safitri, 10 SKS (bukti 01 dan 12). `SUM` menjumlahkan SKS mata kuliah yang diambil pada semester terpilih; `COALESCE` menghasilkan 0 jika tidak ada KRS.

### 4.2. Poin 2i — Rata-rata tertimbang

```sql
SELECT ROUND(1.0 * SUM(k.nilai_angka * m.sks) / NULLIF(SUM(m.sks), 0), 2) AS rata_tertimbang
FROM krs k
INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
WHERE k.nim = '2401010002' AND k.semester = '2026-2027-ganjil'
  AND k.nilai_angka IS NOT NULL;
```

Contoh perhitungan berdasarkan data acuan Bella pada draf laporan proyek:

| Mata kuliah | SKS | Nilai | Nilai × SKS |
| --- | ---: | ---: | ---: |
| Basis Data | 3 | 92 | 276 |
| Struktur Data | 4 | 81 | 324 |
| Pemrograman Web | 3 | 87 | 261 |
| Total | 10 | | 861 |

Rata-rata tertimbang = 861 / 10 = **86,10**. Angka tersebut sesuai dengan hasil UI pada bukti 01 dan 12. Rincian nilai Pemrograman Web 87 telah dikonfirmasi oleh query 3 pada database aktif.

Verifikasi tambahan dari bukti 13: Andi memiliki Basis Data (84 × 3) dan Jaringan Komputer (88 × 3), sehingga total SKS = 6 dan rata-rata = (252 + 264) / 6 = **86,00**, sesuai dengan UI.

Nilai NULL dikecualikan dari pembilang dan penyebut rata-rata. Apabila tidak ada nilai terisi, hasil SQL adalah NULL dan UI menampilkan tanda “–”.

## 5. Validasi SQL lanjutan (11 Desember 2026, 11:43–11:44)

Berkas [`04_validasi_krs_nilai.sql`](../database/04_validasi_krs_nilai.sql) dijalankan sekaligus di phpMyAdmin pada `db_akademik`. Query SELECT tidak mengubah data.

| Query | Hasil aktual | Status |
|---|---|---|
| 1 — 2e | Bella 10 SKS | Sesuai |
| 2 — 2i | Bella 86,10 | Sesuai |
| 3 — Rincian Bella | 3 MK, 10 SKS, total nilai × SKS 861 | Sesuai |
| 4 — Rekap | Andi ganjil 6 SKS / 86,00; Bella ganjil 10 SKS / 86,10; keduanya genap 24 SKS / NULL | Sesuai |
| 5 — Duplikasi | 0 baris | Sesuai |
| 6 — SKS > 24 | 0 baris | Sesuai |
| 7 — Nilai di luar 0–100 | 0 baris (status eksekusi terlihat) | Sesuai |
| 8 — Transkrip | Pengguna menyatakan semua query berhasil; tabel hasil tidak terlihat pada screenshot | Belum terverifikasi dari bukti SQL |

![SQL 01-2e-total-sks-bella](bukti-pengujian/sql-final-krs-nilai/01-2e-total-sks-bella.webp)

![SQL 02-2i-rata-tertimbang-bella](bukti-pengujian/sql-final-krs-nilai/02-2i-rata-tertimbang-bella.webp)

![SQL 03-rincian-bella](bukti-pengujian/sql-final-krs-nilai/03-rincian-bella.webp)

![SQL 04-rekap-semester](bukti-pengujian/sql-final-krs-nilai/04-rekap-semester.webp)

![SQL 05-duplikasi-batas-sks-nilai](bukti-pengujian/sql-final-krs-nilai/05-duplikasi-batas-sks-nilai.webp)

Pemeriksaan data tersimpan tidak menggantikan pengujian penolakan input di server. Bukti 06–07 pada UI menunjukkan validasi browser.

## 6. Kesimpulan dan catatan

Bukti antarmuka menunjukkan fungsi KRS, penyimpanan nilai, validasi duplikasi dan batas SKS, tampilan nilai kosong, profil, transkrip serta pratinjau cetak berjalan sesuai skenario yang terlihat. Hasil 2e dan 2i cocok dengan perhitungan acuan Bella serta perhitungan ulang Andi. Query 1–7 telah diverifikasi melalui bukti SQL; query 8 masih memerlukan screenshot hasil.

Nilai Andi pada akhir pengujian adalah 84 dan KRS genap kedua mahasiswa mencapai 24 SKS. Kondisi ini berbeda dari sebagian hasil pengujian statistik sebelumnya. Jika perlu mengembalikan data demo, gunakan catatan kondisi awal atau cadangan database yang dibuat sebelum pengujian; jangan menebak nilai awal atau menghapus KRS tanpa verifikasi. Lakukan peninjauan bersama Wulan sebelum commit dan integrasi ke branch utama.
