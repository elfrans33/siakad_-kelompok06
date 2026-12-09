<?php
// Identifier SQL berasal hanya dari whitelist ini, bukan input pengguna.
function masterMeta($t){$all=[
'mahasiswa'=>['Mahasiswa','nim',['nim'=>'NIM','nama'=>'Nama','prodi'=>'Program Studi','angkatan'=>'Angkatan']],
'dosen'=>['Dosen','nidn',['nidn'=>'NIDN','nama_dosen'=>'Nama Dosen','email'=>'Email']],
'matakuliah'=>['Mata Kuliah','kode_mk',['kode_mk'=>'Kode MK','nama_mk'=>'Mata Kuliah','sks'=>'SKS','nidn'=>'Dosen Pengampu']]];return $all[$t]??null;}
function masterRows($t,$search){$like='%'.$search.'%';switch($t){case 'mahasiswa':return rows('SELECT * FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ? OR prodi LIKE ? OR CAST(angkatan AS CHAR) LIKE ? ORDER BY nim',array_fill(0,4,$like));case 'dosen':return rows('SELECT * FROM dosen WHERE nidn LIKE ? OR nama_dosen LIKE ? OR email LIKE ? ORDER BY nidn',array_fill(0,3,$like));case 'matakuliah': // Soal 2b
return rows('SELECT m.kode_mk,m.nama_mk,m.sks,m.nidn,d.nama_dosen FROM matakuliah m INNER JOIN dosen d ON d.nidn=m.nidn WHERE m.kode_mk LIKE ? OR m.nama_mk LIKE ? OR d.nama_dosen LIKE ? ORDER BY m.kode_mk',array_fill(0,3,$like));}return [];}
function teachingLoad($minimum=2){ // Soal 2d
return rows('SELECT d.nidn,d.nama_dosen,COUNT(m.kode_mk) AS jumlah_mk FROM dosen d INNER JOIN matakuliah m ON m.nidn=d.nidn GROUP BY d.nidn,d.nama_dosen HAVING COUNT(m.kode_mk)>=? ORDER BY jumlah_mk DESC,d.nidn',[$minimum]);}
function masterAction($t,$action){$meta=masterMeta($t);if(!$meta)throw new DomainException('Master tidak valid.');[$title,$pk,$fields]=$meta;$id=postv('id');if($action==='delete'){q("DELETE FROM $t WHERE $pk=?",[$id]);return;}
$v=[];foreach($fields as $f=>$label){$x=$action==='edit'&&$f===$pk?$id:postv($f);if($x==='')throw new DomainException($label.' wajib diisi.');if(strlen($x)>($f==='email'?150:($f==='nama_mk'?120:($f===$pk?($t==='matakuliah'?15:20):100))))throw new DomainException($label.' terlalu panjang.');$v[$f]=$x;}
if($t==='mahasiswa'&&(!ctype_digit($v['angkatan'])||(int)$v['angkatan']<1900||(int)$v['angkatan']>2100))throw new DomainException('Angkatan harus tahun 1900–2100.');
if($t==='dosen'&&!filter_var($v['email'],FILTER_VALIDATE_EMAIL))throw new DomainException('Email tidak valid.');
if($t==='matakuliah'&&(!ctype_digit($v['sks'])||(int)$v['sks']<1||(int)$v['sks']>24))throw new DomainException('SKS harus 1–24.');
if($action==='add'){q('INSERT INTO '.$t.' ('.implode(',',array_keys($v)).') VALUES ('.implode(',',array_fill(0,count($v),'?')).')',array_values($v));}elseif($action==='edit'){unset($v[$pk]);q('UPDATE '.$t.' SET '.implode(',',array_map(fn($f)=>$f.'=?',array_keys($v)))." WHERE $pk=?",[...array_values($v),$id]);}else throw new DomainException('Aksi tidak dikenal.');}
