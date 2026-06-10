<?php
require_once 'db.php';
require_once 'includes/auth.php';
checkRememberMe($pdo);

if (isLoggedIn()) {
    $redirect = $_GET['redirect'] ?? 'index.php';
    header('Location: ' . $redirect);
    exit;
}

$redirect = htmlspecialchars($_GET['redirect'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-body">

<div class="auth-particles" id="particles"></div>

<div class="auth-wrapper">
    <div class="auth-card">
        <!-- Logo -->
        <div class="auth-logo">
            <a href="index.php">
                <img src="assets/img/logo.png" alt="<?= SITE_NAME ?>" onerror="this.style.display='none'; document.getElementById('logo-text').style.display='block';">
                <span id="logo-text" class="logo-text-fallback" style="display:none;"><?= SITE_NAME ?></span>
            </a>
        </div>

        <h2 class="auth-title">Welcome Back!</h2>
        <p class="auth-subtitle">Sign in to your account to continue</p>

        <div id="auth-alert" class="auth-alert" style="display:none;"></div>

        <form id="login-form" autocomplete="off">
            <input type="hidden" name="action" value="login">
            <input type="hidden" name="redirect" value="<?= $redirect ?>">

            <div class="auth-input-group">
                <label><i class="fas fa-user"></i> Username or Email</label>
                <input type="text" name="identifier" id="identifier" placeholder="Enter your username or email" required autofocus>
            </div>

            <div class="auth-input-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" placeholder="Enter your password" required>
                    <button type="button" class="toggle-password" onclick="togglePass('password')">
                        <i class="fas fa-eye" id="password-icon"></i>
                    </button>
                </div>
            </div>

            <div class="auth-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember" value="1" id="remember">
                    <span>Remember Me</span>
                </label>
                <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" class="auth-btn" id="login-btn">
                <span id="login-btn-text"><i class="fas fa-sign-in-alt"></i> Sign In</span>
                <span id="login-spinner" style="display:none;"><i class="fas fa-spinner fa-spin"></i> Signing in...</span>
            </button>
        </form>

        <div class="auth-divider"><span>or</span></div>

        <p class="auth-switch">Don't have an account? <a href="signup.php?redirect=<?= urlencode($redirect) ?>">Create one free</a></p>

        <a href="index.php" class="auth-back"><i class="fas fa-arrow-left"></i> Back to Shop</a>
    </div>
</div>

<script>
function togglePass(id) {
    const input = document.getElementById(id);
    const icon  = document.getElementById(id + '-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

document.getElementById('login-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn    = document.getElementById('login-btn');
    const btnTxt = document.getElementById('login-btn-text');
    const spinner = document.getElementById('login-spinner');
    const alert  = document.getElementById('auth-alert');

    btnTxt.style.display = 'none';
    spinner.style.display = 'inline';
    btn.disabled = true;

    const data = new FormData(this);
    try {
        const res  = await fetch('api/auth.php', { method: 'POST', body: data });
        const json = await res.json();

        alert.style.display = 'block';
        alert.className = 'auth-alert ' + (json.success ? 'auth-alert-success' : 'auth-alert-error');
        alert.innerHTML = '<i class="fas fa-' + (json.success ? 'check-circle' : 'exclamation-circle') + '"></i> ' + json.message;

        if (json.success) {
            setTimeout(() => {
                window.location.href = json.redirect || 'index.php';
            }, 800);
        }
    } catch(err) {
        alert.style.display = 'block';
        alert.className = 'auth-alert auth-alert-error';
        alert.innerHTML = '<i class="fas fa-exclamation-circle"></i> Connection error. Please try again.';
    }

    btnTxt.style.display = 'inline';
    spinner.style.display = 'none';
    btn.disabled = false;
});

// Particle animation
(function() {
    const container = document.getElementById('particles');
    for (let i = 0; i < 20; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.cssText = `
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
            width: ${4 + Math.random() * 8}px;
            height: ${4 + Math.random() * 8}px;
            animation-delay: ${Math.random() * 5}s;
            animation-duration: ${5 + Math.random() * 10}s;
        `;
        container.appendChild(p);
    }
})();
</script>
</body>
</html>
