<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
$user = require_login();
$canManage = in_array($user['role_name'], ['Admin Pusat','Admin Cabang'], true);

if ($_SERVER['REQUEST_METHOD']==='POST' && $canManage) {
    verify_csrf();
    $branchId = $user['role_name']==='Admin Pusat' ? (int)$_POST['branch_id'] : (int)$user['branch_id'];
    $name = trim($_POST['class_name']);
    $teacherId = (int)$_POST['teacher_id'] ?: null;
    $day = trim($_POST['schedule_day']);
    $time = $_POST['schedule_time'] ?: null;
    $status = $_POST['status'];
    if (!empty($_POST['class_id'])) {
        $stmt=$conn->prepare("UPDATE classes SET class_name=?,branch_id=?,teacher_id=?,schedule_day=?,schedule_time=?,status=? WHERE class_id=?");
        $id=(int)$_POST['class_id']; $stmt->bind_param('siisssi',$name,$branchId,$teacherId,$day,$time,$status,$id);
    } else {
        $stmt=$conn->prepare("INSERT INTO classes (class_name,branch_id,teacher_id,schedule_day,schedule_time,status) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('siisss',$name,$branchId,$teacherId,$day,$time,$status);
    }
    $stmt->execute(); flash('ok','Data kelas berhasil disimpan.'); redirect('/Pweb12/modules/classes.php');
}
if (isset($_GET['delete']) && $canManage) {
    $id=(int)$_GET['delete']; $conn->query("DELETE FROM classes WHERE class_id=$id"); redirect('/Pweb12/modules/classes.php');
}
$branchSql = $user['role_name']==='Admin Pusat' ? '' : ' WHERE c.branch_id='.(int)$user['branch_id'];
$rows=$conn->query("SELECT c.*,b.branch_name,t.teacher_id,u.name teacher_name FROM classes c JOIN branches b ON b.branch_id=c.branch_id LEFT JOIN teachers t ON t.teacher_id=c.teacher_id LEFT JOIN users u ON u.user_id=t.user_id$branchSql ORDER BY c.class_name")->fetch_all(MYSQLI_ASSOC);
$branches=$conn->query("SELECT * FROM branches WHERE status='Aktif'")->fetch_all(MYSQLI_ASSOC);
$teachers=$conn->query("SELECT t.teacher_id,u.name FROM teachers t JOIN users u ON u.user_id=t.user_id")->fetch_all(MYSQLI_ASSOC);
require __DIR__.'/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Manajemen Kelas</h3><?php if($canManage): ?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal">Tambah Kelas</button><?php endif;?></div>
<?php if(flash('ok')):?><div class="alert alert-success"><?=e(flash('ok'))?></div><?php endif;?>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Kelas</th><th>Cabang</th><th>Pengajar</th><th>Jadwal</th><th>Status</th><?php if($canManage):?><th>Aksi</th><?php endif;?></tr></thead><tbody>
<?php foreach($rows as$r):?><tr><td><?=e($r['class_name'])?></td><td><?=e($r['branch_name'])?></td><td><?=e($r['teacher_name']??'-')?></td><td><?=e($r['schedule_day']?:'-')?> <?=e(substr($r['schedule_time']??'',0,5))?></td><td><span class="badge bg-success"><?=$r['status']?></span></td><?php if($canManage):?><td><a class="btn btn-sm btn-outline-danger" href="?delete=<?=$r['class_id']?>" onclick="return confirm('Hapus kelas?')">Hapus</a></td><?php endif;?></tr><?php endforeach;?>
</tbody></table></div></div>
<?php if($canManage):?>
<div class="modal fade" id="classModal"><div class="modal-dialog"><form method="post" class="modal-content">
<div class="modal-header"><h5 class="modal-title">Data Kelas</h5></div><div class="modal-body">
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="mb-2"><label>Nama Kelas</label><input class="form-control" name="class_name" required></div>
<?php if($user['role_name']==='Admin Pusat'):?><div class="mb-2"><label>Cabang</label><select class="form-select" name="branch_id"><?php foreach($branches as$b):?><option value="<?=$b['branch_id']?>"><?=e($b['branch_name'])?></option><?php endforeach;?></select></div><?php endif;?>
<div class="mb-2"><label>Pengajar</label><select class="form-select" name="teacher_id"><option value="">Belum ditentukan</option><?php foreach($teachers as$t):?><option value="<?=$t['teacher_id']?>"><?=e($t['name'])?></option><?php endforeach;?></select></div>
<div class="row"><div class="col"><label>Hari</label><input class="form-control" name="schedule_day"></div><div class="col"><label>Jam</label><input class="form-control" type="time" name="schedule_time"></div></div>
<div class="mt-2"><label>Status</label><select class="form-select" name="status"><option>Aktif</option><option>Selesai</option><option>Nonaktif</option></select></div>
</div><div class="modal-footer"><button class="btn btn-primary">Simpan</button></div></form></div></div>
<?php endif;?>
<?php require __DIR__.'/../includes/footer.php'; ?>
