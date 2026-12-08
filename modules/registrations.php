<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/helpers.php';
$user=require_role(['Admin Pusat','Admin Cabang']);
if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf(); $id=(int)$_POST['student_id']; $status=$_POST['status'];
  $stmt=$conn->prepare("UPDATE students SET status=? WHERE student_id=?");
  $stmt->bind_param('si',$status,$id); $stmt->execute();
  if($status==='Diterima'){
    $data=$conn->query("SELECT s.*,c.class_id FROM students s LEFT JOIN classes c ON c.class_id=s.class_id WHERE s.student_id=$id")->fetch_assoc();
    if(!empty($data['class_id'])){
      $stmt=$conn->prepare("INSERT IGNORE INTO enrollments (student_id,class_id,status) VALUES (? ,?, 'Aktif')");
      $stmt->bind_param('ii',$id,$data['class_id']); $stmt->execute();
    }
  }
  flash('ok','Status pendaftaran diperbarui.');
  redirect('/Pweb12/modules/registrations.php');
}
$where=$user['role_name']==='Admin Pusat'?'':" WHERE s.branch_id=".(int)$user['branch_id'];
$rows=$conn->query("SELECT s.*,b.branch_name,c.class_name FROM students s LEFT JOIN branches b ON b.branch_id=s.branch_id LEFT JOIN classes c ON c.class_id=s.class_id$where ORDER BY s.registration_date DESC")->fetch_all(MYSQLI_ASSOC);
require __DIR__.'/../includes/header.php';
?>
<h3 class="mb-3">Pendaftaran Siswa</h3>
<?php if(flash('ok')):?><div class="alert alert-success"><?=e(flash('ok'))?></div><?php endif;?>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>No</th><th>Nama</th><th>Kontak</th><th>Cabang</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as$r):?><tr><td>REG-<?=str_pad((string)$r['student_id'],5,'0',STR_PAD_LEFT)?></td><td><?=e($r['name'])?><br><small><?=e($r['email'])?></small></td><td><?=e($r['phone'])?></td><td><?=e($r['branch_name']??'-')?></td><td><?=e($r['class_name']??'-')?></td><td><span class="badge <?= $r['status']==='Diterima'?'bg-success':($r['status']==='Ditolak'?'bg-danger':'bg-warning') ?>"><?=e($r['status'])?></span></td><td><form method="post" class="d-flex gap-1"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="student_id" value="<?=$r['student_id']?>"><select class="form-select form-select-sm" name="status"><option <?=$r['status']==='Menunggu'?'selected':''?>>Menunggu</option><option <?=$r['status']==='Diterima'?'selected':''?>>Diterima</option><option <?=$r['status']==='Ditolak'?'selected':''?>>Ditolak</option></select><button class="btn btn-sm btn-primary">Simpan</button></form></td></tr><?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
