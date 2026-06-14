<?php
require_once 'config/database.php'; require_once 'config/helpers.php'; require_login();
$uid=$_SESSION['user_id'];
$stmt=mysqli_prepare($conn,"SELECT * FROM monitoring WHERE user_id=? ORDER BY waktu_monitoring DESC"); mysqli_stmt_bind_param($stmt,'i',$uid); mysqli_stmt_execute($stmt); $data=mysqli_stmt_get_result($stmt);
include 'app/Views/layout_header.php'; ?>
<div class="card"><h1>Data Monitoring Sampah</h1><a class="btn" href="monitoring_tambah.php">+ Tambah Data</a><br><br><div class="table-wrap"><table class="table"><tr><th>Lokasi</th><th>Waktu</th><th>Volume</th><th>Status</th><th>Deskripsi</th><th>File Bukti</th><th>Aksi</th></tr><?php while($r=mysqli_fetch_assoc($data)): ?><tr><td><?= htmlspecialchars($r['lokasi_tempat_sampah']) ?></td><td><?= $r['waktu_monitoring'] ?></td><td><?= $r['volume_sampah'] ?>%</td><td><span class="badge <?= $r['status_kondisi'] ?>"><?= $r['status_kondisi'] ?></span></td><td><?= htmlspecialchars($r['deskripsi']) ?></td><td><a target="_blank" href="uploads/<?= $r['foto_bukti'] ?>">Lihat File</a></td><td class="actions"><a class="btn secondary" href="monitoring_edit.php?id=<?= $r['id'] ?>">Edit</a><a class="btn danger" onclick="return confirm('Hapus data ini?')" href="monitoring_hapus.php?id=<?= $r['id'] ?>">Hapus</a></td></tr><?php endwhile; ?></table></div></div>
<?php include 'app/Views/layout_footer.php'; ?>
