<?php
require_once 'db.php';
require_once 'includes/auth.php';
checkRememberMe($pdo);

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$token   = trim($_GET['token'] ?? '');
$error   = '';
$success = '';
$valid   = false;
$user    = null;

if ($token) {
    $stmt = $pdo->prepare(
        "SELECT id, username, email FROM users WHERE reset_token = ? AND reset_expires > ? LIMIT 1"
    );
    $stmt->execute([$token, date('Y-m-d H:i:s')]);
    $user = $stmt->fetch();
    if ($user) {
        $valid = true;
    } else {
        $error = 'This reset link is invalid or has expired. Please request a new one.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
    $new_pass     = $_POST['password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    if (strlen($new_pass) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($new_pass !== $confirm_pass) {
        $error = 'Passwords do not match.';
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt   = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        $stmt->execute([$hashed, $user['id']]);
        $success = 'Password updated successfully! You can now login.';
        $valid = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password – <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-body">
<div class="auth-particles" id="particles"></div>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <a href="index.php">
                <img src="assets/img/logo.png" alt="<?= SITE_NAME ?>" onerror="this.style.display='none'; document.getElementById('logo-text').style.display='block';">
                <span id="logo-text" class="logo-text-fallback" style="display:none;"><?= SITE_NAME ?></span>
            </a>
        </div>

        <h2 class="auth-title">Reset Password</h2>
        <p class="auth-subtitle">Enter your new password below</p>

        <?php if ($error): ?>
            <div class="auth-alert auth-alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="auth-alert auth-alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
            <a href="login.php" class="auth-btn" style="display:block; text-align:center; margin-top:1.5rem; text-decoration:none;">
                <i class="fas fa-sign-in-alt"></i> Go to Login
            </a>
        <?php endif; ?>

        <?php if ($valid): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <div class="auth-input-group">
                <label><i class="fas fa-lock"></i> New Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" placeholder="Minimum 6 characters" required autofocus>
                    <button type="button" class="toggle-password" onclick="togglePass('password')">
                        <i class="fas fa-eye" id="password-icon"></i>
                    </button>
                </div>
            </div>

            <div class="auth-input-group">
                <label><i class="fas fa-shield-alt"></i> Confirm New Password</label>
                <div class="password-wrapper">
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter new password" required>
                    <button type="button" class="toggle-password" onclick="togglePass('confirm_password')">
                        <i class="fas fa-eye" id="confirm_password-icon"></i>
                    </button>
                </div>
                <span class="field-hint" id="match-hint"></span>
            </div>

            <button type="submit" class="auth-btn">
                <i class="fas fa-key"></i> Update Password
            </button>
        </form>
        <?php elseif (!$success): ?>
            <p class="auth-switch"><a href="forgot-password.php">Request a new reset link</a></p>
        <?php endif; ?>

        <div class="auth-divider"><span>or</span></div>
        <p class="auth-switch"><a href="login.php"><i class="fas fa-sign-in-alt"></i> Back to Login</a></p>
    </div>
</div>

<script>
function togglePass(id) {
    const input = document.getElementById(id);
    const icon  = document.getElementById(id + '-icon');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
document.getElementById('confirm_password')?.addEventListener('input', function() {
    const hint = document.getElementById('match-hint');
    if (!hint) return;
    if (this.value === document.getElementById('password').value) {
        hint.textContent = '✓ Passwords match';
        hint.style.color = '#2ecc71';
    } else {
        hint.textContent = '✗ Passwords do not match';
        hint.style.color = '#e74c3c';
    }
});
(function() {
    const c = document.getElementById('particles');
    for (let i = 0; i < 20; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.cssText = `left:${Math.random()*100}%;top:${Math.random()*100}%;width:${4+Math.random()*8}px;height:${4+Math.random()*8}px;animation-delay:${Math.random()*5}s;animation-duration:${5+Math.random()*10}s;`;
        c.appendChild(p);
    }
})();
</script>
</body>
</html>
