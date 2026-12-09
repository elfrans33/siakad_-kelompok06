<?php
const TANGGAL_ACUAN = '2026-11-13';
const SEMESTER_AKTIF = '2026-2027-ganjil';
const BATAS_SKS = 24;
const BATAS_LULUS = 55;
$local = __DIR__.'/local.php';
if (!is_file($local)) { http_response_code(503); exit('Salin config/local.example.php menjadi config/local.php, lalu sesuaikan koneksi database.'); }
$c = require $local;
try { $db = new PDO('mysql:host='.$c['host'].';port='.$c['port'].';dbname='.$c['database'].';charset=utf8mb4', $c['user'], $c['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
catch (PDOException $e) { http_response_code(503); exit('Koneksi database gagal. Pastikan MySQL aktif, database telah diimpor, dan config/local.php benar.'); }
