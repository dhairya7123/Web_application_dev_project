<?php
// dhairya(20241BCA0069)

$page_title = "Dashboard";
require_once __DIR__ . '/includes/header.php';

$total_students = $pdo->query("SELECT COUNT(*) FROM `students`")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(DISTINCT `course`) FROM `students`")->fetchColumn();
$total_semesters = $pdo->query("SELECT COUNT(DISTINCT `semester`) FROM `students`")->fetchColumn();
$avg_cgpa = $pdo->query("SELECT ROUND(AVG(cgpa), 2) FROM `students` WHERE cgpa > 0")->fetchColumn() ?: '0.00';

$xml_count = 0;
$xml_status = "Not generated";
if (file_exists(XML_FILE_PATH)) {
    $xml = @simplexml_load_file(XML_FILE_PATH);
    if ($xml) {
        $xml_count = count($xml->student);
        $xml_status = "Synchronized (" . $xml_count . " records)";
    }
}

$recent_students = $pdo->query("SELECT * FROM `students` ORDER BY `id` DESC LIMIT 5")->fetchAll();
?>

<div class="page-header">
    <div class="page-title">
        <h1><span>&#128202;</span> Academic Dashboard</h1>
        <p class="page-subtitle">Welcome, <strong><?= htmlspecialchars($user['full_name']) ?></strong> &bull; University Student Information & Academic Management Portal</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="student_add.php" class="btn btn-primary">
            <span>&#10010;</span> Add New Student
        </a>
        <a href="xml_records.php" class="btn btn-secondary">
            <span>&#128196;</span> Access XML Page
        </a>
    </div>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-icon icon-blue">&#128101;</div>
        <div class="metric-info">
            <h3><?= number_format($total_students) ?></h3>
            <p>Total Registered Students</p>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon icon-green">&#128218;</div>
        <div class="metric-info">
            <h3><?= number_format($total_courses) ?></h3>
            <p>Academic Courses</p>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon icon-amber">&#127979;</div>
        <div class="metric-info">
            <h3><?= number_format($total_semesters) ?></h3>
            <p>Active Semesters</p>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon icon-purple">&#128196;</div>
        <div class="metric-info">
            <h3><?= number_format($xml_count) ?></h3>
            <p>XML Stored Records</p>
        </div>
    </div>
</div>

<div class="card" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #ffffff;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h2 style="font-size: 1.35rem; font-weight: 700;">Module 4: XML Storing & Display System</h2>
            <p style="color: #bfdbfe; font-size: 0.9rem; margin-top: 4px;">
                All student records are dynamically synchronized with an XML document (<code>students.xml</code>) accessible through a dedicated XML viewing page.
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="xml_records.php" class="btn btn-secondary" style="background: #ffffff; color: #1e3a8a; border: none;">
                &#128196; Open XML Display Page &rarr;
            </a>
            <a href="students.xml" target="_blank" class="btn btn-secondary" style="background: rgba(255,255,255,0.15); color: #ffffff; border-color: rgba(255,255,255,0.3);">
                &#128065; View Raw XML
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <span>&#128100;</span> Recently Added Students
        </h2>
        <a href="students.php" class="btn btn-secondary btn-sm">View All Students &rarr;</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Register No.</th>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Semester</th>
                    <th>Email ID</th>
                    <th>Contact No.</th>
                    <th>CGPA</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_students)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 24px; color: var(--text-muted);">
                            No student records found. Click "Add New Student" to enroll the first student.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recent_students as $student): ?>
                        <tr>
                            <td>
                                <span class="reg-no-badge"><?= htmlspecialchars($student['reg_no']) ?></span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($student['name']) ?></strong>
                            </td>
                            <td>
                                <span class="badge badge-course"><?= htmlspecialchars($student['course']) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-sem"><?= htmlspecialchars($student['semester']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['contact_no']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars(number_format($student['cgpa'], 2)) ?></strong>
                            </td>
                            <td style="text-align: center;">
                                <div class="action-buttons" style="justify-content: center;">
                                    <a href="student_view.php?id=<?= $student['id'] ?>" class="btn btn-secondary btn-sm" title="View Profile">
                                        &#128065; View
                                    </a>
                                    <a href="student_edit.php?id=<?= $student['id'] ?>" class="btn btn-outline-primary btn-sm" title="Edit Student">
                                        &#9998; Edit
                                    </a>
                                    <button 
                                        type="button" 
                                        class="btn btn-outline-danger btn-sm btn-trigger-delete" 
                                        data-id="<?= $student['id'] ?>" 
                                        data-name="<?= htmlspecialchars($student['name']) ?>" 
                                        data-reg="<?= htmlspecialchars($student['reg_no']) ?>"
                                        title="Delete Student"
                                    >
                                        &#128465;
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
