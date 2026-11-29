<?php
// dhairya(20241BCA0069)

require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

$errors = [];
$form_data = [
    'full_name' => '',
    'username' => '',
    'email' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $form_data = [
        'full_name' => $full_name,
        'username' => $username,
        'email' => $email
    ];

    if (empty($full_name)) {
        $errors[] = "Full Name is required.";
    } elseif (strlen($full_name) < 3) {
        $errors[] = "Full Name must be at least 3 characters long.";
    }

    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 3 || strlen($username) > 20) {
        $errors[] = "Username must be between 3 and 20 characters.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username can only contain letters, numbers, and underscores.";
    }

    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please provide a valid email address.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id, username, email FROM `users` WHERE `username` = ? OR `email` = ? LIMIT 1");
        $stmt->execute([$username, $email]);
        $existing = $stmt->fetch();

        if ($existing) {
            if (strtolower($existing['username']) === strtolower($username)) {
                $errors[] = "Username '{$username}' is already taken. Please choose another.";
            }
            if (strtolower($existing['email']) === strtolower($email)) {
                $errors[] = "Email '{$email}' is already registered.";
            }
        }
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insert_stmt = $pdo->prepare("INSERT INTO `users` (username, full_name, email, password, role) VALUES (?, ?, ?, ?, 'staff')");
        
        if ($insert_stmt->execute([$username, $full_name, $email, $hashed_password])) {
            set_flash('success', "Account created successfully! You can now log in with your credentials.");
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "An unexpected error occurred while creating your account. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - University Student Information and Academic Management System</title>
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
                <h1 class="auth-title">Create User Account</h1>
                <p class="auth-subtitle">University Academic Management System &bull; Registration</p>
            </div>

            <div class="auth-tabs">
                <a href="index.php" class="auth-tab">Sign In</a>
                <a href="register.php" class="auth-tab active">Sign Up</a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <div class="alert-content">
                        <span>&#9888;</span>
                        <div>
                            <ul style="padding-left: 18px; margin: 0;">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="register.php" novalidate>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label for="full_name" class="form-label">Full Name <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        class="form-control" 
                        placeholder="e.g., Dr. Rajesh Kumar" 
                        value="<?= htmlspecialchars($form_data['full_name']) ?>" 
                        required
                    >
                    <span id="fullNameError" class="error-text"></span>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label for="username" class="form-label">Username <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-control" 
                        placeholder="e.g., rajesh_k" 
                        value="<?= htmlspecialchars($form_data['username']) ?>" 
                        required
                    >
                    <span id="usernameError" class="error-text"></span>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control" 
                        placeholder="e.g., user@university.edu" 
                        value="<?= htmlspecialchars($form_data['email']) ?>" 
                        required
                    >
                    <span id="emailError" class="error-text"></span>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label for="password" class="form-label">Password <span class="required">*</span></label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Minimum 6 characters" 
                        required
                    >
                    <span id="passwordError" class="error-text"></span>
                </div>

                <div class="form-group" style="margin-bottom: 22px;">
                    <label for="confirm_password" class="form-label">Confirm Password <span class="required">*</span></label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        class="form-control" 
                        placeholder="Re-enter your password" 
                        required
                    >
                    <span id="confirmPasswordError" class="error-text"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    &#10003; Create Account & Register
                </button>
            </form>

            <div class="auth-footer-help">
                Already registered with an account? 
                <a href="index.php" style="font-weight: 600;">Sign In here &rarr;</a>
            </div>
        </div>
    </div>

    <script src="assets/js/validation.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
