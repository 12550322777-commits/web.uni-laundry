<?php
require_once 'config/database.php';require_once 'includes/auth.php';require_role(['admin','owner']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$address=trim($_POST['address']??'');
 if($name && $email){$s=$pdo->prepare("INSERT INTO users(name,email,password,role,phone,address) VALUES(?,?,?,'customer',?,?)");try{$s->execute([$name,$email,password_hash('password',PASSWORD_DEFAULT),$phone,$address]);$_SESSION['flash']='Pelanggan berhasil ditambahkan. Password awal: password.';}catch(PDOException $e){$_SESSION['flash']='Email sudah digunakan atau data tidak valid.';}}
 header('Location:customers.php');exit;
}
$rows=$pdo->query("SELECT id,name,email,phone,address FROM users WHERE role='customer' ORDER BY id DESC")->fetchAll();
$pageTitle='Data Pelanggan';include 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="page-title">Data Pelanggan</h2></div>
<div class="card p-4 mb-4"><h5>Tambah pelanggan</h5><form method="post" class="row g-3"><div class="col-md-3"><input class="form-control" name="name" placeholder="Nama pelanggan" required></div><div class="col-md-3"><input class="form-control" type="email" name="email" placeholder="Email untuk login" required></div><div class="col-md-2"><input class="form-control" name="phone" placeholder="No. HP"></div><div class="col-md-3"><input class="form-control" name="address" placeholder="Alamat"></div><div class="col-md-1"><button class="btn btn-primary w-100">Tambah</button></div></form><small class="muted mt-2">Akun pelanggan dibuat dengan password awal: password.</small></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Alamat</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= h($r['name']) ?></td><td><?= h($r['email']) ?></td><td><?= h($r['phone']) ?></td><td><?= h($r['address']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php include 'includes/footer.php'; ?>
