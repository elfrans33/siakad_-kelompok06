-- SiAkad | Kelompok 06 | Validasi statistik (2a, 2c, 2f, 2g, 2h, 2j)
-- Jalankan pada database aplikasi yang sudah berisi data.
-- Hanya SELECT: tidak mengubah data atau struktur tabel.
USE db_akademik;

-- 2a: jumlah mahasiswa per program studi
SELECT prodi, COUNT(*) AS jumlah_mahasiswa
FROM mahasiswa
GROUP BY prodi
ORDER BY jumlah_mahasiswa DESC, prodi;

-- 2c: rata-rata nilai seluruh semester; NULL tidak dihitung oleh AVG
SELECT m.kode_mk, m.nama_mk, COUNT(k.nilai_angka) AS jumlah_nilai,
       ROUND(AVG(k.nilai_angka), 2) AS rata_rata
FROM matakuliah m
LEFT JOIN krs k ON k.kode_mk = m.kode_mk
GROUP BY m.kode_mk, m.nama_mk
ORDER BY rata_rata DESC, m.kode_mk;

-- 2f: peserta Basis Data angkatan 2024 pada semester ganjil
SELECT s.nim, s.nama, s.angkatan, k.nilai_angka
FROM krs k
JOIN mahasiswa s ON s.nim = k.nim
WHERE k.kode_mk = 'IF201' AND k.semester = '2026-2027-ganjil'
  AND s.angkatan = 2024
ORDER BY s.nama, s.nim;

-- 2g: jumlah peserta (termasuk nilai NULL), maksimum dan minimum nilai
SELECT m.kode_mk, m.nama_mk, COUNT(k.nim) AS jumlah_peserta,
       MAX(k.nilai_angka) AS nilai_tertinggi,
       MIN(k.nilai_angka) AS nilai_terendah
FROM matakuliah m
LEFT JOIN krs k ON k.kode_mk = m.kode_mk AND k.semester = '2026-2027-ganjil'
GROUP BY m.kode_mk, m.nama_mk
ORDER BY m.kode_mk;

-- 2h: mata kuliah tanpa peserta, semester ganjil
SELECT m.kode_mk, m.nama_mk, COUNT(k.nim) AS jumlah_peserta
FROM matakuliah m
LEFT JOIN krs k ON k.kode_mk = m.kode_mk AND k.semester = '2026-2027-ganjil'
GROUP BY m.kode_mk, m.nama_mk
HAVING COUNT(k.nim) = 0
ORDER BY m.kode_mk;

-- 2h tambahan: semester genap
SELECT m.kode_mk, m.nama_mk, COUNT(k.nim) AS jumlah_peserta
FROM matakuliah m
LEFT JOIN krs k ON k.kode_mk = m.kode_mk AND k.semester = '2025-2026-genap'
GROUP BY m.kode_mk, m.nama_mk
HAVING COUNT(k.nim) = 0
ORDER BY m.kode_mk;

-- 2j: bandingkan batas 50, 51 dan 55; nilai sama dengan batas tidak gagal.
-- Nilai NULL tidak dihitung sebagai gagal pada ketiga batas.
SELECT m.kode_mk, m.nama_mk,
       COUNT(DISTINCT CASE WHEN k.nilai_angka < 50 THEN k.nim END) AS gagal_batas_50,
       COUNT(DISTINCT CASE WHEN k.nilai_angka < 51 THEN k.nim END) AS gagal_batas_51,
       COUNT(DISTINCT CASE WHEN k.nilai_angka < 55 THEN k.nim END) AS gagal_batas_55,
       COUNT(k.nim) - COUNT(k.nilai_angka) AS belum_dinilai
FROM matakuliah m
LEFT JOIN krs k ON k.kode_mk = m.kode_mk AND k.semester = '2026-2027-ganjil'
GROUP BY m.kode_mk, m.nama_mk
ORDER BY m.kode_mk;
