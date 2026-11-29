<?php
// dhairya(20241BCA0069)

$page_title = "Add New Student";
require_once __DIR__ . '/includes/header.php';

$errors = [];
$form = [
    'reg_no' => '',
    'name' => '',
    'course' => 'BCA',
    'semester' => 'Semester 1',
    'email' => '',
    'contact_no' => '',
    'gender' => 'Male',
    'dob' => '',
    'cgpa' => '8.00',
    'address' => ''
];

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
        $errors[] = "Register Number must be 3-25 alphanumeric characters (hyphens and underscores allowed).";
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
        $check_stmt = $pdo->prepare("SELECT id FROM `students` WHERE `reg_no` = ? LIMIT 1");
        $check_stmt->execute([$form['reg_no']]);
        if ($check_stmt->fetch()) {
            $errors[] = "A student with Register Number '{$form['reg_no']}' already exists.";
        }
    }

    if (empty($errors)) {
        $insert_sql = "INSERT INTO `students` (reg_no, name, course, semester, email, contact_no, gender, dob, cgpa, address) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $pdo->prepare($insert_sql);
        
        $success = $insert_stmt->execute([
            $form['reg_no'],
            $form['name'],
            $form['course'],
            $form['semester'],
            $form['email'],
            $form['contact_no'],
            $form['gender'],
            $form['dob'],
            $form['cgpa'],
            $form['address']
        ]);

        if ($success) {
            sync_database_to_xml($pdo);

            set_flash('success', "Student record '{$form['name']}' ({$form['reg_no']}) has been successfully added and synchronized with students.xml!");
            header("Location: students.php");
            exit;
        } else {
            $errors[] = "An unexpected error occurred while saving to the database.";
        }
    }
}
?>

<div class="page-header">
    <div class="page-title">
        <h1><span>&#10010;</span> Add New Student</h1>
        <p class="page-subtitle">Module 2: Enter academic details to insert a new student record into MySQL and XML.</p>
    </div>
    <a href="students.php" class="btn btn-secondary">&larr; Back to Student Directory</a>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto 30px;">
    <div class="card-header">
        <h2 class="card-title"><span>&#128221;</span> Student Enrollment & Academic Information Form</h2>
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

    <form id="studentForm" method="POST" action="student_add.php" novalidate>
        <div class="form-grid">

            <div class="form-group">
                <label for="reg_no" class="form-label">Register Number <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="reg_no" 
                    name="reg_no" 
                    class="form-control" 
                    placeholder="e.g., BCA2026006" 
                    value="<?= htmlspecialchars($form['reg_no']) ?>" 
                    required 
                    autocomplete="off"
                    style="text-transform: uppercase;"
                >
                <span id="regNoError" class="error-text"></span>
                <span class="form-hint">Unique alphanumeric university roll/registration number.</span>
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Student Name <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control" 
                    placeholder="e.g., Ananya Verma" 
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
                    placeholder="e.g., student.name@university.edu" 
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
                    placeholder="e.g., 9876543210 (10 digits)" 
                    value="<?= htmlspecialchars($form['contact_no']) ?>" 
                    required 
                    maxlength="10"
                    autocomplete="off"
                >
                <span id="contactError" class="error-text"></span>
                <span class="form-hint">Must be a valid 10-digit mobile number.</span>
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
                    placeholder="e.g., 8.50" 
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
                    placeholder="Enter street address, city, state, pin code..."
                ><?= htmlspecialchars($form['address']) ?></textarea>
            </div>

        </div>

        <div class="form-actions">
            <a href="students.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">
                <span>&#10003;</span> Save Student Details &amp; Sync to XML
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
