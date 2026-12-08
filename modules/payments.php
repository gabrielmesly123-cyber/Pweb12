<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/helpers.php';
$user=require_role(['Admin Pusat','Admin Cabang','Keuangan']);
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $id=(int)$_POST['payment_id']; $status=$_POST['status'];
 $stmt=$conn->prepare("UPDATE payments SET status=?,verified_by=?,verified_at=NOW() WHERE payment_id=?");
 $stmt->bind_param('sii',$status,$user['user_id'],$id); $stmt->execute();
 flash('ok','Status pembayaran diperbarui.'); redirect('/Pweb12/modules/payments.php');
}
$rows=$conn->query("SELECT p.*,s.name student_name,c.class_name,u.name verifier FROM payments p JOIN students s ON s.student_id=p.student_id LEFT JOIN classes c ON c.class_id=p.class_id LEFT JOIN users u ON u.user_id=p.verified_by ORDER BY p.payment_id DESC")->fetch_all(MYSQLI_ASSOC);
require __DIR__.'/../includes/header.php';
?>
<h3 class="mb-3">Verifikasi Pembayaran</h3><?php if(flash('ok')):?><div class="alert alert-success"><?=e(flash('ok'))?></div><?php endif;?>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Siswa</th><th>Kelas</th><th>Jumlah</th><th>Tanggal</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as$r):?><tr><td><?=e($r['student_name'])?></td><td><?=e($r['class_name']??'-')?></td><td>Rp <?=number_format((float)$r['amount'],0,',','.')?></td><td><?=e($r['payment_date'])?></td><td><?= $r['proof_file']?'<a href="/Pweb12/uploads/payments/'.e($r['proof_file']).'" target="_blank">Lihat</a>':'-' ?></td><td><?=$r['status']?></td><td><form method="post" class="d-flex gap-1"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="payment_id" value="<?=$r['payment_id']?>"><select class="form-select form-select-sm" name="status"><option>Menunggu</option><option>Diterima</option><option>Ditolak</option></select><button class="btn btn-sm btn-primary">Simpan</button></form></td></tr><?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
