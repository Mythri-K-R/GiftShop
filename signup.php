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
    <title>Sign Up – <?= SITE_NAME ?></title>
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

        <h2 class="auth-title">Create Account</h2>
        <p class="auth-subtitle">Join us and start shopping your perfect gifts</p>

        <div id="auth-alert" class="auth-alert" style="display:none;"></div>

        <form id="signup-form" autocomplete="off">
            <input type="hidden" name="action" value="signup">
            <input type="hidden" name="redirect" value="<?= $redirect ?>">

            <div class="auth-input-group">
                <label><i class="fas fa-user"></i> Username</label>
                <input type="text" name="username" id="username" placeholder="Choose a username" required autofocus>
                <span class="field-hint" id="username-hint"></span>
            </div>

            <div class="auth-input-group">
                <label><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter your email address" required>
            </div>

            <div class="auth-input-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" placeholder="Minimum 6 characters" required>
                    <button type="button" class="toggle-password" onclick="togglePass('password')">
                        <i class="fas fa-eye" id="password-icon"></i>
                    </button>
                </div>
                <div class="password-strength" id="strength-bar">
                    <div class="strength-fill" id="strength-fill"></div>
                </div>
                <span class="field-hint" id="strength-text"></span>
            </div>

            <div class="auth-input-group">
                <label><i class="fas fa-shield-alt"></i> Confirm Password</label>
                <div class="password-wrapper">
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter your password" required>
                    <button type="button" class="toggle-password" onclick="togglePass('confirm_password')">
                        <i class="fas fa-eye" id="confirm_password-icon"></i>
                    </button>
                </div>
                <span class="field-hint" id="match-hint"></span>
            </div>

            <button type="submit" class="auth-btn" id="signup-btn">
                <span id="signup-btn-text"><i class="fas fa-user-plus"></i> Create Account</span>
                <span id="signup-spinner" style="display:none;"><i class="fas fa-spinner fa-spin"></i> Creating account...</span>
            </button>
        </form>

        <div class="auth-divider"><span>or</span></div>

        <p class="auth-switch">Already have an account? <a href="login.php?redirect=<?= urlencode($redirect) ?>">Sign In</a></p>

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

// Password strength meter
document.getElementById('password').addEventListener('input', function() {
    const val = this.value;
    const fill = document.getElementById('strength-fill');
    const text = document.getElementById('strength-text');
    let strength = 0;
    if (val.length >= 6) strength++;
    if (val.length >= 10) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^A-Za-z0-9]/.test(val)) strength++;

    const levels = ['', 'Very Weak', 'Weak', 'Fair', 'Strong', 'Very Strong'];
    const colors = ['', '#e74c3c', '#e67e22', '#f1c40f', '#2ecc71', '#27ae60'];
    fill.style.width = (strength * 20) + '%';
    fill.style.background = colors[strength];
    text.textContent = val.length > 0 ? levels[strength] : '';
    text.style.color = colors[strength];
});

// Confirm password match
document.getElementById('confirm_password').addEventListener('input', function() {
    const hint = document.getElementById('match-hint');
    if (this.value === document.getElementById('password').value) {
        hint.textContent = '✓ Passwords match';
        hint.style.color = '#2ecc71';
    } else {
        hint.textContent = '✗ Passwords do not match';
        hint.style.color = '#e74c3c';
    }
});

document.getElementById('signup-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const pass  = document.getElementById('password').value;
    const cpass = document.getElementById('confirm_password').value;
    const alert = document.getElementById('auth-alert');

    if (pass !== cpass) {
        alert.style.display = 'block';
        alert.className = 'auth-alert auth-alert-error';
        alert.innerHTML = '<i class="fas fa-exclamation-circle"></i> Passwords do not match.';
        return;
    }

    const btn     = document.getElementById('signup-btn');
    const btnTxt  = document.getElementById('signup-btn-text');
    const spinner = document.getElementById('signup-spinner');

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

// Particles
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
