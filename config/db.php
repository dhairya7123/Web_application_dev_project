<?php
// dhairya(20241BCA0069)

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_mgmt_db');
define('XML_FILE_PATH', __DIR__ . '/../students.xml');

try {
    $dsn_server = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $pdo_server = new PDO($dsn_server, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $pdo_server->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    initialize_tables($pdo);

} catch (PDOException $e) {
    die("<div style='font-family:sans-serif;padding:20px;margin:20px;background:#fee2e2;border:1px solid #ef4444;border-radius:8px;color:#991b1b;'>
        <h3>Database Connection Error</h3>
        <p>Could not connect to the database. Please ensure MySQL is running in XAMPP.</p>
        <p><small>Details: " . htmlspecialchars($e->getMessage()) . "</small></p>
    </div>");
}

function initialize_tables($pdo) {
    $sql_users = "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `full_name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `role` VARCHAR(20) DEFAULT 'admin',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql_users);

    $sql_students = "CREATE TABLE IF NOT EXISTS `students` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `reg_no` VARCHAR(30) NOT NULL UNIQUE,
        `name` VARCHAR(100) NOT NULL,
        `course` VARCHAR(50) NOT NULL,
        `semester` VARCHAR(20) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `contact_no` VARCHAR(15) NOT NULL,
        `gender` VARCHAR(10) DEFAULT 'Male',
        `dob` DATE NULL,
        `cgpa` DECIMAL(3,2) DEFAULT 0.00,
        `address` TEXT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql_students);

    $check_user = $pdo->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
    if ($check_user == 0) {
        $default_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO `users` (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['admin', 'System Administrator', 'admin@university.edu', $default_pass, 'admin']);
    }

    $check_students = $pdo->query("SELECT COUNT(*) FROM `students`")->fetchColumn();
    if ($check_students == 0) {
        $sample_students = [
            ['BCA2026001', 'Aarav Sharma', 'BCA', 'Semester 5', 'aarav.sharma@university.edu', '9876543210', 'Male', '2004-03-15', 8.75, '124 Academic Enclave, Block A'],
            ['BCA2026002', 'Priya Patel', 'BCA', 'Semester 5', 'priya.patel@university.edu', '9812345678', 'Female', '2004-07-22', 9.20, '45 Green Park Avenue, North Campus'],
            ['BCA2026003', 'Rohan Verma', 'BCA', 'Semester 3', 'rohan.verma@university.edu', '9723456789', 'Male', '2005-01-10', 7.80, '88 University Heights, Flat 3B'],
            ['BCA2026004', 'Ananya Iyer', 'BCA', 'Semester 1', 'ananya.iyer@university.edu', '9634567890', 'Female', '2006-09-05', 8.95, '12 Temple View Lane, South Wing'],
            ['BCA2026005', 'Vikram Singh', 'BCA', 'Semester 6', 'vikram.singh@university.edu', '9545678901', 'Male', '2003-11-30', 8.40, '67 Cyber City Road, Sector 4']
        ];
        $stmt = $pdo->prepare("INSERT INTO `students` (reg_no, name, course, semester, email, contact_no, gender, dob, cgpa, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_students as $student) {
            $stmt->execute($student);
        }
        sync_database_to_xml($pdo);
    }
}

function sync_database_to_xml($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM `students` ORDER BY `reg_no` ASC");
        $students = $stmt->fetchAll();

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $xslt = $dom->createProcessingInstruction('xml-stylesheet', 'type="text/xsl" href="students.xsl"');
        $dom->appendChild($xslt);

        $root = $dom->createElement('university_students');
        $root->setAttribute('generated_at', date('Y-m-d H:i:s'));
        $root->setAttribute('total_records', count($students));
        $dom->appendChild($root);

        foreach ($students as $row) {
            $studentElem = $dom->createElement('student');
            $studentElem->setAttribute('id', $row['id']);

            $regNo = $dom->createElement('register_number', htmlspecialchars($row['reg_no']));
            $name = $dom->createElement('name', htmlspecialchars($row['name']));
            $course = $dom->createElement('course', htmlspecialchars($row['course']));
            $semester = $dom->createElement('semester', htmlspecialchars($row['semester']));
            $email = $dom->createElement('email', htmlspecialchars($row['email']));
            $contact = $dom->createElement('contact_number', htmlspecialchars($row['contact_no']));
            $gender = $dom->createElement('gender', htmlspecialchars($row['gender'] ?? ''));
            $dob = $dom->createElement('date_of_birth', htmlspecialchars($row['dob'] ?? ''));
            $cgpa = $dom->createElement('cgpa', htmlspecialchars($row['cgpa'] ?? '0.00'));
            $address = $dom->createElement('address', htmlspecialchars($row['address'] ?? ''));

            $studentElem->appendChild($regNo);
            $studentElem->appendChild($name);
            $studentElem->appendChild($course);
            $studentElem->appendChild($semester);
            $studentElem->appendChild($email);
            $studentElem->appendChild($contact);
            $studentElem->appendChild($gender);
            $studentElem->appendChild($dob);
            $studentElem->appendChild($cgpa);
            $studentElem->appendChild($address);

            $root->appendChild($studentElem);
        }

        $dom->save(XML_FILE_PATH);
        return true;
    } catch (Exception $e) {
        error_log("XML Sync Error: " . $e->getMessage());
        return false;
    }
}
