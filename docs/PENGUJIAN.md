# Lembar pengujian akhir — SiAkad Kelompok 06

**Tanggal:** 11 Desember 2026. **Lingkungan:** XAMPP, phpMyAdmin, PHP, MySQL/MariaDB, database `db_akademik`. Versi runtime belum dicatat. Bukti berasal dari pengujian yang dikirim pengguna; tidak dilakukan eksekusi ulang oleh penyusun dokumen.

## 1. Ringkasan fitur dan aturan bisnis

| Soal / skenario | Hasil aktual | Status | Bukti |
|---|---|---|---|
| 2a | 13 mahasiswa: Informatika 7, SI 3, TK 2, MI 1 | SQL sesuai; UI dashboard belum ada bukti | [Screenshot](bukti-pengujian/sql-final-statistik/01-2a-prodi.webp) |
| 2b | Daftar master MK terlihat; relasi pengampu belum dicocokkan langsung dengan SQL | Sebagian | [Screenshot](bukti-pengujian/krs-nilai/09-penolakan-hapus-data-berelasi.webp) |
| 2c | 9 MK; IF201 79,17; IF205 90,00; 3 MK NULL | SQL sesuai; UI sebelumnya | [Screenshot](bukti-pengujian/sql-final-statistik/02-2c-rata-rata.webp) |
| 2d | D002 3 MK; D001 2 MK pada pengujian awal | UI sesuai; SQL akhir belum diuji | [Screenshot](bukti-pengujian/2c-2j/02-beban-mengajar-dosen.webp) |
| 2e | Bella ganjil 10 SKS; Andi 6 SKS; genap masing-masing 24 SKS | Sesuai SQL dan UI | [Screenshot](bukti-pengujian/sql-final-krs-nilai/01-2e-total-sks-bella.webp) |
| 2f | IF201 angkatan 2024: Andi 84, Bella 92, Candra 74, Dian 52 | SQL sesuai; UI sebelumnya | [Screenshot](bukti-pengujian/sql-final-statistik/03-2f-angkatan-2024.webp) |
| 2g | IF201 5 peserta, maks 92, min 52; IF202 3 peserta, maks 81, min 50 | SQL sesuai; UI sebelumnya | [Screenshot](bukti-pengujian/sql-final-statistik/04-2g-ringkasan-ganjil.webp) |
| 2h | 4 MK kosong ganjil 2026/2027; 6 MK kosong genap 2025/2026 | SQL sesuai; UI sebelumnya | [Screenshot](bukti-pengujian/sql-final-statistik/05-2h-tanpa-peserta-ganjil.webp) |
| 2i | Bella 861/10 = 86,10; Andi 516/6 = 86,00; genap NULL | Sesuai SQL dan UI | [Screenshot](bukti-pengujian/sql-final-krs-nilai/02-2i-rata-tertimbang-bella.webp) |
| 2j | Batas 55: IF201 1, IF202 1; lainnya 0. IF203 1 nilai kosong | SQL sesuai; UI sebelumnya | [Screenshot](bukti-pengujian/sql-final-statistik/07-2j-batas-lulus.webp) |
| CRUD mahasiswa/dosen/MK | Bukti seluruh operasi CRUD belum tersedia | Belum lengkap | — |
| FK | Penghapusan data berelasi ditolak pada UI | Sesuai skenario UI | [Screenshot](bukti-pengujian/krs-nilai/09-penolakan-hapus-data-berelasi.webp) |
| Duplikasi KRS | UI menolak duplikasi; SQL 0 baris duplikat | Sesuai | [Screenshot](bukti-pengujian/krs-nilai/03-penolakan-krs-duplikat.webp) |
| KRS lintas semester | Riwayat Basis Data Bella pada dua semester | Sesuai UI | [Screenshot](bukti-pengujian/krs-nilai/12-profil-akademik-bella.webp) |
| Batas SKS | 24 SKS diterima; >24 ditolak; SQL 0 pelanggaran | Sesuai | [Screenshot](bukti-pengujian/krs-nilai/04-penolakan-lebih-24-sks.webp) |
| NULL | Nilai kosong tidak ikut rata-rata; genap NULL | Sesuai | [Screenshot](bukti-pengujian/sql-final-krs-nilai/04-rekap-semester.webp) |
| Nilai | 110 dan -5 ditolak browser; SQL 0 nilai di luar rentang | Sesuai pada UI/data tersimpan; server belum diuji langsung | [Screenshot](bukti-pengujian/krs-nilai/06-penolakan-nilai-110.webp) |
| Cetak | Pratinjau KRS satu halaman; transkrip tampil di UI | Sesuai pratinjau; cetak transkrip belum dibuktikan | [Screenshot](bukti-pengujian/krs-nilai/14-pratinjau-cetak-krs.webp) |
| Pencarian/paginasi/keamanan | Belum ada bukti uji lengkap | Belum diuji lengkap | — |
| Instalasi resmi | Aplikasi berjalan di localhost; skrip latihan resmi belum tersedia | Belum diverifikasi resmi | — |

## 2. Validasi SQL terbaru

Tujuh query statistik dan tujuh dari delapan query KRS/nilai memiliki bukti hasil. Pengguna melaporkan semua query berhasil; hasil query transkrip (nomor 8) belum terlihat. Peringatan kolom unik phpMyAdmin bukan kegagalan SELECT.

Perubahan data selama pengujian: nilai Andi IF201 menjadi 84; KRS ganjil Andi menjadi 6 SKS; RPL (IF234) ditambahkan. Karena itu hasil SQL terbaru tidak disamakan dengan angka UI sebelum perubahan. Data resmi latihan belum diperoleh.

### Statistik (11:40)

- 2a: 13 mahasiswa dalam 4 prodi.
- 2c: IF205 90,00; IF204 88,00; IF201 79,17; IF203 78,00; SI201 76,50; IF202 68,75; IF232, IF233, IF234 NULL.
- 2f: empat peserta IF201 angkatan 2024, nilai 84, 92, 74, 52.
- 2g: 9 MK; IF201 5 peserta, 92/52; IF202 3 peserta, 81/50; IF203 4 peserta, 87/68; IF204 1 peserta, 88/88; SI201 2 peserta, 83/70.
- 2h: ganjil IF205, IF232, IF233, IF234; genap 2025/2026 IF203, IF204, IF232, IF233, IF234, SI201.
- 2j: batas 50 tidak ada gagal; batas 51 IF202 1; batas 55 IF201 1 dan IF202 1. IF203 memiliki 1 nilai NULL; nilai NULL tidak dihitung gagal.

![01-2a-prodi](bukti-pengujian/sql-final-statistik/01-2a-prodi.webp)

![02-2c-rata-rata](bukti-pengujian/sql-final-statistik/02-2c-rata-rata.webp)

![03-2f-angkatan-2024](bukti-pengujian/sql-final-statistik/03-2f-angkatan-2024.webp)

![04-2g-ringkasan-ganjil](bukti-pengujian/sql-final-statistik/04-2g-ringkasan-ganjil.webp)

![05-2h-tanpa-peserta-ganjil](bukti-pengujian/sql-final-statistik/05-2h-tanpa-peserta-ganjil.webp)

![06-2h-tanpa-peserta-genap](bukti-pengujian/sql-final-statistik/06-2h-tanpa-peserta-genap.webp)

![07-2j-batas-lulus](bukti-pengujian/sql-final-statistik/07-2j-batas-lulus.webp)

### KRS dan nilai (11:43–11:44)

Bella: 3 MK, 10 SKS, nilai × SKS = 861, rata-rata 86,10. Andi: 2 MK, 6 SKS, rata-rata 86,00. Genap 2026/2027: masing-masing 8 MK, 24 SKS, 8 nilai kosong. Pemeriksaan duplikasi, SKS > 24, nilai di luar rentang 0–100 menghasilkan 0 baris.

![01-2e-total-sks-bella](bukti-pengujian/sql-final-krs-nilai/01-2e-total-sks-bella.webp)

![02-2i-rata-tertimbang-bella](bukti-pengujian/sql-final-krs-nilai/02-2i-rata-tertimbang-bella.webp)

![03-rincian-bella](bukti-pengujian/sql-final-krs-nilai/03-rincian-bella.webp)

![04-rekap-semester](bukti-pengujian/sql-final-krs-nilai/04-rekap-semester.webp)

![05-duplikasi-batas-sks-nilai](bukti-pengujian/sql-final-krs-nilai/05-duplikasi-batas-sks-nilai.webp)

## 3. Dokumen pendukung dan tindak lanjut

- [Pengujian UI 2c–2j sebelum perubahan data](PENGUJIAN_2C_2J.md).
- [Validasi statistik sebelumnya](uji-statistik.md).
- [Pengujian KRS, nilai, dan profil](uji-krs-nilai.md).
- [Daftar pengumpulan](DAFTAR_PENGUMPULAN.md).

Lengkapi bukti dashboard, CRUD, pencarian/paginasi, keamanan, SQL 2b/2d, hasil query transkrip nomor 8, dan pencocokan data resmi sebelum menyatakan semua syarat terpenuhi. Verifikasi riwayat kontribusi masing-masing anggota dan video demo.
