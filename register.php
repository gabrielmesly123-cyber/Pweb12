<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$success = '';
$error = '';
$branches = $conn->query("SELECT branch_id,branch_name FROM branches WHERE status='Aktif' ORDER BY branch_name")->fetch_all(MYSQLI_ASSOC);
$classes = $conn->query("SELECT class_id,class_name,branch_id FROM classes WHERE status='Aktif' ORDER BY class_name")->fetch_all(MYSQLI_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $birth = $_POST['birth_date'] ?: null;
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $branchId = (int)($_POST['branch_id'] ?? 0);
    $classId = (int)($_POST['class_id'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    if (!$name || !$phone || !$email || !$branchId || !$classId) $error = 'Lengkapi seluruh data wajib.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Format email tidak valid.';
    if (!$error && (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK)) $error = 'Foto wajib diunggah.';
    if (!$error) {
        $allowed = ['image/jpeg','image/png'];
        $mime = mime_content_type($_FILES['photo']['tmp_name']);
        if (!in_array($mime, $allowed, true)) $error = 'Foto harus berformat JPG atau PNG.';
        elseif ($_FILES['photo']['size'] > 2*1024*1024) $error = 'Ukuran foto maksimal 2 MB.';
    }
    if (!$error) {
        $proofName = null;
        if (!empty($_FILES['payment_proof']['name']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
            $proofMime = mime_content_type($_FILES['payment_proof']['tmp_name']);
            if (!in_array($proofMime, ['application/pdf','image/jpeg','image/png'], true) || $_FILES['payment_proof']['size'] > 4*1024*1024) {
                $error = 'Bukti harus PDF/JPG/PNG maksimal 4 MB.';
            } else {
                $ext = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
                $proofName = 'proof_' . bin2hex(random_bytes(8)) . '.' . $ext;
                if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], __DIR__ . '/uploads/payments/' . $proofName)) $error = 'Gagal mengunggah bukti.';
            }
        }
    }
    if (!$error) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $photoName = 'student_' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/uploads/students/' . $photoName)) {
            $error = 'Gagal menyimpan foto.';
        } else {
            $stmt = $conn->prepare("INSERT INTO students (name,birth_date,address,phone,email,branch_id,class_id,photo,payment_proof,registration_date,status,notes) VALUES (?,?,?,?,?,?,?,?,?,NOW(),'Menunggu',?)");
            $stmt->bind_param('sssssiisss', $name,$birth,$address,$phone,$email,$branchId,$classId,$photoName,$proofName,$notes);
            $stmt->execute();
            $success = 'Pendaftaran berhasil! Nomor registrasi: REG-' . str_pad((string)$stmt->insert_id, 5, '0', STR_PAD_LEFT);
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card p-4"><h3>Pendaftaran Siswa Baru</h3>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input class="form-control" name="name" required></div>
<div class="col-md-6"><label class="form-label">Tanggal Lahir</label><input class="form-control" type="date" name="birth_date"></div>
<div class="col-md-6"><label class="form-label">Email *</label><input class="form-control" type="email" name="email" required></div>
<div class="col-md-6"><label class="form-label">Nomor HP *</label><input class="form-control" name="phone" required></div>
<div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control" name="address"></textarea></div>
<div class="col-md-6"><label class="form-label">Cabang *</label><select class="form-select" name="branch_id" id="branchSelect" required><option value="">Pilih cabang</option><?php foreach($branches as $b): ?><option value="<?= $b['branch_id'] ?>"><?= e($b['branch_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Kelas *</label><select class="form-select" name="class_id" id="classSelect" required><option value="">Pilih kelas</option><?php foreach($classes as $c): ?><option data-branch="<?= $c['branch_id'] ?>" value="<?= $c['class_id'] ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Foto (JPG/PNG, maks. 2 MB) *</label><input class="form-control" type="file" name="photo" accept=".jpg,.jpeg,.png" required></div>
<div class="col-md-6"><label class="form-label">Bukti Pembayaran (opsional)</label><input class="form-control" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"></div>
<div class="col-12"><label class="form-label">Catatan</label><textarea class="form-control" name="notes"></textarea></div>
</div><button class="btn btn-primary mt-3">Daftar Sekarang</button></form></div></div></div>
<script>
const branch=document.querySelector('#branchSelect'), klass=document.querySelector('#classSelect');
branch.addEventListener('change',()=>{[...klass.options].forEach(o=>{if(!o.value)return;o.hidden=o.dataset.branch!==branch.value})});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
