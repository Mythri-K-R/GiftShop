<?php
require_once 'db.php';
require_once 'includes/auth.php';
checkRememberMe($pdo);

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$success = $reset_link = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
            $stmt->execute([$token, $expires, $user['id']]);

            // In production, send via email. For local dev, show the link directly.
            $reset_link = SITE_URL . '/reset-password.php?token=' . $token;
            $success = 'Password reset link generated for <strong>' . htmlspecialchars($email) . '</strong>.';
        } else {
            // Don't reveal whether email exists
            $success = 'If that email exists in our system, a reset link has been generated.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password – <?= SITE_NAME ?></title>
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

        <h2 class="auth-title">Forgot Password?</h2>
        <p class="auth-subtitle">Enter your email and we'll generate a reset link</p>

        <?php if ($error): ?>
            <div class="auth-alert auth-alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="auth-alert auth-alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
            <?php if ($reset_link): ?>
                <div class="reset-link-box">
                    <p><i class="fas fa-info-circle"></i> <strong>Local Dev Mode:</strong> Copy and open this link:</p>
                    <a href="<?= htmlspecialchars($reset_link) ?>" class="reset-link-url"><?= htmlspecialchars($reset_link) ?></a>
                    <small style="color:#888; display:block; margin-top:0.5rem;">In production, this would be sent via email.</small>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" autocomplete="off">
            <div class="auth-input-group">
                <label><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" placeholder="Enter your registered email" required autofocus>
            </div>
            <button type="submit" class="auth-btn">
                <i class="fas fa-paper-plane"></i> Generate Reset Link
            </button>
        </form>
        <?php endif; ?>

        <div class="auth-divider"><span>or</span></div>
        <p class="auth-switch"><a href="login.php"><i class="fas fa-sign-in-alt"></i> Back to Login</a></p>
    </div>
</div>

<script>
(function() {
    const container = document.getElementById('particles');
    for (let i = 0; i < 20; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.cssText = `left:${Math.random()*100}%;top:${Math.random()*100}%;width:${4+Math.random()*8}px;height:${4+Math.random()*8}px;animation-delay:${Math.random()*5}s;animation-duration:${5+Math.random()*10}s;`;
        container.appendChild(p);
    }
})();
</script>
</body>
</html>
