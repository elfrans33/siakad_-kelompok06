# SiAkad — Mini Project Basis Data Lanjut / Kelompok 06
Aplikasi admin prodi untuk CRUD mahasiswa, dosen, mata kuliah, KRS, input nilai, statistik 2a–2j, dan transkrip. PHP native + PDO + MySQL/MariaDB, HTML/CSS/JS; grafik batang lokal tanpa CDN.

## Persyaratan dan instalasi XAMPP (Windows)
1. PHP 8.0+ dengan pdo_mysql, Apache dan MySQL/MariaDB (XAMPP), serta Git untuk kolaborasi.
2. Letakkan folder `siakad` di `C:\xampp\htdocs\siakad`.
3. Jalankan Apache dan MySQL di XAMPP. Buka `http://localhost/phpmyadmin`.
4. Pilih Import pada halaman utama phpMyAdmin. Untuk mencoba aplikasi pada database kosong, import `database/01_schema_dan_data_demo.sql`. Skrip ini membuat `db_akademik` dan empat tabel sesuai nama dan atribut ERD modul, dengan data demo rekonstruksi. **Bukan SQL latihan asli dosen.** Jangan import ke database yang sudah berisi tabel bernama sama. Cadangkan data sebelum mengganti database.
5. Untuk pengumpulan, gunakan skrip skema/data resmi latihan dari dosen pada database kosong terpisah, tanpa mengubah struktur inti. Pastikan nama kolom sesuai ERD. Sesuaikan `config/config.php` (semester aktif mengikuti format resmi) dan alias/parameter query dengan hasil latihan jika berbeda. Data demo dan resmi jangan dicampur. Simpan skrip resmi di `database/01_schema_dan_data.sql` setelah diperoleh; dokumentasikan sumbernya.
6. Salin `config/local.example.php` menjadi `config/local.php`. Isinya contoh pengaturan XAMPP standar; ganti host, port, database, user, password bila berbeda. File `local.php` diabaikan Git.
7. Buka `http://localhost/siakad/`. Jika Apache memakai port lain, misalnya 8080, gunakan `http://localhost:8080/siakad/`.
8. Uji setiap menu dengan `docs/PENGUJIAN.md`. Ambil screenshot hasil nyata dan masukkan ke laporan. Demo lokal tanpa autentikasi; jangan deploy ke internet tanpa sistem login/otorisasi. Peran dosen terpisah opsional, tidak dibuat.

## Struktur
- `index.php`: front controller, routing, validasi CSRF, pesan dan tampilan umum.
- `app/models/master.php`: CRUD dan query 2b, 2d.
- `app/models/krs.php`: transaksi tambah KRS, input nilai, profil 2e, 2i.
- `app/models/statistik.php`: query 2a, 2c, 2f, 2g, 2h, 2j.
- `app/views/`: halaman.
- `app/helpers.php`: PDO prepared statement, format, escape HTML, paginasi, grafik.
- `public/`: CSS dan JS; `config/`: konfigurasi.
- `database/`: skema & data demo, placeholder objek tambahan.
- `docs/`: lembar pengujian dan panduan kerja.

## Fitur dan aturan
- CRUD data master, pencarian, paginasi 10 baris, konfirmasi hapus, penanganan FK.
- PK KRS (nim, kode_mk, semester), mahasiswa bisa mengulang MK pada semester berbeda; maksimum 24 SKS. Nilai 0–100, kosong disimpan NULL. A >=80, B >=70, C >=55, D >=40, E <40. Nilai NULL tidak ikut rata-rata dan penyebut rata-rata tertimbang. MK tanpa peserta tampak abu-abu. Batas lulus default 55.
- Query laporan raw SQL, tanpa subquery, parameter binding, transaksi dengan row lock untuk tambah KRS. Identifier dinamis CRUD hanya berasal dari whitelist internal.
- TANGGAL_ACUAN 2026-11-13 disediakan, tidak dipakai oleh statistik SiAkad karena tidak berbasis tanggal. Semester aktif demo `2026-2027-ganjil`.

## Kolaborasi GitHub
Owner: clone repo yang sudah dibuat ke htdocs dengan nama `siakad`, salin isi ZIP ke folder clone (termasuk .gitignore; jangan hapus .git), commit dan push ke main. Jika repo kosong, `git branch -M main` sebelum push. Anggota clone setelah commit awal tersedia. Lihat `docs/PEMBAGIAN_TUGAS.md`. Jangan commit local.php atau data rahasia.

## Status verifikasi
Semua file PHP diperiksa dengan php -l. Query SELECT utama diperiksa pula menggunakan data demo dengan SQLite (adaptasi skema, bukan pengujian MySQL). Runtime pembuat paket tidak memiliki server MySQL/MariaDB dan ekstensi pdo_mysql, sehingga integrasi XAMPP, operasi transaksi dan tampilan browser harus diuji di laptop. Data/alias resmi perlu diverifikasi karena modul proyek tidak menyertakan skrip latihan. Tidak ada bukti pengujian atau screenshot yang direkayasa.
