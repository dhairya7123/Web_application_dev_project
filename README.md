# University Student Information and Academic Management System

**Course:** Bachelor of Computer Applications (BCA)  
**Demonstration Deadline:** 30 November 2026  
**Total Marks:** 25  
**Course Outcome:** Develop interactive web applications by integrating front-end and back-end technologies.

| Candidate & Submission Details | Value |
|---|---|
| **Student Name** | Dhairya |
| **Roll Number** | 20241bca0069 |
| **GitHub Repository** | [https://github.com/dhairya7123/Web_application_dev_project.git](https://github.com/dhairya7123/Web_application_dev_project.git) |

---

## 🌟 Overview
The **University Student Information and Academic Management System** is a complete, full-stack web application developed according to the official requirements specified in `courseProject2026.docx`. It provides university academic administrators and staff with facilities to add, edit, delete, and display student records, with full MySQL database storage, client/server validations, and automated XML synchronization.

---

## 🚀 Key Modules & Features

### 1. Module 1: User Login and Registration (Splash Page)
- **Splash Page Requirement:** `index.php` acts as the compulsory entry point (splash page).
- **Authentication:** Validates credentials against MySQL using bcrypt hashed passwords.
- **Registration (`register.php`):** Allows new users/staff to register with instant client-side and server-side validation.
- **Demonstration Account:**
  - **Username:** `admin`
  - **Password:** `admin123`

### 2. Module 2: Student Management (Full CRUD)
- **Add New Student (`student_add.php`):** Enrollment form capturing:
  - Register Number (unique roll number)
  - Student Name
  - Course (BCA, B.Sc CS, B.Tech IT, MCA, etc.)
  - Semester (Semester 1 to Semester 6)
  - Email ID
  - Contact Number (10 digits)
  - Gender, Date of Birth, CGPA, Residential Address
- **Display Student Details (`students.php`):**
  - Live real-time search by name, register number, email, or contact number.
  - Dropdown filter by Course and Semester.
  - Action buttons for Viewing profile, Editing, and Deleting records.
- **Edit Student Details (`student_edit.php`):** Pre-populated edit form with duplicate check.
- **Delete Student Details (`student_delete.php`):** Interactive confirmation modal dialog to prevent accidental deletion.
- **Student Profile View (`student_view.php`):** Printable individual student academic profile card.

### 3. Module 3: Database Management Using MySQL
- **Database:** `student_mgmt_db`
- **Tables:** `users` (authentication) and `students` (academic records).
- **Connection:** PHP PDO with prepared statements, preventing SQL injection.
- **Auto-Bootstrapping:** Database tables and sample seed records are automatically created if not present.
- **SQL File:** Complete export included in `database.sql`.

### 4. Module 4: XML Implementation
- **XML File (`students.xml`):** Stores student records with `<register_number>`, `<name>`, `<course>`, `<semester>`, `<email>`, `<contact_number>`, `<cgpa>`, and `<address>`.
- **Dedicated XML Page (`xml_records.php`):** Accessible via a prominent navigation link. Displays student records parsed directly from `students.xml` using PHP SimpleXML, and provides a raw XML code viewer.
- **Auto-Sync:** Adding, editing, or deleting a student record automatically updates `students.xml`.
- **Browser-Side XSLT (`students.xsl`):** Opening `students.xml` directly in any modern browser renders it as a styled university academic table.

---

## 💻 Tech Stack
- **Front-End:** HTML5, CSS3 (responsive custom design system), JavaScript (validation & UI interactivity)
- **Back-End:** PHP 8.x
- **Database:** MySQL 8.x
- **Markup / Data Exchange:** XML 1.0 & XSLT
- **Server Environment:** XAMPP / WAMP (Apache & MySQL)

---

## 📂 Project Directory Structure
```
├── assets/
│   ├── css/
│   │   └── style.css            # Responsive CSS stylesheet
│   └── js/
│       ├── validation.js        # Form validation scripts (Login, Register, Students)
│       └── main.js              # Live search, filters, modal dialogs
├── config/
│   ├── db.php                   # Database connection (PDO) & XML sync routine
│   └── auth.php                 # Session protection & authentication helpers
├── includes/
│   ├── header.php               # Top navigation bar & flash alert handler
│   └── footer.php               # Footer & modal dialog markup
├── screenshots/                 # Captured output screenshots for submission
│   ├── 01_splash_login.png
│   ├── 02_user_registration.png
│   ├── 03_academic_dashboard.png
│   ├── 04_students_directory.png
│   ├── 05_add_new_student.png
│   ├── 06_student_profile_view.png
│   ├── 07_edit_student.png
│   ├── 08_xml_records_management.png
│   └── 09_xml_raw_transformed_view.png
├── index.php                    # Splash Page: User Login
├── register.php                 # User Registration
├── dashboard.php                # Academic Dashboard & Key Metrics
├── students.php                 # Students Directory (CRUD Display)
├── student_add.php              # Add New Student (CRUD Create)
├── student_edit.php             # Edit Student (CRUD Update)
├── student_delete.php           # Delete Student (CRUD Delete)
├── student_view.php             # Student Profile Card (Printable)
├── xml_records.php              # Dedicated XML Display Page (Module 4)
├── students.xml                 # XML Student Records Document
├── students.xsl                 # XSL Stylesheet for browser-rendered XML
├── database.sql                 # MySQL Database Schema & Seed Data
├── PROJECT_REPORT.md            # Comprehensive Project Report (Markdown)
├── PROJECT_REPORT.docx          # Official Project Report with screenshots (Word)
├── courseProject2026.docx       # Original Project Requirements Document
└── README.md                    # Project Readme
```

---

## 🔧 How to Run the Application on Localhost

1. **Start XAMPP:**
   - Open **XAMPP Control Panel**.
   - Start **Apache** and **MySQL** modules.

2. **Access the Application in Browser:**
   - Open any browser (Google Chrome, Microsoft Edge, Mozilla Firefox).
   - Navigate to:
     ```
     http://localhost/student_management/index.php
     ```

3. **Log in:**
   - Use default admin credentials:
     - **Username:** `admin`
     - **Password:** `admin123`
   - Or click **Sign Up** to create a new user account.

4. **Access the XML Page:**
   - Click **XML Records** in the navigation bar or visit:
     ```
     http://localhost/student_management/xml_records.php
     ```
   - To view the XSLT-transformed XML file directly:
     ```
     http://localhost/student_management/students.xml
     ```

---

## 📋 Evaluation Scheme (25 Marks) Mapping
| Sl. No. | Component | Marks | Implemented Features |
|---|---|---|---|
| 1 | HTML and CSS | 5 | Responsive UI, semantic HTML5, cards, badges, modal dialogs, CSS grid/flexbox |
| 2 | PHP Programming | 5 | Modular architecture, PDO prepared statements, session management, input sanitization |
| 3 | Database (MySQL) | 5 | Relational `users` and `students` tables, indexes, full CRUD operations, `database.sql` |
| 4 | XML Implementation | 5 | `students.xml`, auto-sync on CRUD, dedicated `xml_records.php` viewer, `students.xsl` |
| 5 | Viva Voce & Demonstration | 5 | Live working project on XAMPP, sample records pre-seeded, complete `PROJECT_REPORT.docx` |
| **Total** | | **25** | |
