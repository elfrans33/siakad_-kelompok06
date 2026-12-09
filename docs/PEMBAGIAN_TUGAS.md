# Pembagian tugas Kelompok 06
Rekomendasi; anggota dapat bertukar peran sesuai kesepakatan. Modul mewajibkan minimal satu commit asli per anggota per minggu selama dua minggu.

## Setyandika (elfrans33) — Database, master, integrasi
- Branch `fitur/master-data`. Berkas utama `database/`, `config/`, `app/models/master.php`, `app/views/master.php`, `index.php` (koordinasi bila perlu).
- Minggu 1: cari skema dan data resmi, bandingkan dengan demo, import, tes CRUD semua master, cek 2b dan 2d, buat penyesuaian yang diperlukan. Commit perubahan nyata.
- Minggu 2: verifikasi penolakan FK, pencarian/paginasi, review PR, gabungkan cabang, uji instalasi bersih dan finalisasi README. Commit dokumentasi hasil aktual/fix.

## Wulan (septiwulan-debug) — KRS, nilai, profil akademik
- Branch `fitur/krs-nilai`. Berkas `app/models/krs.php`, `app/views/krs.php`, `app/views/akademik.php`, `docs/uji-krs.md` (buat baru).
- Minggu 1: pelajari dan uji tambah KRS, input nilai per mahasiswa dan per MK, 2e serta 2i; perbaiki kekurangan yang ditemukan, catat pengujian. Commit perubahan.
- Minggu 2: uji duplikat, beda semester, 24 SKS, NULL, nilai tidak valid, cetak KRS/transkrip; isi bukti nyata dan buat PR.

## Nilam (nilamsekar) — Dashboard, statistik, tampilan
- Branch `fitur/statistik`. Berkas `app/models/statistik.php`, `app/views/dashboard.php`, `app/views/statistik.php`, `public/style.css`, `docs/uji-statistik.md` (buat baru).
- Minggu 1: tes 2a, 2c, 2f, 2g, 2h, 2j; cocokkan dengan hasil latihan resmi, sesuaikan query dan tampilan, commit perubahan nyata.
- Minggu 2: cek grafik, filter semester, angkatan, pencarian dan paginasi; dokumentasikan hasil aktual, buat PR dan rangkai laporan bersama.

## Alur Git setiap anggota
`git clone https://github.com/elfrans33/siakad_-kelompok06.git siakad` (jalankan dari htdocs, folder target harus kosong/belum ada).
`cd siakad`
`git switch -c fitur/NAMA-MODUL`
Kerjakan dan uji perubahan, cek `git status`, `git diff`.
`git add <file-yang-dikerjakan>` lalu `git commit -m "Jelaskan perubahan nyata"`.
`git push -u origin fitur/NAMA-MODUL` (push berikutnya cukup `git push`).
Di GitHub: Pull requests > New pull request > base main, compare branch sendiri > Create pull request. Owner review dan merge setelah lulus tes.
Untuk memperbarui cabang: `git switch main`, `git pull origin main`, `git switch fitur/NAMA-MODUL`, `git merge main`. Simpan/commit perubahan sebelum pindah cabang. Jangan force push. Jangan membuat commit palsu atau memakai akun orang lain.

## Video 5–10 menit
Setyandika 2–3 menit: tujuan, ERD, dashboard singkat, master dan SQL 2b/2d. Wulan 2–3 menit: KRS, validasi, input nilai, 2e/2i, cetak. Nilam 2–3 menit: dashboard 2a, statistik 2c/2f/2g/2h/2j dan kesimpulan. Rekam aplikasi dan jelaskan query yang benar-benar dijalankan.
