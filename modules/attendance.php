<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/helpers.php';
$user=require_role(['Admin Pusat','Admin Cabang','Pengajar']);
$canRecord=in_array($user['role_name'],['Admin Pusat','Admin Cabang','Pengajar'],true);
$classId=(int)($_GET['class_id']??0);
$date=$_GET['date']??date('Y-m-d');
$where=$user['role_name']==='Admin Pusat'?'':" WHERE c.branch_id=".(int)$user['branch_id'];
$classes=$conn->query("SELECT c.* FROM classes c$where ORDER BY c.class_name")->fetch_all(MYSQLI_ASSOC);
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $classId=(int)$_POST['class_id']; $date=$_POST['date'];
 foreach(($_POST['status']??[]) as$id=>$status){
  $id=(int)$id; $stmt=$conn->prepare("INSERT INTO attendance(class_id,student_id,attendance_date,status,recorded_by) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),recorded_by=VALUES(recorded_by)");
  $stmt->bind_param('iissi', $classId,$id,$date,$status,$user['user_id']);
  $stmt->execute();
 }
 redirect("/Pweb12/modules/attendance.php?class_id=$classId&date=".urlencode($date));
}
$students=[];
if($classId){
 $students=$conn->query("SELECT s.student_id,s.name,a.status FROM enrollments e JOIN students s ON s.student_id=e.student_id LEFT JOIN attendance a ON a.student_id=s.student_id AND a.class_id=e.class_id AND a.attendance_date='$date' WHERE e.class_id=$classId AND e.status='Aktif' ORDER BY s.name")->fetch_all(MYSQLI_ASSOC);
}
require __DIR__.'/../includes/header.php';
?>
<h3 class="mb-3">Presensi Kelas</h3>
<form class="card card-body mb-3 row g-2" method="get"><div class="col-md-5"><label class="form-label">Kelas</label><select class="form-select" name="class_id" required><option value="">Pilih kelas</option><?php foreach($classes as$c):?><option value="<?=$c['class_id']?>" <?=$classId==$c['class_id']?'selected':''?>><?=e($c['class_name'])?></option><?php endforeach;?></select></div><div class="col-md-4"><label class="form-label">Tanggal</label><input class="form-control" type="date" name="date" value="<?=e($date)?>"></div><div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100">Tampilkan</button></div></form>
<?php if($classId):?>
<form method="post" class="card"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="class_id" value="<?=$classId?>"><input type="hidden" name="date" value="<?=e($date)?>">
<table class="table mb-0"><thead><tr><th>Nama Siswa</th><th>Status</th></tr></thead><tbody><?php foreach($students as$s):?><tr><td><?=e($s['name'])?></td><td><select class="form-select" name="status[<?=$s['student_id']?>]"><option <?=$s['status']==='Hadir'?'selected':''?>>Hadir</option><option <?=$s['status']==='Izin'?'selected':''?>>Izin</option><option <?=$s['status']==='Alfa'?'selected':''?>>Alfa</option></select></td></tr><?php endforeach;?></tbody></table>
<div class="p-3 text-end"><button class="btn btn-primary">Simpan Presensi</button></div></form><?php endif;?>
<?php require __DIR__.'/../includes/footer.php'; ?>
