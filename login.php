<?php
require_once 'config/database.php'; require_once 'config/helpers.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']); $password=$_POST['password'];
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Email tidak valid.';
  else{ $stmt=mysqli_prepare($conn,"SELECT id,nama,password FROM users WHERE email=?"); mysqli_stmt_bind_param($stmt,'s',$email); mysqli_stmt_execute($stmt); $res=mysqli_stmt_get_result($stmt); $user=mysqli_fetch_assoc($res);
    if($user && password_verify($password,$user['password'])){ $_SESSION['user_id']=$user['id']; $_SESSION['nama']=$user['nama']; header('Location: dashboard.php'); exit; } else $error='Email atau password salah.';
  }
}
include 'app/Views/layout_header.php'; ?>
<div class="card auth"><h1>Login Operator</h1><?php if($error): ?><div class="alert"><?= $error ?></div><?php endif; ?><form method="POST"><label>Email</label><input class="input" name="email"><label>Password</label><input class="input" type="password" name="password"><button class="btn">Login</button></form><p>Belum punya akun? <a href="register.php">Daftar</a></p></div>
<?php include 'app/Views/layout_footer.php'; ?>
