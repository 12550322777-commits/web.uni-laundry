<?php
require_once 'config/database.php'; require_once 'includes/auth.php';
if(!empty($_SESSION['user'])){header('Location:index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??'');$password=$_POST['password']??'';
 $s=$pdo->prepare("SELECT id,name,email,password,role FROM users WHERE email=? AND active=1");$s->execute([$email]);$row=$s->fetch();
 if($row && password_verify($password,$row['password'])){unset($row['password']);$_SESSION['user']=$row;header('Location:index.php');exit;}
 $error='Email atau password tidak sesuai.';
}
$pageTitle='Login'; include 'includes/header.php';
?>
<div class="login-wrap"><div class="card p-4 p-md-5"><div class="text-center mb-4"><div style="font-size:42px">🧺</div><h2 class="page-title">Masuk Uni Laundry</h2><p class="muted">Silakan masuk sesuai akun Anda.</p></div>
<?php if($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-primary w-100">Login</button></form>
<hr><div class="small muted"><b>Akun demo setelah import database:</b><br>Admin: admin@unilaundry.test / password<br>Pelanggan: pelanggan@unilaundry.test / password<br>Pemilik: pemilik@unilaundry.test / password</div></div></div>
<?php include 'includes/footer.php'; ?>
