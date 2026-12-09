<?php
function prodiCounts(){ // Soal 2a
return rows('SELECT prodi,COUNT(*) AS jumlah_mahasiswa FROM mahasiswa GROUP BY prodi ORDER BY jumlah_mahasiswa DESC,prodi');}
function averages(){ // Soal 2c
return rows('SELECT m.kode_mk,m.nama_mk,ROUND(AVG(k.nilai_angka),2) AS rata_rata FROM matakuliah m LEFT JOIN krs k ON k.kode_mk=m.kode_mk GROUP BY m.kode_mk,m.nama_mk ORDER BY rata_rata DESC,m.kode_mk');}
function semesterStats($semester){ // Soal 2g dan 2h: filter semester harus di ON agar MK kosong tetap muncul
return rows('SELECT m.kode_mk,m.nama_mk,COUNT(k.nim) AS jumlah_peserta,MAX(k.nilai_angka) AS nilai_tertinggi,MIN(k.nilai_angka) AS nilai_terendah FROM matakuliah m LEFT JOIN krs k ON m.kode_mk=k.kode_mk AND k.semester=? GROUP BY m.kode_mk,m.nama_mk ORDER BY m.kode_mk',[$semester]);}
function failed($semester,$limit){ // Soal 2j
return rows('SELECT m.kode_mk,m.nama_mk,COUNT(DISTINCT k.nim) AS jumlah_tidak_lulus FROM matakuliah m INNER JOIN krs k ON k.kode_mk=m.kode_mk WHERE k.semester=? AND k.nilai_angka<? GROUP BY m.kode_mk,m.nama_mk HAVING COUNT(DISTINCT k.nim)>0 ORDER BY m.kode_mk',[$semester,$limit]);}
function participants($semester,$mk,$angkatan){ // Soal 2f
return rows('SELECT s.nim,s.nama,s.angkatan,k.nilai_angka FROM krs k INNER JOIN mahasiswa s ON s.nim=k.nim INNER JOIN matakuliah m ON m.kode_mk=k.kode_mk WHERE k.semester=? AND m.kode_mk=? AND (?=0 OR s.angkatan=?) ORDER BY s.nama,s.nim',[$semester,$mk,(int)$angkatan,(int)$angkatan]);}
