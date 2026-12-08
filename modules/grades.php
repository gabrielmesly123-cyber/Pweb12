<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/helpers.php';
$user=require_login();
$canManage=in_array($user['role_name'],['Admin Pusat','Admin Cabang','Pengajar'],true);
$classId=(int)($_GET['class_id']??0);
$where=$user['role_name']==='Admin Pusat'?'':" WHERE c.branch_id=".(int)$user['branch_id'];
$classes=$conn->query("SELECT c.* FROM classes c$where ORDER BY c.class_name")->fetch_all(MYSQLI_ASSOC);
if($_SERVER['REQUEST_METHOD']==='POST'&&$canManage){
 verify_csrf(); $classId=(int)$_POST['class_id'];
 foreach(($_POST['grade']??[]) as$id=>$g){
  $id=(int)$id;$assignment=(float)$g['assignment'];$quiz=(float)$g['quiz'];$exam=(float)$g['exam'];$final=($assignment*.2)+($quiz*.3)+($exam*.5);$remark=trim($g['remark']);
  $stmt=$conn->prepare("INSERT INTO grades(class_id,student_id,assignment_score,quiz_score,exam_score,final_score,remark) VALUES(?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE assignment_score=VALUES(assignment_score),quiz_score=VALUES(quiz_score),exam_score=VALUES(exam_score),final_score=VALUES(final_score),remark=VALUES(remark)");
  $stmt->bind_param('iidddds',$classId,$id,$assignment,$quiz,$exam,$final,$remark);$stmt->execute();
 }
 redirect("/Pweb12/modules/grades.php?class_id=$classId");
}
$rows=[];
if($classId){
 $rows=$conn->query("SELECT s.student_id,s.name,g.assignment_score,g.quiz_score,g.exam_score,g.final_score,g.remark FROM enrollments e JOIN students s ON s.student_id=e.student_id LEFT JOIN grades g ON g.student_id=s.student_id AND g.class_id=e.class_id WHERE e.class_id=$classId AND e.status='Aktif' ORDER BY s.name")->fetch_all(MYSQLI_ASSOC);
}
require __DIR__.'/../includes/header.php';
?>
<h3 class="mb-3">Nilai Siswa</h3>
<form class="card card-body mb-3 row g-2" method="get"><div class="col-md-9"><select class="form-select" name="class_id" required><option value="">Pilih kelas</option><?php foreach($classes as$c):?><option value="<?=$c['class_id']?>" <?=$classId==$c['class_id']?'selected':''?>><?=e($c['class_name'])?></option><?php endforeach;?></select></div><div class="col-md-3"><button class="btn btn-primary w-100">Tampilkan</button></div></form>
<?php if($classId):?><form method="post" class="card"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="class_id" value="<?=$classId?>">
<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Siswa</th><th>Tugas</th><th>Kuis</th><th>Ujian</th><th>Akhir</th><th>Catatan</th></tr></thead><tbody><?php foreach($rows as$r):?><tr><td><?=e($r['name'])?></td><td><input class="form-control" type="number" step="0.01" min="0" max="100" name="grade[<?=$r['student_id']?>][assignment]" value="<?=$r['assignment_score']??0?>"></td><td><input class="form-control" type="number" step="0.01" min="0" max="100" name="grade[<?=$r['student_id']?>][quiz]" value="<?=$r['quiz_score']??0?>"></td><td><input class="form-control" type="number" step="0.01" min="0" max="100" name="grade[<?=$r['student_id']?>][exam]" value="<?=$r['exam_score']??0?>"></td><td><?=number_format((float)($r['final_score']??0),2)?></td><td><input class="form-control" name="grade[<?=$r['student_id']?>][remark]" value="<?=e($r['remark']??'')?>"></td></tr><?php endforeach;?></tbody></table></div><?php if($canManage):?><div class="p-3 text-end"><button class="btn btn-primary">Simpan Nilai</button></div><?php endif;?></form><?php endif;?>
<?php require __DIR__.'/../includes/footer.php'; ?>
