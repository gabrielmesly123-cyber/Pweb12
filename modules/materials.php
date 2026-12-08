<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/helpers.php';
$user=require_login();
$canUpload=in_array($user['role_name'],['Admin Pusat','Admin Cabang','Pengajar'],true);
if($_SERVER['REQUEST_METHOD']==='POST'&&$canUpload){
 verify_csrf();$title=trim($_POST['title']);$desc=trim($_POST['description']);$classId=(int)$_POST['class_id'];$category=trim($_POST['category']);
 if(isset($_FILES['file'])&&$_FILES['file']['error']===UPLOAD_ERR_OK){
  $allowed=['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/vnd.ms-powerpoint','application/vnd.openxmlformats-officedocument.presentationml.presentation','video/mp4'];
  $mime=mime_content_type($_FILES['file']['tmp_name']);
  if(!in_array($mime,$allowed,true)||$_FILES['file']['size']>20*1024*1024){$error='Format tidak diizinkan atau file lebih dari 20 MB.';}else{
   $ext=strtolower(pathinfo($_FILES['file']['name'],PATHINFO_EXTENSION));$name='material_'.bin2hex(random_bytes(8)).'.'.$ext;
   if(move_uploaded_file($_FILES['file']['tmp_name'],__DIR__.'/../uploads/materials/'.$name)){
    $stmt=$conn->prepare("INSERT INTO materials(class_id,title,description,file_path,category,uploaded_by) VALUES(?,?,?,?,?,?)");$stmt->bind_param('issssi',$classId,$title,$desc,$name,$category,$user['user_id']);$stmt->execute();flash('ok','Materi berhasil diunggah.');
   }
  }
 }
 redirect('/Pweb12/modules/materials.php');
}
$classes=$conn->query("SELECT * FROM classes WHERE status='Aktif'")->fetch_all(MYSQLI_ASSOC);
$rows=$conn->query("SELECT m.*,c.class_name FROM materials m JOIN classes c ON c.class_id=m.class_id ORDER BY m.upload_date DESC")->fetch_all(MYSQLI_ASSOC);
require __DIR__.'/../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3"><h3>Materi Pembelajaran</h3><?php if($canUpload):?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#materialModal">Unggah Materi</button><?php endif;?></div>
<?php if(!empty($error)):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><?php if(flash('ok')):?><div class="alert alert-success"><?=e(flash('ok'))?></div><?php endif;?>
<div class="row g-3"><?php foreach($rows as$r):?><div class="col-md-6"><div class="card p-3"><h5><?=e($r['title'])?></h5><div class="text-muted small"><?=e($r['class_name'])?> · <?=e($r['category'])?></div><p><?=e($r['description'])?></p><a class="btn btn-sm btn-outline-primary" href="/Pweb12/uploads/materials/<?=e($r['file_path'])?>" target="_blank">Unduh Materi</a></div></div><?php endforeach;?></div>
<?php if($canUpload):?><div class="modal fade" id="materialModal"><div class="modal-dialog"><form method="post" enctype="multipart/form-data" class="modal-content"><div class="modal-header"><h5>Unggah Materi</h5></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="mb-2"><label>Judul</label><input class="form-control" name="title" required></div><div class="mb-2"><label>Kelas</label><select class="form-select" name="class_id"><?php foreach($classes as$c):?><option value="<?=$c['class_id']?>"><?=e($c['class_name'])?></option><?php endforeach;?></select></div><div class="mb-2"><label>Kategori</label><input class="form-control" name="category" value="Umum"></div><div class="mb-2"><label>Deskripsi</label><textarea class="form-control" name="description"></textarea></div><div><label>File</label><input class="form-control" type="file" name="file" required></div></div><div class="modal-footer"><button class="btn btn-primary">Unggah</button></div></form></div></div><?php endif;?>
<?php require __DIR__.'/../includes/footer.php'; ?>
