<?php
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BIMBINGKU</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/Pweb12/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="/Pweb12/dashboard.php">BIMBINGKU</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto">
        <?php if ($user): ?>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/classes.php">Kelas</a></li>
        <?php if (in_array($user['role_name'], ['Admin Pusat','Admin Cabang','Pengajar'], true)): ?>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/attendance.php">Presensi</a></li>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/grades.php">Nilai</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/materials.php">Materi</a></li>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/announcements.php">Pengumuman</a></li>
        <?php if (in_array($user['role_name'], ['Admin Pusat','Admin Cabang','Keuangan'], true)): ?>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/payments.php">Pembayaran</a></li>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/registrations.php">Pendaftaran</a></li>
        <?php endif; ?>
        <?php if (in_array($user['role_name'], ['Admin Pusat','Admin Cabang'], true)): ?>
        <li class="nav-item"><a class="nav-link" href="/Pweb12/modules/branches.php">Cabang</a></li>
        <?php endif; ?>
        <?php endif; ?>
      </ul>
      <?php if ($user): ?>
      <span class="text-white me-3 small"><?= e($user['name']) ?> · <?= e($user['role_name']) ?></span>
      <a class="btn btn-light btn-sm" href="/Pweb12/auth/logout.php">Keluar</a>
      <?php else: ?>
      <a class="btn btn-light btn-sm" href="/Pweb12/auth/login.php">Masuk</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container py-4">
