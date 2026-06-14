<?php
require_once 'config/database.php'; require_once 'config/helpers.php'; require_login();
$uid=$_SESSION['user_id']; $id=(int)($_GET['id']??0); $error='';
$stmt=mysqli_prepare($conn,"SELECT * FROM monitoring WHERE id=? AND user_id=?"); mysqli_stmt_bind_param($stmt,'ii',$id,$uid); mysqli_stmt_execute($stmt); $row=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)); if(!$row){die('Data tidak ditemukan.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
  $lokasi=trim($_POST['lokasi_tempat_sampah']); $waktu=$_POST['waktu_monitoring']; $volume=(int)$_POST['volume_sampah']; $deskripsi=trim($_POST['deskripsi']); $foto_lama=$row['foto_bukti']; $foto_baru=upload_foto($_FILES['foto_bukti']);
  if($lokasi===''||$waktu===''||$deskripsi==='') $error='Semua input wajib diisi.';
  elseif($volume<0||$volume>100) $error='Volume harus 0 sampai 100.';
  elseif($foto_baru===false) $error='File harus jpg, jpeg, atau png.';
  else{ $foto=$foto_baru ?: $foto_lama; if($foto_baru && file_exists("uploads/$foto_lama")) unlink("uploads/$foto_lama"); $status=status_by_volume($volume); $up=mysqli_prepare($conn,"UPDATE monitoring SET lokasi_tempat_sampah=?, waktu_monitoring=?, volume_sampah=?, status_kondisi=?, deskripsi=?, foto_bukti=? WHERE id=? AND user_id=?"); mysqli_stmt_bind_param($up,'ssisssii',$lokasi,$waktu,$volume,$status,$deskripsi,$foto,$id,$uid); mysqli_stmt_execute($up); header('Location: monitoring.php'); exit; }
}
include 'app/Views/layout_header.php'; ?>
<div class="card"><h1>Edit Monitoring</h1><?php if($error): ?><div class="alert"><?= $error ?></div><?php endif; ?><form method="POST" enctype="multipart/form-data"><label>Lokasi</label><input class="input" name="lokasi_tempat_sampah" value="<?= htmlspecialchars($row['lokasi_tempat_sampah']) ?>"><label>Waktu</label><input class="input" type="datetime-local" name="waktu_monitoring" value="<?= date('Y-m-d\TH:i', strtotime($row['waktu_monitoring'])) ?>"><label>Volume (%)</label><input class="input" type="number" min="0" max="100" name="volume_sampah" value="<?= $row['volume_sampah'] ?>"><label>Deskripsi</label><textarea name="deskripsi" rows="4"><?= htmlspecialchars($row['deskripsi']) ?></textarea><p>File lama: <a target="_blank" href="uploads/<?= $row['foto_bukti'] ?>"><?= $row['foto_bukti'] ?></a></p><label>Upload File Baru jika ingin mengganti</label><input class="input" type="file" name="foto_bukti" accept=".jpg,.jpeg,.png"><button class="btn">Update</button></form></div>
<?php include 'app/Views/layout_footer.php'; ?>
