<?php
// dhairya(20241BCA0069)

require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_val = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username_val) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `username` = ? LIMIT 1");
        $stmt->execute([$username_val]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            set_flash('success', "Welcome back, " . htmlspecialchars($user['full_name']) . "!");
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - University Student Information and Academic Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="splash-wrapper">

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo-badge">&#127891;</div>
                <h1 class="auth-title">University Student Information System</h1>
                <p class="auth-subtitle">Academic Management Portal &bull; BCA Department</p>
            </div>

            <div class="auth-tabs">
                <a href="index.php" class="auth-tab active">Sign In</a>
                <a href="register.php" class="auth-tab">Sign Up</a>
            </div>

            <?php if ($flash_success = get_flash('success')): ?>
                <div class="alert alert-success">
                    <div class="alert-content">
                        <span>&#10004;</span>
                        <div><?= htmlspecialchars($flash_success) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($flash_error = get_flash('error')): ?>
                <div class="alert alert-error">
                    <div class="alert-content">
                        <span>&#9888;</span>
                        <div><?= htmlspecialchars($flash_error) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <div class="alert-content">
                        <span>&#9888;</span>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="index.php" novalidate>
                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="username" class="form-label">Username <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-control" 
                        placeholder="Enter your username" 
                        value="<?= htmlspecialchars($username_val) ?>" 
                        required 
                        autocomplete="username"
                    >
                    <span id="usernameError" class="error-text"></span>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="password" class="form-label">Password <span class="required">*</span></label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Enter your password" 
                        required 
                        autocomplete="current-password"
                    >
                    <span id="passwordError" class="error-text"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    &#128274; Sign In to Academic Portal
                </button>
            </form>

            <div class="demo-credentials-box">
                <strong>&#128161; Default Demonstration Credentials:</strong><br>
                Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>admin123</code>
            </div>

            <div class="auth-footer-help">
                Don't have an account yet? 
                <a href="register.php" style="font-weight: 600;">Register as New User &rarr;</a>
            </div>
        </div>
    </div>

    <script src="assets/js/validation.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
