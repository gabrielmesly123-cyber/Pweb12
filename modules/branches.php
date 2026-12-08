<?php
require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/helpers.php';
$user=require_role(['Admin Pusat','Admin Cabang']);
$canManage=$user['role_name']==='Admin Pusat';
if($_SERVER['REQUEST_METHOD']==='POST'&&$canManage){
 verify_csrf();$name=trim($_POST['branch_name']);$address=trim($_POST['address']);$phone=trim($_POST['phone']);$email=trim($_POST['email']);$status=$_POST['status'];
 if(!empty($_POST['branch_id'])){$id=(int)$_POST['branch_id'];$stmt=$conn->prepare("UPDATE branches SET branch_name=?,address=?,phone=?,email=?,status=? WHERE branch_id=?");$stmt->bind_param('sssssi',$name,$address,$phone,$email,$status,$id);}else{$stmt=$conn->prepare("INSERT INTO branches(branch_name,address,phone,email,status) VALUES(?,?,?,?,?)");$stmt->bind_param('sssss',$name,$address,$phone,$email,$status);}
 $stmt->execute();redirect('/Pweb12/modules/branches.php');
}
$rows=$conn->query("SELECT * FROM branches ORDER BY branch_name")->fetch_all(MYSQLI_ASSOC);
require __DIR__.'/../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3"><h3>Manajemen Cabang</h3><?php if($canManage):?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#branchModal">Tambah Cabang</button><?php endif;?></div>
<div class="row g-3"><?php foreach($rows as$r):?><div class="col-md-6"><div class="card p-3"><h5><?=e($r['branch_name'])?></h5><div><?=e($r['address'])?></div><div class="text-muted"><?=e($r['phone'])?> · <?=e($r['email'])?></div><span class="badge bg-success mt-2"><?=$r['status']?></span></div></div><?php endforeach;?></div>
<?php if($canManage):?><div class="modal fade" id="branchModal"><div class="modal-dialog"><form method="post" class="modal-content"><div class="modal-header"><h5>Data Cabang</h5></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="mb-2"><label>Nama Cabang</label><input class="form-control" name="branch_name" required></div><div class="mb-2"><label>Alamat</label><textarea class="form-control" name="address"></textarea></div><div class="mb-2"><label>Telepon</label><input class="form-control" name="phone"></div><div class="mb-2"><label>Email</label><input class="form-control" type="email" name="email"></div><div><label>Status</label><select class="form-select" name="status"><option>Aktif</option><option>Nonaktif</option></select></div></div><div class="modal-footer"><button class="btn btn-primary">Simpan</button></div></form></div></div><?php endif;?>
<?php require __DIR__.'/../includes/footer.php'; ?>
