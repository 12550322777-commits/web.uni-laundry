<?php
require_once 'config/database.php';require_once 'includes/auth.php';require_role(['admin','owner']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 $customer=(int)($_POST['customer_id']??0);$service=(int)($_POST['service_id']??0);$weight=(float)($_POST['weight']??0);$items=trim($_POST['items']??'');$condition=trim($_POST['condition_note']??'');$method=$_POST['payment_method']??'Tunai';
 $s=$pdo->prepare("SELECT price FROM services WHERE id=?");$s->execute([$service]);$price=$s->fetchColumn();
 if($customer&&$price&&$weight>0){$total=round($weight*$price);$code='UNI'.date('ymd').str_pad((string)random_int(1,9999),4,'0',STR_PAD_LEFT);$q=$pdo->prepare("INSERT INTO transactions(code,customer_id,service_id,weight,items,condition_note,total,payment_method) VALUES(?,?,?,?,?,?,?,?)");$q->execute([$code,$customer,$service,$weight,$items,$condition,$total,$method]);$_SESSION['flash']="Transaksi dibuat. Kode pesanan: $code";}else{$_SESSION['flash']='Periksa kembali data transaksi.';}
 header('Location:transactions.php');exit;
}
if(isset($_POST['update_status'])){$id=(int)$_POST['id'];$status=$_POST['status'];$allowed=['Menunggu antrean','Sedang dicuci','Dikeringkan','Disetrika','Selesai'];if(in_array($status,$allowed,true)){$s=$pdo->prepare("UPDATE transactions SET status=? WHERE id=?");$s->execute([$status,$id]);$_SESSION['flash']='Status pesanan diperbarui.';}header('Location:transactions.php');exit;}
if(isset($_POST['confirm_payment'])){$s=$pdo->prepare("UPDATE transactions SET payment_status='Lunas' WHERE id=?");$s->execute([(int)$_POST['id']]);$_SESSION['flash']='Pembayaran dikonfirmasi.';header('Location:transactions.php');exit;}
$customers=$pdo->query("SELECT id,name FROM users WHERE role='customer' ORDER BY name")->fetchAll();$services=$pdo->query("SELECT * FROM services ORDER BY name")->fetchAll();
$rows=$pdo->query("SELECT t.*,u.name customer,s.name service FROM transactions t JOIN users u ON u.id=t.customer_id JOIN services s ON s.id=t.service_id ORDER BY t.created_at DESC")->fetchAll();
$pageTitle='Transaksi';include 'includes/header.php';
?>
<h2 class="page-title mb-3">Transaksi Laundry</h2>
<div class="card p-4 mb-4"><h5 class="mb-3">Input pesanan baru</h5><form method="post" class="row g-3">
<div class="col-md-4"><label class="form-label">Pelanggan</label><select class="form-select" name="customer_id" required><option value="">Pilih pelanggan</option><?php foreach($customers as $c): ?><option value="<?= $c['id'] ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Jenis layanan</label><select class="form-select" name="service_id" required><option value="">Pilih layanan</option><?php foreach($services as $s): ?><option value="<?= $s['id'] ?>"><?= h($s['name']) ?> — Rp<?= number_format($s['price'],0,',','.') ?>/kg</option><?php endforeach; ?></select></div>
<div class="col-md-2"><label class="form-label">Berat (kg)</label><input class="form-control" name="weight" type="number" min=".1" step=".1" required></div>
<div class="col-md-2"><label class="form-label">Pembayaran</label><select class="form-select" name="payment_method"><option>Tunai</option><option>QRIS</option></select></div>
<div class="col-md-6"><label class="form-label">Jenis/jumlah item pakaian</label><input class="form-control" name="items" placeholder="Contoh: 3 kemeja, 2 celana"></div>
<div class="col-md-6"><label class="form-label">Catatan kondisi pakaian saat diterima</label><input class="form-control" name="condition_note" placeholder="Contoh: noda, sobek, kancing lepas"></div>
<div class="col-12"><button class="btn btn-primary">Simpan transaksi</button></div></form></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kode / Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><b><?= h($r['code']) ?></b><br><?= h($r['customer']) ?></td><td><?= h($r['service']) ?></td><td><?= h($r['weight']) ?> kg</td><td>Rp <?= number_format($r['total'],0,',','.') ?></td><td><form method="post" class="d-flex gap-1"><input type="hidden" name="id" value="<?= $r['id'] ?>"><select class="form-select form-select-sm" name="status"><?php foreach(['Menunggu antrean','Sedang dicuci','Dikeringkan','Disetrika','Selesai'] as $st): ?><option <?= $r['status']===$st?'selected':'' ?>><?= h($st) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-outline-primary" name="update_status" value="1">Simpan</button></form></td><td><?= h($r['payment_status']) ?><br><small><?= h($r['payment_method']) ?></small></td><td><?php if($r['payment_status']!=='Lunas'): ?><form method="post"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-success" name="confirm_payment" value="1">Konfirmasi</button></form><?php else: ?><span class="text-success small">Lunas</span><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include 'includes/footer.php'; ?>
