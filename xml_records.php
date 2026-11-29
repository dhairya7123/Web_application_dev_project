<?php
// dhairya(20241BCA0069)

$page_title = "XML Student Records";
require_once __DIR__ . '/includes/header.php';

if (isset($_POST['action']) && $_POST['action'] === 'sync_xml') {
    if (sync_database_to_xml($pdo)) {
        set_flash('success', "Database records successfully synchronized with students.xml!");
    } else {
        set_flash('error', "Failed to synchronize database records to XML.");
    }
    header("Location: xml_records.php");
    exit;
}

$xml_exists = file_exists(XML_FILE_PATH);
$xml_records = [];
$xml_generated_at = 'N/A';
$xml_total_count = 0;
$xml_raw_content = '';
$xml_load_error = '';

if (!$xml_exists) {
    sync_database_to_xml($pdo);
    $xml_exists = file_exists(XML_FILE_PATH);
}

if ($xml_exists) {
    $xml_raw_content = file_get_contents(XML_FILE_PATH);
    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($xml_raw_content);

    if ($xml === false) {
        $xml_load_error = "Error parsing XML document: ";
        foreach (libxml_get_errors() as $err) {
            $xml_load_error .= $err->message . " ";
        }
        libxml_clear_errors();
    } else {
        $xml_generated_at = (string)$xml['generated_at'] ?: date('Y-m-d H:i:s', filemtime(XML_FILE_PATH));
        $xml_total_count = (int)$xml['total_records'] ?: count($xml->student);

        foreach ($xml->student as $s) {
            $xml_records[] = [
                'id' => (string)$s['id'],
                'reg_no' => (string)$s->register_number,
                'name' => (string)$s->name,
                'course' => (string)$s->course,
                'semester' => (string)$s->semester,
                'email' => (string)$s->email,
                'contact_no' => (string)$s->contact_number,
                'gender' => (string)$s->gender,
                'dob' => (string)$s->date_of_birth,
                'cgpa' => (string)$s->cgpa,
                'address' => (string)$s->address
            ];
        }
    }
}
?>

<div class="page-header">
    <div class="page-title">
        <h1><span>&#128196;</span> XML Student Records Management</h1>
        <p class="page-subtitle">Module 4: Storing and displaying university student academic records via XML.</p>
    </div>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form method="POST" action="xml_records.php" style="display: inline;">
            <input type="hidden" name="action" value="sync_xml">
            <button type="submit" class="btn btn-primary" title="Export all current MySQL student records to students.xml">
                <span>&#8635;</span> Sync MySQL to XML
            </button>
        </form>
        <a href="students.xml" target="_blank" class="btn btn-secondary" title="Open raw XML document with XSLT stylesheet in new tab">
            <span>&#128065;</span> Open students.xml in Browser &rarr;
        </a>
    </div>
</div>

<div class="xml-meta-box">
    <div class="xml-meta-info">
        <div class="xml-badge-icon">&#128220;</div>
        <div>
            <h3 style="font-size: 1.1rem; color: #92400e; font-weight: 700;">XML Document Details: <code>students.xml</code></h3>
            <p style="font-size: 0.88rem; color: #78350f; margin-top: 2px;">
                Storage Format: <strong>XML (Extensible Markup Language 1.0)</strong> &bull; 
                Root Node: <code>&lt;university_students&gt;</code> &bull; 
                Child Node: <code>&lt;student&gt;</code>
            </p>
        </div>
    </div>
    <div style="text-align: right;">
        <div style="font-size: 0.84rem; color: #92400e;">Total XML Records: <strong style="font-size: 1.15rem; color: #78350f;"><?= count($xml_records) ?></strong></div>
        <div style="font-size: 0.78rem; color: #b45309;">Last Synchronized: <?= htmlspecialchars($xml_generated_at) ?></div>
    </div>
</div>

<?php if (!empty($xml_load_error)): ?>
    <div class="alert alert-error">
        <div class="alert-content">
            <span>&#9888;</span>
            <div><?= htmlspecialchars($xml_load_error) ?></div>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <span>&#128195;</span> Displaying Records Read Directly From <code>students.xml</code>
        </h2>
        <span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 600;">
            Parsed via PHP SimpleXML
        </span>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Register Number</th>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Semester</th>
                    <th>Email ID</th>
                    <th>Contact Number</th>
                    <th>CGPA</th>
                    <th>XML Node Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($xml_records)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            No records currently found in <code>students.xml</code>. Click "Sync MySQL to XML" to generate records.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($xml_records as $rec): ?>
                        <tr>
                            <td>
                                <span class="reg-no-badge"><?= htmlspecialchars($rec['reg_no']) ?></span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($rec['name']) ?></strong>
                            </td>
                            <td>
                                <span class="badge badge-course"><?= htmlspecialchars($rec['course']) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-sem"><?= htmlspecialchars($rec['semester']) ?></span>
                            </td>
                            <td>
                                <a href="mailto:<?= htmlspecialchars($rec['email']) ?>" style="color: var(--text-secondary);">
                                    <?= htmlspecialchars($rec['email']) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($rec['contact_no']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars(number_format(floatval($rec['cgpa']), 2)) ?></strong>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="student_view.php?id=<?= urlencode($rec['id']) ?>" class="btn btn-secondary btn-sm" title="View Full Details">
                                        &#128065; View
                                    </a>
                                    <a href="student_edit.php?id=<?= urlencode($rec['id']) ?>" class="btn btn-outline-primary btn-sm" title="Edit Student">
                                        &#9998; Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <span>&#128295;</span> Raw XML Source Code: <code>students.xml</code>
        </h2>
        <div style="display: flex; gap: 8px;">
            <a href="students.xml" download="students.xml" class="btn btn-secondary btn-sm">
                <span>&#128190;</span> Download XML File
            </a>
            <a href="students.xsl" target="_blank" class="btn btn-secondary btn-sm">
                <span>&#127912;</span> View XSLT Stylesheet
            </a>
        </div>
    </div>
    <p style="font-size: 0.88rem; color: var(--text-secondary); margin-bottom: 12px;">
        Below is the actual XML document structure generated by PHP and saved to disk. Notice the <code>&lt;?xml-stylesheet?&gt;</code> instruction linking to <code>students.xsl</code>.
    </p>
    <pre class="xml-code-viewer"><code><?= htmlspecialchars($xml_raw_content) ?></code></pre>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
