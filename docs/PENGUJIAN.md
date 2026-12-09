# Lembar pengujian (belum diuji di XAMPP)
Isi kolom aktual, sesuai Ya/Tidak, dan bukti setelah menjalankan. Hasil perkiraan di bawah untuk DEMO, bukan jawaban resmi dosen. Uji data awal sebelum mengubahnya. Pada data resmi, sesuaikan expected dengan dokumen latihan.

| No | Soal / fitur | Expected demo / kriteria | Aktual | Sesuai? | Bukti |
|---|---|---|---|---|---|
|1|2a Dashboard|Informatika 7, Sistem Informasi 3, Teknik Komputer 2| | | |
|2|2b MK|6 MK beserta dosen, IF201/IF203 oleh Dr. Arif Nugroho| | | |
|3|2c Statistik|IF201 rata-rata 72,67 semua semester, IF205 90,00| | | |
|4|2d Dosen|min 2 MK: D001 (2 MK)| | | |
|5|2e Profil|Bella, 2026-2027-ganjil: 10 SKS| | | |
|6|2f Peserta|IF201 angkatan 2024, semester aktif: Andi, Bella, Candra, Dian| | | |
|7|2g Statistik|IF201 semester aktif: 5 peserta, max 92, min 45| | | |
|8|2h Statistik|IF205 semester aktif: 0 peserta, baris abu-abu| | | |
|9|2i Profil|Bella: (92×3+81×4+87×3)/10=86,10| | | |
|10|2j Statistik|IF201 2 gagal, IF202 1 gagal, lainnya 0; batas 55| | | |
|11|CRUD master|Tambah, ubah, hapus data tanpa relasi; pencarian dan halaman kedua mahasiswa bekerja| | | |
|12|FK|Hapus D001 ditolak karena mengampu mata kuliah| | | |
|13|Duplikat|Tambah IF201 untuk Bella di semester aktif ditolak| | | |
|14|Ulang MK|Tambah IF201 untuk Bella di semester berbeda yang belum ada berhasil| | | |
|15|Batas SKS|Tambah MK sehingga total >24 ditolak (siapkan MK tambahan di data uji)| | | |
|16|NULL|Hana IF203 nilai kosong, rata-rata –; tidak dihitung gagal| | | |
|17|Input nilai|Simpan nilai 0–100, tolak -1 atau 101, kosong disimpan NULL| | | |
|18|Cetak|Cetak KRS dan transkrip; seluruh data tampil pada cetak| | | |
|19|Keamanan|POST tanpa CSRF ditolak; input pencarian tidak mengubah query| | | |
|20|Instalasi|Clone bersih, import skrip resmi, konfigurasi lokal, semua halaman terbuka| | | |

Catatan: screenshot asli sebelum/selama/sesudah pengujian; pulihkan data awal dengan backup atau database uji tersendiri, jangan menghapus data kerja tanpa cadangan.
