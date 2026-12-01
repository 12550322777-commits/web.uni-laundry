<?php
require_once 'config/database.php';require_once 'includes/auth.php';require_role(['customer']);
$s=$pdo->prepare("SELECT t.*,s.name service FROM transactions t JOIN services s ON s.id=t.service_id WHERE customer_id=? ORDER BY created_at DESC");$s->execute([current_user()['id']]);$rows=$s->fetchAll();$pageTitle='Pesanan Saya';include 'includes/header.php';
?>
<h2 class="page-title mb-3">Pesanan Saya</h2><div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Kode</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status cucian</th><th>Pembayaran</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= h($r['code']) ?></td><td><?= h($r['service']) ?></td><td><?= h($r['weight']) ?> kg</td><td>Rp <?= number_format($r['total'],0,',','.') ?></td><td><span class="badge badge-soft"><?= h($r['status']) ?></span></td><td><?= h($r['payment_status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="complaints.php?transaction=<?= $r['id'] ?>">Ajukan keluhan</a></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php include 'includes/footer.php'; ?>
