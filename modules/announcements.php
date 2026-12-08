<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/helpers.php';
$user=require_login();
$canManage=in_array($user['role_name'],['Admin Pusat','Admin Cabang'],true);
if($_SERVER['REQUEST_METHOD']==='POST'&&$canManage){
 verify_csrf();$title=trim($_POST['title']);$content=trim($_POST['content']);$target=$_POST['target_role'];
 $stmt=$conn->prepare("INSERT INTO announcements(title,content,target_role,created_by) VALUES(?,?,?,?)");$stmt->bind_param('sssi',$title,$content,$target,$user['user_id']);$stmt->execute();
 flash('ok','Pengumuman berhasil diterbitkan.');redirect('/Pweb12/modules/announcements.php');
}
$where=$user['role_name']==='Siswa'?" WHERE target_role IN ('Semua','Siswa')":($user['role_name']==='Pengajar'?" WHERE target_role IN ('Semua','Pengajar')":"");
$rows=$conn->query("SELECT a.*,u.name creator FROM announcements a LEFT JOIN users u ON u.user_id=a.created_by$where ORDER BY a.created_at DESC")->fetch_all(MYSQLI_ASSOC);
require __DIR__.'/../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3"><h3>Informasi & Pengumuman</h3><?php if($canManage):?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#announcementModal">Buat Pengumuman</button><?php endif;?></div>
<?php if(flash('ok')):?><div class="alert alert-success"><?=e(flash('ok'))?></div><?php endif;?>
<div class="row g-3"><?php foreach($rows as$r):?><div class="col-12"><div class="card p-3"><h5><?=e($r['title'])?></h5><div class="text-muted small"><?=e($r['target_role'])?> · <?=e($r['created_at'])?></div><p class="mt-2 mb-0"><?=nl2br(e($r['content']))?></p></div></div><?php endforeach;?></div>
<?php if($canManage):?><div class="modal fade" id="announcementModal"><div class="modal-dialog"><form method="post" class="modal-content"><div class="modal-header"><h5>Pengumuman Baru</h5></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="mb-2"><label>Judul</label><input class="form-control" name="title" required></div><div class="mb-2"><label>Target</label><select class="form-select" name="target_role"><option>Semua</option><option>Siswa</option><option>Pengajar</option><option>Admin Cabang</option><option>Keuangan</option></select></div><div><label>Isi</label><textarea class="form-control" name="content" rows="5" required></textarea></div></div><div class="modal-footer"><button class="btn btn-primary">Terbitkan</button></div></form></div></div><?php endif;?>
<?php require __DIR__.'/../includes/footer.php'; ?>
