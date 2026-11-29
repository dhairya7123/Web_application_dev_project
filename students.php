<?php
// dhairya(20241BCA0069)

$page_title = "All Students";
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT * FROM `students` ORDER BY `reg_no` ASC");
$students = $stmt->fetchAll();
$total_count = count($students);

$courses = $pdo->query("SELECT DISTINCT `course` FROM `students` WHERE `course` IS NOT NULL AND `course` != '' ORDER BY `course` ASC")->fetchAll(PDO::FETCH_COLUMN);
$semesters = $pdo->query("SELECT DISTINCT `semester` FROM `students` WHERE `semester` IS NOT NULL AND `semester` != '' ORDER BY `semester` ASC")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="page-header">
    <div class="page-title">
        <h1><span>&#128101;</span> Student Directory</h1>
        <p class="page-subtitle">Module 2: Retrieve and display university student academic records from MySQL database.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="student_add.php" class="btn btn-primary">
            <span>&#10010;</span> Add New Student
        </a>
        <a href="xml_records.php" class="btn btn-secondary">
            <span>&#128196;</span> View XML Page
        </a>
    </div>
</div>

<div class="card">
    <div class="toolbar">
        <div class="search-box">
            <span class="search-icon">&#128269;</span>
            <input 
                type="text" 
                id="tableSearch" 
                placeholder="Search by Reg No, Name, Email, Phone..."
                autocomplete="off"
            >
        </div>

        <div class="filter-group">
            <label for="courseFilter" style="font-size: 0.86rem; font-weight: 600; color: var(--text-secondary);">Course:</label>
            <select id="courseFilter" class="filter-select">
                <option value="">All Courses</option>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="semesterFilter" style="font-size: 0.86rem; font-weight: 600; color: var(--text-secondary);">Semester:</label>
            <select id="semesterFilter" class="filter-select">
                <option value="">All Semesters</option>
                <?php foreach ($semesters as $s): ?>
                    <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
            </select>

            <span style="font-size: 0.86rem; color: var(--text-muted); margin-left: 8px;">
                Showing <strong id="recordCountDisplay" style="color: var(--primary);"><?= $total_count ?></strong> of <?= $total_count ?> records
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table" id="studentsTable">
            <thead>
                <tr>
                    <th style="width: 140px;">Register No.</th>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Semester</th>
                    <th>Email ID</th>
                    <th>Contact Number</th>
                    <th>CGPA</th>
                    <th style="text-align: center; width: 170px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr class="no-data-row">
                        <td colspan="8" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            <div style="font-size: 2.5rem; margin-bottom: 10px;">&#128194;</div>
                            <h3 style="font-weight: 600; color: var(--secondary);">No student records found</h3>
                            <p style="margin-top: 6px;">Start managing academic records by adding a new student.</p>
                            <a href="student_add.php" class="btn btn-primary btn-sm" style="margin-top: 14px;">+ Add New Student</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr data-course="<?= htmlspecialchars($student['course']) ?>" data-semester="<?= htmlspecialchars($student['semester']) ?>">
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
                            <td>
                                <a href="mailto:<?= htmlspecialchars($student['email']) ?>" style="color: var(--text-secondary);">
                                    <?= htmlspecialchars($student['email']) ?>
                                </a>
                            </td>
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

    <div id="emptySearchState" style="display: none; text-align: center; padding: 36px; color: var(--text-muted);">
        <div style="font-size: 2rem; margin-bottom: 8px;">&#128269;</div>
        <h4>No matching student records found</h4>
        <p style="font-size: 0.88rem; margin-top: 4px;">Try clearing your search query or filters.</p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
