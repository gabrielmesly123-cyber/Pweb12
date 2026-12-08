<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$user = require_login();

$branchFilter = $user['role_name'] === 'Admin Pusat' ? '' : ' WHERE b.branch_id=' . (int)$user['branch_id'];
$stats = [];
$stats['siswa'] = (int)$conn->query("SELECT COUNT(*) n FROM students s JOIN branches b ON b.branch_id=s.branch_id" . $branchFilter)->fetch_assoc()['n'];
$stats['kelas'] = (int)$conn->query("SELECT COUNT(*) n FROM classes c JOIN branches b ON b.branch_id=c.branch_id" . $branchFilter)->fetch_assoc()['n'];
$stats['menunggu'] = (int)$conn->query("SELECT COUNT(*) n FROM students s JOIN branches b ON b.branch_id=s.branch_id" . ($branchFilter ? $branchFilter . " AND s.status='Menunggu'" : " WHERE s.status='Menunggu'"))->fetch_assoc()['n'];
$stats['pendapatan'] = (float)$conn->query("SELECT COALESCE(SUM(amount),0) n FROM payments WHERE status='Diterima'")->fetch_assoc()['n'];
$announcements = $conn->query("SELECT * FROM announcements WHERE target_role='Semua' OR target_role='Siswa' ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Dashboard <?= e($user['role_name']) ?></h2>
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="card stat-card p-3"><div class="text-muted">Total Siswa</div><h2><?= $stats['siswa'] ?></h2></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card p-3"><div class="text-muted">Kelas Aktif</div><h2><?= $stats['kelas'] ?></h2></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card p-3"><div class="text-muted">Pendaftaran Menunggu</div><h2><?= $stats['menunggu'] ?></h2></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card p-3"><div class="text-muted">Pembayaran Terverifikasi</div><h2>Rp <?= number_format($stats['pendapatan'],0,',','.') ?></h2></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-8"><div class="card p-4"><h5>Pengumuman</h5>
  <?php foreach ($announcements as $a): ?>
  <div class="border-bottom py-2"><strong><?= e($a['title']) ?></strong><div class="text-muted small"><?= e($a['content']) ?></div></div>
  <?php endforeach; ?>
  </div></div>
  <div class="col-lg-4"><div class="card p-4"><h5>Akses Cepat</h5>
  <a class="btn btn-outline-primary w-100 mb-2" href="/Pweb12/modules/classes.php">Kelola / Lihat Kelas</a>
  <a class="btn btn-outline-primary w-100 mb-2" href="/Pweb12/modules/materials.php">Materi Pembelajaran</a>
  <a class="btn btn-outline-primary w-100" href="/Pweb12/modules/grades.php">Nilai Siswa</a>
  </div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
