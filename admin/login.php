<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (isAdminLoggedIn()) redirect(SITE_URL . '/admin/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) {
        $error = 'Please enter email and password.';
    } elseif (!adminLogin($email, $password)) {
        $error = 'Invalid email or password.';
    } else {
        redirect(SITE_URL . '/admin/index.php');
    }
}
$shopName = getSetting('shop_name', 'Ratna Graphix');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — <?= e($shopName) ?></title>
  <link rel="stylesheet" href="/assets/vendor/bootstrap/css/bootstrap.min.css?v=2">
  <link rel="stylesheet" href="/assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=2">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box}body{margin:0;font-family:'Inter',sans-serif;min-height:100vh;background:linear-gradient(135deg,#FF4DA6,#7C3AED,#2563EB);display:flex;align-items:center;justify-content:center;padding:1.5rem}
    .login-card{background:#fff;border-radius:20px;padding:2.5rem;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    .login-logo{text-align:center;margin-bottom:2rem}
    .login-logo-icon{width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,#FF4DA6,#7C3AED);display:flex;align-items:center;justify-content:center;font-size:1.8rem;color:#fff;margin:0 auto .75rem}
    .login-logo h1{font-size:1.4rem;font-weight:800;color:#1F2937;margin:0}
    .login-logo p{font-size:.82rem;color:#9CA3AF;margin:.25rem 0 0}
    .form-label{font-size:.85rem;font-weight:600;color:#374151}
    .form-control{border:1.5px solid #E5E7EB;border-radius:10px;padding:.6rem .9rem;font-size:.9rem}
    .form-control:focus{border-color:#FF4DA6;box-shadow:0 0 0 3px rgba(255,77,166,.12);outline:none}
    .btn-login{background:linear-gradient(135deg,#FF4DA6,#7C3AED);color:#fff;border:none;border-radius:50px;padding:.75rem;font-weight:700;font-size:.95rem;width:100%;cursor:pointer;transition:all .2s}
    .btn-login:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(255,77,166,.4)}
    .password-wrap{position:relative}
    .password-wrap input{padding-right:2.8rem}
    .toggle-pwd{position:absolute;right:.85rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9CA3AF;font-size:1rem}
    .hint{background:#F3E8FF;border-radius:10px;padding:.75rem;font-size:.8rem;color:#7C3AED;margin-top:1rem}
  </style>
</head>
<body>
  <div class="login-card">
    <div class="login-logo">
      <div class="login-logo-icon"><i class="bi bi-gift-fill"></i></div>
      <h1><?= e($shopName) ?></h1>
      <p>Admin Panel Login</p>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3 mb-3" style="font-size:.88rem">
      <i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?>
    </div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <?= csrfField() ?>
      <div class="mb-3">
        <label class="form-label"><i class="bi bi-envelope"></i> Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="admin@example.com"
               value="<?= e($_POST['email']??'') ?>" required autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label"><i class="bi bi-lock"></i> Password</label>
        <div class="password-wrap">
          <input type="password" name="password" id="pwd" class="form-control" placeholder="Enter password" required>
          <button type="button" class="toggle-pwd" onclick="togglePwd()">
            <i class="bi bi-eye" id="pwd-eye"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-login">
        <i class="bi bi-shield-lock"></i> Sign In to Admin Panel
      </button>
    </form>

    <div class="hint">
      <i class="bi bi-info-circle"></i>
      Default credentials: <strong>admin@ratnagraphix.com</strong> / <strong>Ratna@2026</strong>
    </div>

    <div class="text-center mt-3">
      <a href="../index.php" style="color:#7C3AED;font-size:.82rem"><i class="bi bi-arrow-left"></i> Back to Website</a>
    </div>
  </div>
  <script>
  function togglePwd() {
    const pwd = document.getElementById('pwd');
    const eye = document.getElementById('pwd-eye');
    pwd.type = pwd.type === 'password' ? 'text' : 'password';
    eye.className = pwd.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
  }
  </script>
</body>
</html>

