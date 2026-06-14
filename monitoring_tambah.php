<?php
require_once 'config/database.php'; require_once 'config/helpers.php'; require_login();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $uid=$_SESSION['user_id']; $lokasi=trim($_POST['lokasi_tempat_sampah']); $waktu=$_POST['waktu_monitoring']; $volume=(int)$_POST['volume_sampah']; $deskripsi=trim($_POST['deskripsi']); $foto=upload_foto($_FILES['foto_bukti']);
  if($lokasi===''||$waktu===''||$deskripsi==='') $error='Semua input wajib diisi.';
  elseif($volume<0||$volume>100) $error='Volume harus 0 sampai 100.';
  elseif($foto===null) $error='Foto bukti wajib diupload.';
  elseif($foto===false) $error='File harus jpg, jpeg, atau png.';
  else{ $status=status_by_volume($volume); $stmt=mysqli_prepare($conn,"INSERT INTO monitoring(user_id,lokasi_tempat_sampah,waktu_monitoring,volume_sampah,status_kondisi,deskripsi,foto_bukti) VALUES(?,?,?,?,?,?,?)"); mysqli_stmt_bind_param($stmt,'ississs',$uid,$lokasi,$waktu,$volume,$status,$deskripsi,$foto); mysqli_stmt_execute($stmt); header('Location: monitoring.php'); exit; }
}
include 'app/Views/layout_header.php'; ?>
<div class="card"><h1>Tambah Monitoring</h1><?php if($error): ?><div class="alert"><?= $error ?></div><?php endif; ?><form method="POST" enctype="multipart/form-data"><label>Lokasi Tempat Sampah</label><input class="input" name="lokasi_tempat_sampah" placeholder="Contoh: Taman Kota"><label>Waktu Monitoring</label><input class="input" type="datetime-local" name="waktu_monitoring"><label>Volume Sampah (%)</label><input class="input" type="number" min="0" max="100" name="volume_sampah"><label>Deskripsi</label><textarea name="deskripsi" rows="4" placeholder="Kondisi di lapangan"></textarea><label>Foto Bukti</label><input class="input" type="file" name="foto_bukti" accept=".jpg,.jpeg,.png"><button class="btn">Simpan</button></form></div>
<?php include 'app/Views/layout_footer.php'; ?>
