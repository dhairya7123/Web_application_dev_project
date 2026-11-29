<?php
// dhairya(20241BCA0069)

require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';

$stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin' LIMIT 1");
$user = $stmt->fetch();

if ($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
}

$to = isset($_GET['to']) ? $_GET['to'] : 'dashboard.php';
header("Location: " . $to);
exit;
