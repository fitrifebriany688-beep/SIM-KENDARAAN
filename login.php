<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/config/auth.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - SIM Kendaraan Dinas</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head>
<body class="login-bg"><div class="container"><div class="row justify-content-center align-items-center min-vh-100"><div class="col-md-5 col-lg-4"><div class="card shadow-lg border-0"><div class="card-body p-4 p-md-5"><div class="text-center mb-4"><div class="brand-icon mx-auto mb-3">🚘</div><h4 class="fw-bold">SIM Kendaraan Dinas</h4><p class="text-secondary">Silakan masuk sebagai administrator</p></div>
<?php if ($error): ?><div class="alert alert-danger"><?=h($error)?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Username</label><input class="form-control form-control-lg" name="username" required autofocus></div><div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control form-control-lg" name="password" required></div><button class="btn btn-primary btn-lg w-100">Masuk</button></form><div class="small text-secondary mt-4 text-center">Aplikasi Inventaris Kendaraan Pemerintah Daerah</div></div></div></div></div></div></body></html>
