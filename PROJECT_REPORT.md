# UNIVERSITY STUDENT INFORMATION AND ACADEMIC MANAGEMENT SYSTEM
**Course:** Bachelor of Computer Applications (BCA)  
**Course Outcome:** Develop interactive web applications by integrating front-end and back-end technologies.  
**Demonstration Deadline:** 30 November 2026  
**Total Marks:** 25  

| Candidate & Submission Details | Value |
|---|---|
| **Student Name** | Dhairya |
| **Roll Number** | 20241bca0069 |
| **GitHub Repository** | [https://github.com/dhairya7123/Web_application_dev_project.git](https://github.com/dhairya7123/Web_application_dev_project.git) |

---

## 1. Introduction
The **University Student Information and Academic Management System (SIS)** is a comprehensive, production-grade web-based portal developed to manage student academic records efficiently. In modern academic institutions, managing student data manually or across disparate sheets introduces redundancy, data inconsistency, and access delays.

This system addresses those challenges by providing a secure, centralized web portal that allows administrators and academic staff to perform complete student lifecycle operations—including enrolling new students, updating academic details, deleting obsolete records, and querying directory records. In addition to relational database storage via MySQL, the system implements an XML data management component that stores records in an extensible markup format (`students.xml`) and renders it dynamically through a dedicated web interface.

---

## 2. Project Objectives
1. **Interactive User Interface:** Design an intuitive, responsive, and visually appealing web interface using modern HTML5 and CSS3 principles.
2. **Client-Side Form Validation:** Implement robust client-side validation using vanilla JavaScript to provide instant user feedback and ensure data integrity before submission.
3. **Server-Side Processing & Security:** Implement server-side business logic and authentication using PHP, utilizing prepared statements, password hashing, and session management.
4. **Relational Database Management:** Architect and configure a relational MySQL database schema (`student_mgmt_db`) to perform Create, Read, Update, and Delete (CRUD) operations reliably.
5. **XML Integration:** Implement an XML document storage system (`students.xml`) with XSLT stylesheet styling (`students.xsl`) to demonstrate multi-format data storage and accessibility.
6. **Full-Stack Technology Integration:** Seamlessly integrate the presentation layer, application layer, database layer, and XML storage layer into a unified system.

---

## 3. System Architecture

The application adopts a standard **Multi-Tier Web Architecture**:

```
+-------------------------------------------------------------+
|                     PRESENTATION LAYER                       |
|   HTML5  |  CSS3 (Custom Theme)  |  JavaScript (Validation)  |
+------------------------------+------------------------------+
                               |  HTTP / Forms / AJAX
                               v
+-------------------------------------------------------------+
|                     APPLICATION LAYER                       |
|  PHP 8.x Engine (Session Auth, Business Logic, XML Sync)    |
|  - index.php (Splash)    - student_add.php   - xml_records   |
|  - dashboard.php         - student_edit.php                  |
|  - students.php          - student_delete.php                |
+------------------------------+------------------------------+
            |                                    |
            v                                    v
+-----------------------+              +----------------------+
|    DATABASE LAYER     |              |    XML COMPONENT     |
| MySQL Database Server |              | students.xml &       |
| - users table         |              | students.xsl         |
| - students table      |              | (Auto-synchronized)  |
+-----------------------+              +----------------------+
```

### Architecture Components:
1. **Presentation Layer:** Designed using HTML5 semantics and a bespoke CSS3 design system incorporating CSS variables, flexbox, and responsive CSS grid. Client-side validation scripts (`assets/js/validation.js`) provide real-time field validation.
2. **Application Layer:** PHP 8 backend handlers that authenticate users, sanitize input, manage user sessions, coordinate database queries via PDO, and generate XML data nodes.
3. **Database Layer:** MySQL relational database management system storing persistent records across indexed relational tables.
4. **XML Component:** A dedicated XML document (`students.xml`) linked to an Extensible Stylesheet Language (`students.xsl`) that can be parsed via PHP DOM/SimpleXML or rendered directly in web browsers.

---

## 4. Module Descriptions

### Module 1: User Login and Registration (Splash Page)
- **Splash Page Requirement:** `index.php` acts as the compulsory entry point (splash page) of the application.
- **Authentication:** Enforces user credentials check against `users` table using `password_verify()` with bcrypt password hashing.
- **New User Registration:** `register.php` allows new administrative and academic staff members to create accounts with full field validation.
- **Session Protection:** All core academic modules are protected by `require_login()`, preventing unauthorized access.

### Module 2: Student Management (CRUD Operations)
- **Add New Student:** Comprehensive form capturing Register Number, Full Name, Course, Semester, Email, Contact Number, Gender, Date of Birth, CGPA, and Address.
- **Display Student Details:** Paginated, searchable directory table with real-time text filter and dropdown filters for course and semester.
- **Edit Student Details:** Secure update form pre-populated with student information, supporting modifications while enforcing uniqueness of register numbers.
- **Delete Student Details:** Safe record deletion with a modal confirmation dialog to prevent accidental data loss.

### Module 3: Database Management Using MySQL
- **Database Engine:** MySQL 8.0 InnoDB engine with UTF-8 (`utf8mb4`) character set.
- **Schema Management:** Clean SQL script `database.sql` providing table creation commands and pre-seeded demonstration records.
- **Data Integrity:** Primary keys, unique constraints on `reg_no` and `email`, and automatic timestamp tracking for creation and updates.

### Module 4: XML Implementation
- **XML File (`students.xml`):** Stores structured student records with root element `<university_students>` and child nodes `<student>`.
- **Dedicated XML Viewer (`xml_records.php`):** Accessible via top navigation; displays records parsed directly from the XML document using PHP SimpleXML alongside a raw XML source inspector.
- **Dual-Way Synchronization:** Automatic synchronization upon adding, editing, or deleting student records, as well as a one-click manual synchronization trigger.
- **Browser-Side XSLT (`students.xsl`):** Allows raw `students.xml` to render directly in web browsers as a formatted table.

---

## 5. Database Design

### Database Name: `student_mgmt_db`

#### Table 1: `users`
Stores credentials and details of authenticated system users.

| Column | Data Type | Key / Constraint | Description |
|---|---|---|---|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| `username` | VARCHAR(50) | UNIQUE, NOT NULL | Staff login username |
| `full_name` | VARCHAR(100) | NOT NULL | User's full display name |
| `email` | VARCHAR(100) | UNIQUE, NOT NULL | Official email address |
| `password` | VARCHAR(255) | NOT NULL | Bcrypt hashed password string |
| `role` | VARCHAR(20) | DEFAULT 'admin' | User role (admin/staff) |
| `created_at`| TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Account creation timestamp |

#### Table 2: `students`
Stores core academic records and student profiles.

| Column | Data Type | Key / Constraint | Description |
|---|---|---|---|
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique record ID |
| `reg_no` | VARCHAR(30) | UNIQUE, NOT NULL | University Register Number (e.g. BCA2026001) |
| `name` | VARCHAR(100) | NOT NULL | Student's full legal name |
| `course` | VARCHAR(50) | NOT NULL | Degree Program (BCA, B.Sc CS, etc.) |
| `semester` | VARCHAR(20) | NOT NULL | Current academic semester (Semester 1 - 6) |
| `email` | VARCHAR(100) | NOT NULL | Student email ID |
| `contact_no`| VARCHAR(15) | NOT NULL | 10-digit mobile phone number |
| `gender` | VARCHAR(10) | DEFAULT 'Male' | Gender identification |
| `dob` | DATE | NULL | Date of Birth |
| `cgpa` | DECIMAL(3,2) | DEFAULT 0.00 | Cumulative Grade Point Average |
| `address` | TEXT | NULL | Residential contact address |
| `created_at`| TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Record enrollment timestamp |
| `updated_at`| TIMESTAMP | ON UPDATE CURRENT_TIMESTAMP| Last modification timestamp |

---

## 6. Program Implementation & Source Code Repository

**GitHub Repository:** [https://github.com/dhairya7123/Web_application_dev_project.git](https://github.com/dhairya7123/Web_application_dev_project.git)  
**Student Name:** Dhairya  
**Roll Number:** 20241bca0069  

### Key Files in Codebase:
1. `config/db.php`: Database connection via PDO with auto-initialization and XML synchronization routine.
2. `config/auth.php`: Session control, user authentication checks, and flash messaging helpers.
3. `index.php`: Splash login page with authentication handling.
4. `register.php`: User registration form with validation.
5. `dashboard.php`: Administrative dashboard with key metrics and recent enrollments.
6. `students.php`: Student directory with live search, filters, and action buttons.
7. `student_add.php`: New student insertion form with client/server validation.
8. `student_edit.php`: Student modification form with duplicate check.
9. `student_delete.php`: Student deletion handler with XML sync.
10. `student_view.php`: Printable individual student academic profile.
11. `xml_records.php`: Dedicated XML page displaying student records read from `students.xml`.
12. `students.xml`: XML data file storing all student records.
13. `students.xsl`: XSLT stylesheet transforming raw XML into formatted HTML in browsers.
14. `database.sql`: SQL database export script.
15. `assets/css/style.css`: Unified CSS stylesheet.
16. `assets/js/validation.js`: JavaScript validation routines.
17. `assets/js/main.js`: Interactive UI logic, live search, and modal handlers.

---

## 7. Output Screenshots

The system outputs have been captured and archived in the `screenshots/` directory:

1. **Figure 1: Splash Page / User Login (`screenshots/01_splash_login.png`)**  
   *Displays the university login portal with default credentials hint.*
2. **Figure 2: User Registration (`screenshots/02_user_registration.png`)**  
   *Displays new user account creation with client and server validation.*
3. **Figure 3: Academic Dashboard (`screenshots/03_academic_dashboard.png`)**  
   *Overview of metrics: Total Students, Courses, Semesters, and XML Synced records.*
4. **Figure 4: Students Directory (`screenshots/04_students_directory.png`)**  
   *Complete student listing with search bar, course/semester filters, and CRUD action buttons.*
5. **Figure 5: Add New Student Form (`screenshots/05_add_new_student.png`)**  
   *Comprehensive input form with real-time field validation.*
6. **Figure 6: Student Academic Profile (`screenshots/06_student_profile_view.png`)**  
   *Detailed student profile card with printable layout.*
7. **Figure 7: Edit Student Form (`screenshots/07_edit_student.png`)**  
   *Pre-filled form allowing modification of student information.*
8. **Figure 8: XML Records Management Page (`screenshots/08_xml_records_management.png`)**  
   *Dedicated page displaying XML-parsed student records and raw XML code viewer.*
9. **Figure 9: Browser XSLT Transformed XML View (`screenshots/09_xml_raw_transformed_view.png`)**  
   *Direct browser rendering of `students.xml` transformed via `students.xsl`.*

---

## 8. Conclusion
The **University Student Information and Academic Management System** successfully fulfills all requirements outlined in the BCA Course Project 2026 specification. By integrating front-end technologies (HTML5, CSS3, JavaScript) with server-side programming (PHP 8), relational database management (MySQL), and XML storage/XSLT transformations, the application provides an interactive, secure, and resilient platform for academic data management. All four core CRUD operations and XML synchronization features operate seamlessly in local server environments such as XAMPP/WAMP.

**Repository:** [https://github.com/dhairya7123/Web_application_dev_project.git](https://github.com/dhairya7123/Web_application_dev_project.git)  
**Submitted by:** Dhairya (Roll No: 20241bca0069)
