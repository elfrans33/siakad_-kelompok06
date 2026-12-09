-- DATA DEMO REKONSTRUKSI, bukan skrip latihan resmi. Gunakan database kosong.
CREATE DATABASE IF NOT EXISTS db_akademik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_akademik;
CREATE TABLE mahasiswa (nim VARCHAR(20) PRIMARY KEY, nama VARCHAR(100) NOT NULL, prodi VARCHAR(100) NOT NULL, angkatan SMALLINT NOT NULL) ENGINE=InnoDB;
CREATE TABLE dosen (nidn VARCHAR(20) PRIMARY KEY, nama_dosen VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL) ENGINE=InnoDB;
CREATE TABLE matakuliah (kode_mk VARCHAR(15) PRIMARY KEY, nama_mk VARCHAR(120) NOT NULL, sks INT NOT NULL, nidn VARCHAR(20) NOT NULL, FOREIGN KEY (nidn) REFERENCES dosen(nidn) ON DELETE RESTRICT ON UPDATE RESTRICT) ENGINE=InnoDB;
CREATE TABLE krs (nim VARCHAR(20) NOT NULL, kode_mk VARCHAR(15) NOT NULL, semester VARCHAR(30) NOT NULL, nilai_angka DECIMAL(5,2) NULL, PRIMARY KEY(nim,kode_mk,semester), FOREIGN KEY(nim) REFERENCES mahasiswa(nim) ON DELETE RESTRICT, FOREIGN KEY(kode_mk) REFERENCES matakuliah(kode_mk) ON DELETE RESTRICT) ENGINE=InnoDB;
INSERT INTO mahasiswa VALUES ('2401010001','Andi Pratama','Informatika',2024),('2401010002','Bella Safitri','Informatika',2024),('2401010003','Candra Wibowo','Informatika',2024),('2402020004','Dian Permata','Sistem Informasi',2024),('2501010005','Eka Putra','Informatika',2025),('2502020006','Fajar Ramadhan','Sistem Informasi',2025),('2503030007','Gita Lestari','Teknik Komputer',2025),('2601010008','Hana Putri','Informatika',2026),('2601010009','Indra Wijaya','Informatika',2026),('2602020010','Jihan Rahma','Sistem Informasi',2026),('2603030011','Kevin Saputra','Teknik Komputer',2026),('2601010012','Laras Dewi','Informatika',2026);
INSERT INTO dosen VALUES ('D001','Dr. Arif Nugroho','arif@example.test'),('D002','Dr. Maya Sari','maya@example.test'),('D003','Budi Santoso, M.Kom.','budi@example.test'),('D004','Rina Hartati, M.Kom.','rina@example.test'),('D005','Dewi Anggraini, M.Kom.','dewi@example.test');
INSERT INTO matakuliah VALUES ('IF201','Basis Data',3,'D001'),('IF202','Struktur Data',4,'D002'),('IF203','Pemrograman Web',3,'D001'),('IF204','Jaringan Komputer',3,'D003'),('IF205','Kecerdasan Buatan',3,'D004'),('SI201','Analisis dan Perancangan Sistem',3,'D005');
INSERT INTO krs VALUES
('2401010001','IF201','2026-2027-ganjil',45),('2401010002','IF201','2026-2027-ganjil',92),('2401010003','IF201','2026-2027-ganjil',74),('2402020004','IF201','2026-2027-ganjil',52),('2501010005','IF201','2026-2027-ganjil',85),
('2401010002','IF202','2026-2027-ganjil',81),('2401010003','IF202','2026-2027-ganjil',70),('2501010005','IF202','2026-2027-ganjil',50),
('2401010002','IF203','2026-2027-ganjil',87),('2401010003','IF203','2026-2027-ganjil',79),('2501010005','IF203','2026-2027-ganjil',68),
('2401010001','IF204','2026-2027-ganjil',88),('2402020004','SI201','2026-2027-ganjil',83),('2502020006','SI201','2026-2027-ganjil',70),
('2401010001','IF205','2025-2026-genap',90),('2401010002','IF201','2025-2026-genap',88),('2401010003','IF202','2025-2026-genap',74),('2601010008','IF203','2026-2027-ganjil',NULL);
