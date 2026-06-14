<?php
require_once 'config/database.php'; require_once 'config/helpers.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama=trim($_POST['nama']); $email=trim($_POST['email']); $password=$_POST['password'];
  if($nama===''||$email===''||$password==='') $error='Semua field wajib diisi.';
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Format email tidak valid.';
  elseif(strlen($password)<6) $error='Password minimal 6 karakter.';
  else{
    $cek=mysqli_prepare($conn,"SELECT id FROM users WHERE email=?"); mysqli_stmt_bind_param($cek,'s',$email); mysqli_stmt_execute($cek); mysqli_stmt_store_result($cek);
    if(mysqli_stmt_num_rows($cek)>0) $error='Email sudah terdaftar.';
    else{ $hash=password_hash($password,PASSWORD_DEFAULT); $stmt=mysqli_prepare($conn,"INSERT INTO users(nama,email,password) VALUES(?,?,?)"); mysqli_stmt_bind_param($stmt,'sss',$nama,$email,$hash); mysqli_stmt_execute($stmt); header('Location: login.php'); exit; }
  }
}
include 'app/Views/layout_header.php'; ?>
<div class="card auth"><h1>Daftar Operator</h1><?php if($error): ?><div class="alert"><?= $error ?></div><?php endif; ?><form method="POST"><label>Nama</label><input class="input" name="nama"><label>Email</label><input class="input" name="email"><label>Password</label><input class="input" type="password" name="password"><button class="btn">Daftar</button></form><p>Sudah punya akun? <a href="login.php">Login</a></p></div>
<?php include 'app/Views/layout_footer.php'; ?>
