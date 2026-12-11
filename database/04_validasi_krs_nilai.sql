-- SiAkad | Basis Data Lanjut | Kelompok 06
-- Modul KRS, nilai, profil akademik (fitur/krs-nilai)
-- Validasi baca-saja; tidak mengubah data atau struktur tabel.
-- Jalankan di phpMyAdmin pada database aplikasi yang aktif.
-- Hasil harapan merujuk pada screenshot localhost 11 Desember 2026,
-- bukan hasil eksekusi SQL baru. Data demo dapat berubah selama pengujian.

-- 1. Soal 2e: total SKS Bella semester ganjil. Harapan: 10.
SELECT COALESCE(SUM(m.sks), 0) AS total_sks
FROM krs k
INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
WHERE k.nim = '2401010002' AND k.semester = '2026-2027-ganjil';

-- 2. Soal 2i: rata-rata tertimbang Bella. Harapan: 86.10.
-- SKS dari mata kuliah yang belum memiliki nilai tidak ikut penyebut.
SELECT ROUND(1.0 * SUM(k.nilai_angka * m.sks) / NULLIF(SUM(m.sks), 0), 2) AS rata_tertimbang
FROM krs k
INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
WHERE k.nim = '2401010002' AND k.semester = '2026-2027-ganjil'
  AND k.nilai_angka IS NOT NULL;

-- 3. Rincian komponen perhitungan Bella. Harapan: 3 MK, 10 SKS.
SELECT m.kode_mk, m.nama_mk, m.sks, k.nilai_angka,
       k.nilai_angka * m.sks AS nilai_kali_sks
FROM krs k
INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
WHERE k.nim = '2401010002' AND k.semester = '2026-2027-ganjil'
ORDER BY m.kode_mk;

-- 4. Rekap KRS kedua mahasiswa per semester, termasuk nilai kosong.
-- Harapan dari screenshot akhir: ganjil Bella 10/86.10, Andi 6/86.00;
-- genap 2026-2027 Bella dan Andi 24 SKS, rata-rata NULL (jika data belum diubah).
SELECT k.nim, s.nama, k.semester, SUM(m.sks) AS total_sks,
       COUNT(*) AS jumlah_mk, COUNT(k.nilai_angka) AS jumlah_nilai_terisi,
       SUM(CASE WHEN k.nilai_angka IS NULL THEN 1 ELSE 0 END) AS jumlah_nilai_kosong,
       ROUND(1.0 * SUM(k.nilai_angka * m.sks) /
             NULLIF(SUM(CASE WHEN k.nilai_angka IS NOT NULL THEN m.sks ELSE 0 END), 0), 2) AS rata_tertimbang
FROM krs k
INNER JOIN mahasiswa s ON s.nim = k.nim
INNER JOIN matakuliah m ON m.kode_mk = k.kode_mk
WHERE k.nim IN ('2401010001', '2401010002')
  AND k.semester IN ('2026-2027-ganjil', '2026-2027-genap')
GROUP BY k.nim, s.nama, k.semester
ORDER BY k.nim, k.semester;

-- 5. Pemeriksaan duplikasi pada data tersimpan. Harapan: 0 baris.
SELECT nim, kode_mk, semester, COUNT(*) AS jumlah
FROM krs
GROUP BY nim, kode_mk, semester
HAVING COUNT(*) > 1;

-- 6. Pemeriksaan total SKS yang melampaui batas. Harapan: 0 baris.
SELECT k.nim, k.semester, SUM(m.sks) AS total_sks
FROM krs k
INNER JOIN matakuliah m ON m.kode_mk = k.kode_mk
GROUP BY k.nim, k.semester
HAVING SUM(m.sks) > 24;

-- 7. Pemeriksaan nilai tersimpan di luar rentang 0-100. Harapan: 0 baris.
SELECT nim, kode_mk, semester, nilai_angka
FROM krs
WHERE nilai_angka < 0 OR nilai_angka > 100;

-- 8. Transkrip Bella seluruh semester, termasuk MK berulang lintas semester.
SELECT k.semester, k.kode_mk, m.nama_mk, m.sks, k.nilai_angka,
       CASE WHEN k.nilai_angka IS NULL THEN NULL
            WHEN k.nilai_angka >= 80 THEN 'A'
            WHEN k.nilai_angka >= 70 THEN 'B'
            WHEN k.nilai_angka >= 55 THEN 'C'
            WHEN k.nilai_angka >= 40 THEN 'D'
            ELSE 'E' END AS nilai_huruf
FROM krs k
INNER JOIN matakuliah m ON m.kode_mk = k.kode_mk
WHERE k.nim = '2401010002'
ORDER BY k.semester, k.kode_mk;
