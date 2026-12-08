<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
if (!empty($_SESSION['user'])) redirect('/Pweb12/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT u.user_id,u.name,u.email,u.password,u.branch_id,r.role_name,u.status FROM users u JOIN roles r ON r.role_id=u.role_id WHERE u.email=?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user || $user['status'] !== 'Aktif' || !password_verify($password, $user['password'])) {
        $error = 'Email atau password salah.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => (int)$user['user_id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'branch_id' => $user['branch_id'] ? (int)$user['branch_id'] : null,
            'role_name' => $user['role_name']
        ];
        redirect('/Pweb12/dashboard.php');
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5 col-lg-4">
    <div class="card p-4 mt-5">
      <h3 class="text-center mb-3">Masuk BIMBINGKU</h3>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
        <button class="btn btn-primary w-100">Masuk</button>
      </form>
      <a class="text-center d-block mt-3" href="/Pweb12/register.php">Daftar sebagai siswa</a>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
