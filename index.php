<?php
session_start();
$_SESSION['csrf']??=bin2hex(random_bytes(32));
require __DIR__.'/config/config.php';
require __DIR__.'/app/helpers.php';
foreach(['master','krs','statistik'] as $m)require __DIR__.'/app/models/'.$m.'.php';
$page=getv('page','dashboard');$pages=['dashboard'=>'Dashboard','mahasiswa'=>'Mahasiswa','dosen'=>'Dosen','matakuliah'=>'Mata Kuliah','krs'=>'KRS & Nilai','statistik'=>'Statistik MK','akademik'=>'Akademik Mhs'];if(!isset($pages[$page]))$page='dashboard';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $params=[];
 try{if(!hash_equals($_SESSION['csrf'],postv('csrf')))throw new DomainException('Sesi tidak valid. Muat ulang halaman.');$a=postv('action');
 if(masterMeta($page))masterAction($page,$a);
 elseif($page==='krs'){$params=['nim'=>postv('nim'),'semester'=>postv('semester'),'mk'=>postv('mk_view'),'mode'=>postv('mode')];krsAction($a,postv('nim'),postv('semester'),postv('kode_mk'));}
 else throw new DomainException('Aksi tidak tersedia.');flash('ok','Perubahan berhasil disimpan.');
 }catch(DomainException $ex){flash('error',$ex->getMessage());}catch(PDOException $ex){$code=(int)($ex->errorInfo[1]??0);flash('error',match($code){1062=>'Data dengan kunci tersebut sudah ada.',1451=>'Data tidak dapat dihapus karena masih memiliki relasi (KRS atau mata kuliah pengampu).',1452=>'Data terkait tidak ditemukan. Pilih data yang valid.',default=>'Operasi database gagal. Periksa data dan koneksi.'});}catch(Throwable $ex){flash('error','Operasi gagal. Silakan coba kembali.');}go($page,$params);
}
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($pages[$page])?> | SiAkad</title><link rel="stylesheet" href="public/style.css"></head><body><header><a class="brand" href="index.php"><span class="logo">S</span><div>SiAkad<small>SISTEM INFORMASI AKADEMIK</small></div></a><div class="account"><span class="dot"></span> Admin Prodi <small> / Demo lokal</small></div></header><div class="shell"><aside><div class="navlabel">WORKSPACE</div><?php foreach($pages as $p=>$title): if($p==='mahasiswa')echo '<div class="navlabel section">MASTER DATA</div>'; if($p==='krs')echo '<div class="navlabel section">AKADEMIK</div>';?><a class="nav <?=$p===$page?'active':''?>" href="<?=e(linkto($p))?>"><span class="navicon"><?=e(['dashboard'=>'▦','mahasiswa'=>'◉','dosen'=>'♙','matakuliah'=>'▤','krs'=>'☷','statistik'=>'▥','akademik'=>'◇'][$p])?></span><?=e($title)?></a><?php endforeach;?><div class="sidebarfoot">BDL • Kelompok 06<br><span>Semester 2026/2027</span></div></aside><main><?php if(isset($_SESSION['flash'])){[$t,$msg]=$_SESSION['flash'];unset($_SESSION['flash']);echo '<div role="alert" class="alert '.e($t).'">'.e($msg).'</div>';}try{require __DIR__.'/app/views/'.(masterMeta($page)?'master':$page).'.php';}catch(PDOException $ex){echo '<div class="alert error">Query gagal. Periksa kecocokan skema database resmi dengan konfigurasi aplikasi.</div>';}?><footer>SiAkad · Mini Project Basis Data Lanjut · Kelompok 6</footer></main></div><script src="public/app.js"></script></body></html>
