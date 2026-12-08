<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/helpers.php';
$user=require_login();
$studentId=(int)($_GET['student_id']??0);
if($user['role_name']==='Siswa'){
 $row=$conn->query("SELECT student_id FROM students WHERE user_id=".(int)$user['user_id'])->fetch_assoc();
 $studentId=(int)($row['student_id']??0);
}
$data=$conn->query("SELECT s.*,b.branch_name,c.class_name,mc.card_number,mc.issue_date FROM students s LEFT JOIN branches b ON b.branch_id=s.branch_id LEFT JOIN classes c ON c.class_id=s.class_id LEFT JOIN member_cards mc ON mc.student_id=s.student_id WHERE s.student_id=$studentId")->fetch_assoc();
if(!$data)exit('Kartu siswa tidak ditemukan.');
$card=$data['card_number']?:('BK-'.date('Y').'-'.str_pad((string)$studentId,5,'0',STR_PAD_LEFT));
$qr='https://api.qrserver.com/v1/create-qr-code/?size=120x120&data='.urlencode($card);
require __DIR__.'/includes/header.php';
?>
<div class="d-flex justify-content-center"><div class="card p-4" style="width:420px"><h5>BIMBINGKU</h5><div class="d-flex gap-3"><div><img src="<?= $data['photo']?'/Pweb12/uploads/students/'.e($data['photo']):'https://placehold.co/100x100' ?>" style="width:100px;height:120px;object-fit:cover" onerror="this.src='https://placehold.co/100x100'"></div><div><strong><?=e($data['name'])?></strong><div>No. <?=e($card)?></div><div>Kelas: <?=e($data['class_name']??'-')?></div><div>Cabang: <?=e($data['branch_name']??'-')?></div></div><img src="<?=e($qr)?>" width="120" height="120"></div></div></div>
<div class="text-center mt-3"><button class="btn btn-primary" onclick="window.print()">Cetak Kartu</button></div>
<?php require __DIR__.'/includes/footer.php'; ?>
