<?php
// dhairya(20241BCA0069)

require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';

require_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    set_flash('error', "Invalid student ID specified for deletion.");
    header("Location: students.php");
    exit;
}

$stmt = $pdo->prepare("SELECT `name`, `reg_no` FROM `students` WHERE `id` = ? LIMIT 1");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', "Student record does not exist or has already been deleted.");
    header("Location: students.php");
    exit;
}

$delete_stmt = $pdo->prepare("DELETE FROM `students` WHERE `id` = ?");
if ($delete_stmt->execute([$id])) {
    sync_database_to_xml($pdo);

    set_flash('success', "Student record '{$student['name']}' ({$student['reg_no']}) was successfully deleted and removed from students.xml.");
} else {
    set_flash('error', "Failed to delete student record from the database. Please try again.");
}

header("Location: students.php");
exit;
