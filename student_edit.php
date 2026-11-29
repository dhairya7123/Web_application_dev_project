<?php
// dhairya(20241BCA0069)

$page_title = "Edit Student Details";
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    set_flash('error', "Invalid student ID specified.");
    header("Location: students.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM `students` WHERE `id` = ? LIMIT 1");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', "Student record not found.");
    header("Location: students.php");
    exit;
}

$errors = [];
$form = $student;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['reg_no'] = strtoupper(trim($_POST['reg_no'] ?? ''));
    $form['name'] = trim($_POST['name'] ?? '');
    $form['course'] = trim($_POST['course'] ?? '');
    $form['semester'] = trim($_POST['semester'] ?? '');
    $form['email'] = trim($_POST['email'] ?? '');
    $form['contact_no'] = trim($_POST['contact_no'] ?? '');
    $form['gender'] = trim($_POST['gender'] ?? 'Male');
    $form['dob'] = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $form['cgpa'] = !empty($_POST['cgpa']) ? floatval($_POST['cgpa']) : 0.00;
    $form['address'] = trim($_POST['address'] ?? '');

    if (empty($form['reg_no'])) {
        $errors[] = "Register Number is required.";
    } elseif (!preg_match('/^[A-Z0-9_-]{3,25}$/i', $form['reg_no'])) {
        $errors[] = "Register Number must be 3-25 alphanumeric characters.";
    }

    if (empty($form['name'])) {
        $errors[] = "Student Name is required.";
    } elseif (strlen($form['name']) < 2) {
        $errors[] = "Student Name must be at least 2 characters.";
    } elseif (!preg_match('/^[a-zA-Z\s.]+$/', $form['name'])) {
        $errors[] = "Student Name should contain only letters, dots, and spaces.";
    }

    if (empty($form['course'])) {
        $errors[] = "Please select a Course.";
    }

    if (empty($form['semester'])) {
        $errors[] = "Please select a Semester.";
    }

    if (empty($form['email'])) {
        $errors[] = "Email ID is required.";
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($form['contact_no'])) {
        $errors[] = "Contact Number is required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $form['contact_no'])) {
        $errors[] = "Contact Number must be exactly 10 digits.";
    }

    if ($form['cgpa'] < 0 || $form['cgpa'] > 10) {
        $errors[] = "CGPA must be a value between 0.00 and 10.00.";
    }

    if (empty($errors)) {
        $check_stmt = $pdo->prepare("SELECT id FROM `students` WHERE `reg_no` = ? AND `id` != ? LIMIT 1");
        $check_stmt->execute([$form['reg_no'], $id]);
        if ($check_stmt->fetch()) {
            $errors[] = "Another student is already registered with Register Number '{$form['reg_no']}'.";
        }
    }

    if (empty($errors)) {
        $update_sql = "UPDATE `students` SET 
                        `reg_no` = ?, 
                        `name` = ?, 
                        `course` = ?, 
                        `semester` = ?, 
                        `email` = ?, 
                        `contact_no` = ?, 
                        `gender` = ?, 
                        `dob` = ?, 
                        `cgpa` = ?, 
                        `address` = ?
                       WHERE `id` = ?";
        $update_stmt = $pdo->prepare($update_sql);

        $success = $update_stmt->execute([
            $form['reg_no'],
            $form['name'],
            $form['course'],
            $form['semester'],
            $form['email'],
            $form['contact_no'],
            $form['gender'],
            $form['dob'],
            $form['cgpa'],
            $form['address'],
            $id
        ]);

        if ($success) {
            sync_database_to_xml($pdo);

            set_flash('success', "Student record for '{$form['name']}' ({$form['reg_no']}) updated successfully and XML refreshed!");
            header("Location: students.php");
            exit;
        } else {
            $errors[] = "An unexpected error occurred while updating the record.";
        }
    }
}
?>

<div class="page-header">
    <div class="page-title">
        <h1><span>&#9998;</span> Edit Student Details</h1>
        <p class="page-subtitle">Module 2: Modify academic records for <strong><?= htmlspecialchars($student['name']) ?> (<?= htmlspecialchars($student['reg_no']) ?>)</strong>.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="student_view.php?id=<?= $student['id'] ?>" class="btn btn-secondary">&#128065; View Profile</a>
        <a href="students.php" class="btn btn-secondary">&larr; Back to Directory</a>
    </div>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto 30px;">
    <div class="card-header">
        <h2 class="card-title"><span>&#128221;</span> Update Student Record Form</h2>
        <span style="font-size: 0.82rem; color: var(--text-muted);"><span class="required" style="color:var(--danger)">*</span> Mandatory fields</span>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <div class="alert-content">
                <span>&#9888;</span>
                <div>
                    <strong>Please correct the following errors:</strong>
                    <ul style="padding-left: 20px; margin-top: 6px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <form id="studentForm" method="POST" action="student_edit.php?id=<?= $student['id'] ?>" novalidate>
        <div class="form-grid">

            <div class="form-group">
                <label for="reg_no" class="form-label">Register Number <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="reg_no" 
                    name="reg_no" 
                    class="form-control" 
                    value="<?= htmlspecialchars($form['reg_no']) ?>" 
                    required 
                    autocomplete="off"
                    style="text-transform: uppercase;"
                >
                <span id="regNoError" class="error-text"></span>
                <span class="form-hint">Unique roll/registration number.</span>
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Student Name <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control" 
                    value="<?= htmlspecialchars($form['name']) ?>" 
                    required 
                    autocomplete="off"
                >
                <span id="nameError" class="error-text"></span>
            </div>

            <div class="form-group">
                <label for="course" class="form-label">Course / Degree <span class="required">*</span></label>
                <select id="course" name="course" class="form-control" required>
                    <option value="">-- Select Degree Program --</option>
                    <option value="BCA" <?= $form['course'] === 'BCA' ? 'selected' : '' ?>>BCA (Bachelor of Computer Applications)</option>
                    <option value="B.Sc CS" <?= $form['course'] === 'B.Sc CS' ? 'selected' : '' ?>>B.Sc Computer Science</option>
                    <option value="B.Tech IT" <?= $form['course'] === 'B.Tech IT' ? 'selected' : '' ?>>B.Tech Information Technology</option>
                    <option value="MCA" <?= $form['course'] === 'MCA' ? 'selected' : '' ?>>MCA (Master of Computer Applications)</option>
                    <option value="M.Sc CS" <?= $form['course'] === 'M.Sc CS' ? 'selected' : '' ?>>M.Sc Computer Science</option>
                </select>
                <span id="courseError" class="error-text"></span>
            </div>

            <div class="form-group">
                <label for="semester" class="form-label">Semester <span class="required">*</span></label>
                <select id="semester" name="semester" class="form-control" required>
                    <option value="">-- Select Semester --</option>
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <?php $semLabel = "Semester " . $i; ?>
                        <option value="<?= $semLabel ?>" <?= $form['semester'] === $semLabel ? 'selected' : '' ?>>
                            <?= $semLabel ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <span id="semesterError" class="error-text"></span>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email ID <span class="required">*</span></label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control" 
                    value="<?= htmlspecialchars($form['email']) ?>" 
                    required 
                    autocomplete="off"
                >
                <span id="emailError" class="error-text"></span>
            </div>

            <div class="form-group">
                <label for="contact_no" class="form-label">Contact Number <span class="required">*</span></label>
                <input 
                    type="tel" 
                    id="contact_no" 
                    name="contact_no" 
                    class="form-control" 
                    value="<?= htmlspecialchars($form['contact_no']) ?>" 
                    required 
                    maxlength="10"
                    autocomplete="off"
                >
                <span id="contactError" class="error-text"></span>
            </div>

            <div class="form-group">
                <label for="gender" class="form-label">Gender</label>
                <select id="gender" name="gender" class="form-control">
                    <option value="Male" <?= $form['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $form['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                    <option value="Other" <?= $form['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="dob" class="form-label">Date of Birth</label>
                <input 
                    type="date" 
                    id="dob" 
                    name="dob" 
                    class="form-control" 
                    value="<?= htmlspecialchars($form['dob'] ?? '') ?>"
                >
            </div>

            <div class="form-group">
                <label for="cgpa" class="form-label">Academic CGPA (Scale 0.00 - 10.00)</label>
                <input 
                    type="number" 
                    step="0.01" 
                    min="0" 
                    max="10" 
                    id="cgpa" 
                    name="cgpa" 
                    class="form-control" 
                    value="<?= htmlspecialchars($form['cgpa']) ?>"
                >
                <span id="cgpaError" class="error-text"></span>
            </div>

            <div class="form-group form-group-full">
                <label for="address" class="form-label">Residential Address</label>
                <textarea 
                    id="address" 
                    name="address" 
                    rows="3" 
                    class="form-control"
                ><?= htmlspecialchars($form['address'] ?? '') ?></textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="students.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">
                <span>&#10003;</span> Update Student Record &amp; Sync XML
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
