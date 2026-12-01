<?php
require_once 'config/database.php';require_once 'includes/auth.php';require_role(['admin','owner']);
if($_SERVER['REQUEST_METHOD']==='POST'){$name=trim($_POST['name']??'');$price=(int)($_POST['price']??0);if($name&&$price>0){$s=$pdo->prepare("INSERT INTO services(name,price) VALUES(?,?)");$s->execute([$name,$price]);$_SESSION['flash']='Layanan berhasil ditambahkan.';}header('Location:services.php');exit;}
$rows=$pdo->query("SELECT * FROM services ORDER BY id")->fetchAll();$pageTitle='Layanan';include 'includes/header.php';
?>
<h2 class="page-title mb-3">Jenis Layanan dan Tarif</h2><div class="card p-4 mb-4"><form method="post" class="row g-2"><div class="col-md-6"><input class="form-control" name="name" placeholder="Nama layanan" required></div><div class="col-md-4"><input class="form-control" type="number" min="1" name="price" placeholder="Harga per kg (Rp)" required></div><div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div></form></div>
<div class="card p-3"><table class="table"><thead><tr><th>Layanan</th><th>Tarif per kg</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= h($r['name']) ?></td><td>Rp <?= number_format($r['price'],0,',','.') ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php include 'includes/footer.php'; ?>
