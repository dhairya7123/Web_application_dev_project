<?php
// dhairya(20241BCA0069)

$page_title = "Student Profile";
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
?>

<div class="page-header">
    <div class="page-title">
        <h1><span>&#128100;</span> Student Academic Profile</h1>
        <p class="page-subtitle">Full university record details for <strong><?= htmlspecialchars($student['name']) ?></strong></p>
    </div>
    <div style="display: flex; gap: 10px;">
        <button onclick="window.print()" class="btn btn-secondary">
            <span>&#128438;</span> Print Profile
        </button>
        <a href="student_edit.php?id=<?= $student['id'] ?>" class="btn btn-primary">
            <span>&#9998;</span> Edit Details
        </a>
        <a href="students.php" class="btn btn-secondary">&larr; Back to Directory</a>
    </div>
</div>

<div class="profile-card">
    <div class="profile-card-header">
        <div class="profile-header-meta">
            <div class="profile-avatar">
                <?= strtoupper(substr($student['name'], 0, 1)) ?>
            </div>
            <div>
                <h2><?= htmlspecialchars($student['name']) ?></h2>
                <div style="color: #bfdbfe; font-size: 0.95rem; margin-top: 4px;">
                    Register No: <strong><?= htmlspecialchars($student['reg_no']) ?></strong> &bull; 
                    <?= htmlspecialchars($student['course']) ?> &bull; 
                    <?= htmlspecialchars($student['semester']) ?>
                </div>
            </div>
        </div>
        <div>
            <span class="badge" style="background: rgba(255,255,255,0.2); color: #ffffff; font-size: 0.88rem; padding: 6px 14px;">
                Active Student
            </span>
        </div>
    </div>

    <div class="profile-body">
        <div class="profile-details-grid">
            <div class="detail-item">
                <span class="label">Register Number</span>
                <span class="value"><span class="reg-no-badge"><?= htmlspecialchars($student['reg_no']) ?></span></span>
            </div>

            <div class="detail-item">
                <span class="label">Full Legal Name</span>
                <span class="value"><?= htmlspecialchars($student['name']) ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Course / Degree</span>
                <span class="value"><?= htmlspecialchars($student['course']) ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Current Academic Semester</span>
                <span class="value"><?= htmlspecialchars($student['semester']) ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Email Address</span>
                <span class="value">
                    <a href="mailto:<?= htmlspecialchars($student['email']) ?>"><?= htmlspecialchars($student['email']) ?></a>
                </span>
            </div>

            <div class="detail-item">
                <span class="label">Contact Mobile Number</span>
                <span class="value"><?= htmlspecialchars($student['contact_no']) ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Gender</span>
                <span class="value"><?= htmlspecialchars($student['gender'] ?: 'Not Specified') ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Date of Birth</span>
                <span class="value">
                    <?= !empty($student['dob']) ? htmlspecialchars(date('d F Y', strtotime($student['dob']))) : 'Not Provided' ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="label">Cumulative GPA (CGPA)</span>
                <span class="value" style="color: var(--primary-light); font-size: 1.25rem;">
                    <?= number_format($student['cgpa'], 2) ?> / 10.00
                </span>
            </div>

            <div class="detail-item" style="grid-column: span 2;">
                <span class="label">Residential Address</span>
                <span class="value" style="font-weight: normal; color: var(--text-secondary);">
                    <?= !empty($student['address']) ? nl2br(htmlspecialchars($student['address'])) : 'No address provided.' ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="label">Record Created At</span>
                <span class="value" style="font-size: 0.88rem; color: var(--text-muted); font-weight: normal;">
                    <?= htmlspecialchars($student['created_at']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="label">Last Record Update</span>
                <span class="value" style="font-size: 0.88rem; color: var(--text-muted); font-weight: normal;">
                    <?= htmlspecialchars($student['updated_at']) ?>
                </span>
            </div>
        </div>

        <div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 0.84rem; color: var(--text-muted);">
                Synchronized with XML format in <code>students.xml</code>.
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="student_edit.php?id=<?= $student['id'] ?>" class="btn btn-outline-primary btn-sm">
                    &#9998; Edit Student
                </a>
                <button 
                    type="button" 
                    class="btn btn-outline-danger btn-sm btn-trigger-delete" 
                    data-id="<?= $student['id'] ?>" 
                    data-name="<?= htmlspecialchars($student['name']) ?>" 
                    data-reg="<?= htmlspecialchars($student['reg_no']) ?>"
                >
                    &#128465; Delete Record
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
