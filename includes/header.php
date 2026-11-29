<?php
// dhairya(20241BCA0069)

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';

require_login();
$user = current_user();

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - ' : '' ?>University Student Information & Academic Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <header class="navbar">
        <div class="navbar-container">
            <a href="dashboard.php" class="nav-brand">
                <div class="nav-brand-logo">&#127891;</div>
                <div class="nav-brand-text">
                    University SIS
                    <small>Academic Management</small>
                </div>
            </a>

            <nav>
                <ul class="nav-links">
                    <li>
                        <a href="dashboard.php" class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                            <span>&#128202;</span> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="students.php" class="nav-link <?= in_array($current_page, ['students.php', 'student_view.php', 'student_edit.php']) ? 'active' : '' ?>">
                            <span>&#128101;</span> All Students
                        </a>
                    </li>
                    <li>
                        <a href="student_add.php" class="nav-link <?= $current_page === 'student_add.php' ? 'active' : '' ?>">
                            <span>&#10010;</span> Add Student
                        </a>
                    </li>
                    <li>
                        <a href="xml_records.php" class="nav-link <?= $current_page === 'xml_records.php' ? 'active' : '' ?>">
                            <span>&#128196;</span> XML Records <span class="nav-badge-xml">Module 4</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="nav-user">
                <div class="user-tag">
                    <span class="user-name"><?= htmlspecialchars($user['full_name']) ?></span>
                    <span class="user-role"><?= htmlspecialchars($user['role']) ?></span>
                </div>
                <a href="logout.php" class="btn-logout" title="Log out of the system">&#128682; Logout</a>
            </div>
        </div>
    </header>

    <main class="main-wrapper">

        <?php if ($flash_success = get_flash('success')): ?>
            <div class="alert alert-success">
                <div class="alert-content">
                    <span>&#10004;</span>
                    <div><?= htmlspecialchars($flash_success) ?></div>
                </div>
                <button type="button" class="alert-close" aria-label="Close">&times;</button>
            </div>
        <?php endif; ?>

        <?php if ($flash_error = get_flash('error')): ?>
            <div class="alert alert-error">
                <div class="alert-content">
                    <span>&#9888;</span>
                    <div><?= htmlspecialchars($flash_error) ?></div>
                </div>
                <button type="button" class="alert-close" aria-label="Close">&times;</button>
            </div>
        <?php endif; ?>

        <?php if ($flash_info = get_flash('info')): ?>
            <div class="alert alert-info">
                <div class="alert-content">
                    <span>&#8505;</span>
                    <div><?= htmlspecialchars($flash_info) ?></div>
                </div>
                <button type="button" class="alert-close" aria-label="Close">&times;</button>
            </div>
        <?php endif; ?>
