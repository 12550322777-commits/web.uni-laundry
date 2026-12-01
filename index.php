<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$u=current_user(); $role=$u['role'];
$pageTitle='Dashboard';
include 'includes/header.php';
function scalar($pdo,$sql,$params=[]){$s=$pdo->prepare($sql);$s->execute($params);return (int)$s->fetchColumn();}
if($role==='customer'){
 $count=scalar($pdo,"SELECT COUNT(*) FROM transactions WHERE customer_id=?",[$u['id']]);
 $active=scalar($pdo,"SELECT COUNT(*) FROM transactions WHERE customer_id=? AND status<>'Selesai'",[$u['id']]);
 $compl=scalar($pdo,"SELECT COUNT(*) FROM complaints WHERE customer_id=?",[$u['id']]);
} else {
 $count=scalar($pdo,"SELECT COUNT(*) FROM transactions");
 $active=scalar($pdo,"SELECT COUNT(*) FROM transactions WHERE status<>'Selesai'");
 $compl=scalar($pdo,"SELECT COUNT(*) FROM complaints WHERE status<>'Selesai'");
 $income=scalar($pdo,"SELECT COALESCE(SUM(total),0) FROM transactions WHERE payment_status='Lunas'");
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><div class="text-secondary">Selamat datang di</div><h2 class="page-title mb-0">Dashboard Uni Laundry</h2></div><span class="badge badge-soft p-2"><?= h(ucfirst($role)) ?> area</span></div>
<div class="row g-3">
<?php
$cards = $role==='customer' ? [['Total pesanan',$count,'🧺'],['Pesanan diproses',$active,'⏳'],['Pengaduan saya',$compl,'📩']] : [['Total transaksi',$count,'🧾'],['Pesanan belum selesai',$active,'🫧'],['Pengaduan aktif',$compl,'📩'],['Pendapatan lunas','Rp '.number_format($income,0,',','.'),'💰']];
foreach($cards as $c): ?>
<div class="col-md-6 col-xl-3"><div class="card stat-card p-3 h-100"><div class="d-flex justify-content-between"><span class="muted"><?= h($c[0]) ?></span><span><?= $c[2] ?></span></div><h3 class="mt-2 mb-0"><?= h($c[1]) ?></h3></div></div>
<?php endforeach; ?>
</div>
<div class="row g-3 mt-2">
 <div class="col-lg-8"><div class="card p-4"><h5 class="fw-bold">Alur pelayanan</h5><div class="d-flex flex-wrap gap-2 mt-2"><?php foreach(['Terima pakaian','Timbang & catat','Cuci','Keringkan','Setrika','Siap diambil','Selesai'] as $x): ?><span class="badge badge-soft p-2"><?= h($x) ?></span><?php endforeach; ?></div><p class="muted mt-3 mb-0">Admin mencatat pesanan dan kondisi pakaian. Karyawan memperbarui status pengerjaan. Pelanggan dapat memantau status dan mengajukan pengaduan melalui sistem.</p></div></div>
 <div class="col-lg-4"><div class="card p-4"><h5 class="fw-bold">Akses cepat</h5>
 <?php if($role==='customer'): ?><a class="btn btn-primary w-100 mb-2" href="my_orders.php">Lihat pesanan saya</a><a class="btn btn-outline-primary w-100" href="complaints.php">Ajukan pengaduan</a>
 <?php else: ?><a class="btn btn-primary w-100 mb-2" href="transactions.php">Kelola transaksi</a><a class="btn btn-outline-primary w-100" href="reports.php">Lihat laporan</a><?php endif; ?>
 </div></div>
</div>
<?php include 'includes/footer.php'; ?>
