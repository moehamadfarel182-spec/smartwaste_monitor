<?php
require_once 'config/database.php'; require_once 'config/helpers.php'; require_login();
$uid=$_SESSION['user_id']; $id=(int)($_GET['id']??0);
$stmt=mysqli_prepare($conn,"SELECT foto_bukti FROM monitoring WHERE id=? AND user_id=?"); mysqli_stmt_bind_param($stmt,'ii',$id,$uid); mysqli_stmt_execute($stmt); $row=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if($row){ if(file_exists('uploads/'.$row['foto_bukti'])) unlink('uploads/'.$row['foto_bukti']); $del=mysqli_prepare($conn,"DELETE FROM monitoring WHERE id=? AND user_id=?"); mysqli_stmt_bind_param($del,'ii',$id,$uid); mysqli_stmt_execute($del); }
header('Location: monitoring.php'); exit;
?>
