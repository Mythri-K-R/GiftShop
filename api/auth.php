<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';

$action = $_POST['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action.'];

if ($action === 'login') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';
    $remember   = isset($_POST['remember']) && $_POST['remember'] === '1';

    if (empty($identifier) || empty($password)) {
        $response['message'] = 'Please fill in all fields.';
        echo json_encode($response);
        exit;
    }

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1"
    );
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        loginUser($user, $remember, $pdo);
        $response = [
            'success'  => true,
            'message'  => 'Login successful! Welcome back, ' . htmlspecialchars($user['username']) . '.',
            'username' => $user['username'],
            'redirect' => $_POST['redirect'] ?? '',
        ];
    } else {
        $response['message'] = 'Invalid username/email or password.';
    }

} elseif ($action === 'signup') {
    $username        = trim($_POST['username'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $response['message'] = 'Please fill in all fields.';
        echo json_encode($response);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
        echo json_encode($response);
        exit;
    }

    if (strlen($password) < 6) {
        $response['message'] = 'Password must be at least 6 characters.';
        echo json_encode($response);
        exit;
    }

    if ($password !== $confirm_password) {
        $response['message'] = 'Passwords do not match.';
        echo json_encode($response);
        exit;
    }

    // Check existing username
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $response['message'] = 'This username is already taken.';
        echo json_encode($response);
        exit;
    }

    // Check existing email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $response['message'] = 'An account with this email already exists.';
        echo json_encode($response);
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt   = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $hashed]);
    $user_id = $pdo->lastInsertId();

    $new_user = ['id' => $user_id, 'username' => $username, 'email' => $email];
    loginUser($new_user, false, $pdo);

    $response = [
        'success'  => true,
        'message'  => 'Account created! Welcome, ' . htmlspecialchars($username) . '!',
        'username' => $username,
        'redirect' => $_POST['redirect'] ?? '',
    ];

} elseif ($action === 'check') {
    checkRememberMe($pdo);
    $response = [
        'success'    => true,
        'logged_in'  => isLoggedIn(),
        'username'   => $_SESSION['username'] ?? null,
    ];
}

echo json_encode($response);
?>
