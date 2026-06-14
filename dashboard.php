<?php
require_once 'config/database.php'; require_once 'config/helpers.php'; require_login();
$uid=$_SESSION['user_id'];
function count_status($conn,$uid,$status=null){
  if($status){$stmt=mysqli_prepare($conn,"SELECT COUNT(*) c FROM monitoring WHERE user_id=? AND status_kondisi=?"); mysqli_stmt_bind_param($stmt,'is',$uid,$status);} 
  else {$stmt=mysqli_prepare($conn,"SELECT COUNT(*) c FROM monitoring WHERE user_id=?"); mysqli_stmt_bind_param($stmt,'i',$uid);} 
  mysqli_stmt_execute($stmt); return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['c'];
}
$total=count_status($conn,$uid); $kosong=count_status($conn,$uid,'Kosong'); $penuh=count_status($conn,$uid,'Penuh'); $overflow=count_status($conn,$uid,'Overflow');
$stmt=mysqli_prepare($conn,"SELECT * FROM monitoring WHERE user_id=? ORDER BY waktu_monitoring DESC LIMIT 5"); mysqli_stmt_bind_param($stmt,'i',$uid); mysqli_stmt_execute($stmt); $latest=mysqli_stmt_get_result($stmt);
include 'app/Views/layout_header.php'; ?>
<h1>Dashboard</h1><p>Selamat datang, <b><?= htmlspecialchars($_SESSION['nama']) ?></b></p>
<div class="grid"><div class="stat">Total Monitoring<h2><?= $total ?></h2></div><div class="stat">Kosong<h2><?= $kosong ?></h2></div><div class="stat">Penuh<h2><?= $penuh ?></h2></div><div class="stat">Overflow<h2><?= $overflow ?></h2></div></div>
<div class="card"><h2>Data Monitoring Terbaru</h2><a class="btn" href="monitoring_tambah.php">+ Tambah Monitoring</a><br><br><div class="table-wrap"><table class="table"><tr><th>Lokasi</th><th>Waktu</th><th>Volume</th><th>Status</th></tr><?php while($r=mysqli_fetch_assoc($latest)): ?><tr><td><?= htmlspecialchars($r['lokasi_tempat_sampah']) ?></td><td><?= $r['waktu_monitoring'] ?></td><td><?= $r['volume_sampah'] ?>%</td><td><span class="badge <?= $r['status_kondisi'] ?>"><?= $r['status_kondisi'] ?></span></td></tr><?php endwhile; ?></table></div></div>
<?php include 'app/Views/layout_footer.php'; ?>
