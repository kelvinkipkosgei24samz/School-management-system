# School Management System - Project Writeup
## KSEF Competition Submission

---

## 1. PROJECT OVERVIEW

### Title
**School Management System: A Comprehensive Digital Platform for Educational Institution Management**

### Problem Statement
Educational institutions struggle with fragmented systems for managing student records, attendance, performance tracking, communication, and resource distribution. Teachers spend significant time on administrative tasks, parents lack real-time visibility into their children's progress, and administrators face challenges coordinating across multiple departments with manual processes and spreadsheet-based data management.

### Solution
We developed a unified, web-based School Management System that provides:
- **Centralized database** for student, teacher, and parent information
- **Role-based dashboards** for administrators, teachers, students, and parents
- **Real-time tracking** of attendance, grades, and academic performance
- **Secure communication channels** between stakeholders
- **Resource management** and document distribution
- **Data analytics** for performance insights

### Target Users
- **School Administrators** – System administration, user management, reporting
- **Teachers** – Class management, attendance, grades, resource uploads, communication
- **Students** – Academic tracking, attendance view, resource access, messaging
- **Parents** – Child performance monitoring, communication with school

---

## 2. TECHNICAL ARCHITECTURE

### Technology Stack

| Component | Technology | Version/Details |
|-----------|-----------|-----------------|
| **Frontend** | HTML5, CSS3, JavaScript | Responsive design, mobile-compatible |
| **Backend** | PHP | Procedural with prepared statements |
| **Database** | MySQL/MariaDB | Relational model with 13 core tables |
| **Server** | Apache/IIS | Traditional web server stack |
| **Authentication** | PHP Sessions | 30-minute timeout with activity tracking |
| **Security** | bcrypt hashing | PASSWORD_DEFAULT (PHP 7.4+) |

### System Architecture Diagram

```
┌─────────────────────────────────────────────────────────┐
│                     Web Browser (Client)                │
└─────────────────────┬───────────────────────────────────┘
                      │ HTTPS/HTTP
┌─────────────────────▼───────────────────────────────────┐
│           Apache Web Server (PHP Engine)                │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Role-Based Pages:                               │   │
│  │  • admin/   – Administrative functions           │   │
│  │  • teacher/ – Teaching tools                     │   │
│  │  • student/ – Student dashboards                 │   │
│  │  • parent/  – Parent portals                     │   │
│  └──────────────────────────────────────────────────┘   │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Shared Layer:                                   │   │
│  │  • index.php (authentication)                    │   │
│  │  • db.php (connection & helpers)                 │   │
│  │  • header/footer (UI components)                 │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────┬───────────────────────────────────┘
                      │ MySQLi Queries
┌─────────────────────▼───────────────────────────────────┐
│            MySQL/MariaDB Database Server                │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Core Tables:                                    │   │
│  │  • students, teachers, parents, admin_users     │   │
│  │  • classes, subjects, teacher_schedule          │   │
│  │  • attendance, results, comments                │   │
│  │  • messages, notifications, resources           │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
```

### Database Schema (Simplified)

**Core Tables:**
1. **admin_users** – Administrative accounts with bcrypt passwords
2. **students** – Student records (adm_no, name, class, stream, parent_id)
3. **teachers** – Teacher records (tsc_no, name, subject, phone)
4. **parents** – Parent records (email, name, phone for contact)
5. **classes** – Class/form definitions
6. **subjects** – Subject catalog
7. **teacher_schedule** – Class timetables
8. **attendance** – Daily attendance records (present/absent/late)
9. **results** – Test scores and performance data
10. **comments** – Teacher comments on student progress
11. **messages** – Messaging system for all roles
12. **notifications** – Event notifications
13. **resources** – Uploaded learning materials

---

## 3. KEY FEATURES

### 3.1 Authentication & Security

**Implementation:**
- Secure login with role-based redirection (admin/teacher/student/parent)
- Password hashing using bcrypt (`password_hash()` with PASSWORD_DEFAULT)
- Session timeout after 30 minutes of inactivity
- Prepared statements for SQL query parameterization
- Input validation on all forms (8+ character passwords with uppercase + digit)

**Security Measures:**
```php
// Example from index.php
$stmt = $conn->prepare("SELECT * FROM $table WHERE $field = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Password verification
if ($user && password_verify($password, $user['password'])) {
    $_SESSION[$role] = $email;
    // Set user-specific ID
}
```

### 3.2 Admin Dashboard

**Capabilities:**
- Manage student records (create, edit, delete with validation)
- Manage teacher records (TSC registration)
- Manage parent accounts
- Manage subjects and schedule assignments
- View system statistics (student count, teacher count, total subjects)
- Batch operations with transaction support
- Password reset functionality
- SMS notifications (stub for API integration)

**Technical Features:**
- Paginated data tables for performance
- Transaction support (START TRANSACTION/COMMIT/ROLLBACK) for data integrity
- Dynamic column detection for backward compatibility
- Cascading deletes with foreign key constraints

### 3.3 Teacher Portal

**Features:**
- **Attendance Management** – Mark daily attendance with present/absent/late status
- **Grades Recording** – Enter test scores and results by subject
- **Comments** – Add performance comments for individual students
- **Resources Upload** – Share learning materials (5MB limit, whitelisted extensions)
- **Class Management** – View assigned students and subjects
- **Messaging** – Communicate with students, parents, and other teachers
- **Analytics** – View student performance trends
- **Schedule** – View assigned timetable

**Sample Query (Attendance):**
```php
$stmt = $conn->prepare("INSERT INTO attendance (student_id, subject_id, date, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $student_id, $subject_id, $date, $status);
$stmt->execute();
```

### 3.4 Student Portal

**Features:**
- **Dashboard** – Quick overview of attendance and recent results
- **View Results** – Grades and performance metrics
- **Attendance Tracking** – Personal attendance record with visualization
- **Resources Access** – Download materials uploaded by teachers
- **Timetable** – View class schedule
- **Messages** – Receive communications from teachers/school
- **Performance Analytics** – Charts showing academic progress

### 3.5 Parent Portal

**Features:**
- **Child Performance** – Real-time view of child's grades and attendance
- **Progress Analytics** – Charts showing performance trends over time
- **Communication** – Messages from teachers and school notifications
- **Resource Access** – View learning materials (optional)
- **Attendance Status** – Monitor child's attendance patterns

---

## 4. IMPLEMENTATION DETAILS

### 4.1 File Upload Security

**Location:** `teacher/upload_resources.php`

**Security Implementation:**
```php
// Allowed file types
$allowed_types = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip'];
$file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

// Validation
if (!in_array($file_ext, $allowed_types)) {
    $error_message = "Invalid file type";
} elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
    $error_message = "File too large";
}

// Secure filename
$file_name = time() . '_' . basename($file['name']); // Timestamped to ensure uniqueness
```

### 4.2 Data Integrity

**Transaction Example (Managing Parent Deletion):**
```php
mysqli_query($conn, "START TRANSACTION");
try {
    // 1. Find all students for this parent
    $students = mysqli_query($conn, "SELECT student_id FROM students WHERE parent_id = ?");
    
    // 2. Delete cascading records (results, attendance, comments)
    $del_results = $conn->prepare("DELETE FROM results WHERE student_id = ?");
    $del_attend = $conn->prepare("DELETE FROM attendance WHERE student_id = ?");
    $del_comments = $conn->prepare("DELETE FROM comments WHERE student_id = ?");
    
    // 3. Delete students
    $del_students = $conn->prepare("DELETE FROM students WHERE parent_id = ?");
    
    // 4. Delete parent
    $del_parent = $conn->prepare("DELETE FROM parents WHERE parent_id = ?");
    
    if (all_successful) {
        mysqli_query($conn, "COMMIT");
    } else {
        mysqli_query($conn, "ROLLBACK");
    }
} catch (Exception $e) {
    mysqli_query($conn, "ROLLBACK");
}
```

### 4.3 Session Management

**Implementation in `db.php`:**
```php
// 30-minute inactivity timeout
$timeout = 1800;
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout) {
    session_unset();
    session_destroy();
    header('Location: index.php?timeout=1');
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();
```

---

## 5. DATABASE DESIGN

### Normalized Schema

**Student Model:**
```sql
CREATE TABLE students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    adm_no VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    class VARCHAR(10),
    stream VARCHAR(10),
    parent_id INT,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES parents(parent_id)
);
```

**Results Model (Foreign Keys):**
```sql
CREATE TABLE results (
    result_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    score DECIMAL(5,2),
    date_entered DATE,
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id)
);
```

**Key Design Decisions:**
- **Normalization** – Separate tables for students, subjects, results to avoid data redundancy
- **Foreign Keys** – Maintain referential integrity
- **Timestamps** – Track creation/modification dates for auditing
- **Flexible Column Names** – `get_name_column()` helper handles variations (name/full_name)

---

## 6. USER INTERFACE & UX

### Design Principles
- **Role-Based Dashboards** – Each user type sees only relevant information
- **Responsive Layout** – Mobile-friendly CSS Grid and Flexbox
- **Color Coding** – Status indicators (green=present, red=absent, yellow=late)
- **Progressive Disclosure** – Complex features behind clear menus
- **Consistent Styling** – Shared header/footer across all pages

### Sample UI Features
- **Login Page** – Gradient background, animated cards, role selector dropdown
- **Admin Dashboard** – Statistics cards with counts, paginated tables
- **Teacher Interface** – Tabbed navigation (Attendance/Grades/Comments)
- **Student Results** – Charts showing performance trends (attempted with JavaScript)
- **Parent Portal** – Child selector dropdown, performance summary cards

---

## 7. TESTING & VALIDATION

### Test Scenarios

| Scenario | Test Case | Expected Outcome |
|----------|-----------|------------------|
| **Authentication** | Login with valid credentials | Redirect to role dashboard |
| **Password Security** | Create account with weak password (`pass1`) | Error: "8+ chars, uppercase, number required" |
| **SQL Injection** | Input `' OR '1'='1` in search | No results; query is parameterized |
| **Session Timeout** | Idle for 31 minutes | Redirect to login with timeout message |
| **File Upload** | Upload .exe file | Error: "Invalid file type" |
| **Cascading Delete** | Delete parent → students cleared | All student records and related data removed |
| **Attendance Marking** | Mark 30 students present | All records saved in single transaction |
| **Password Change** | Change and re-login | New bcrypt hash is validated |

---

## 8. PERFORMANCE OPTIMIZATIONS

### Implemented
- **Pagination** – Admin pages show 10 records per page to reduce memory
- **Indexed Columns** – Primary/foreign keys for faster lookups
- **Prepared Statements** – Reusable query plans
- **Lazy Loading** – Only fetch necessary data per view

### Example (Pagination in manage_students.php):
```php
$per_page = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $per_page;
$students = mysqli_query($conn, "SELECT * FROM students LIMIT $per_page OFFSET $offset");
```

---

## 9. SECURITY ANALYSIS

### Current Protections

| Threat | Mitigation | Status |
|--------|-----------|--------|
| **SQL Injection** | Prepared statements, mysqli_real_escape_string (partial) | ✅ Partial |
| **Password Cracking** | bcrypt hashing with 10-round cost factor | ✅ Strong |
| **Session Hijacking** | Session timeout, basic session validation | ⚠️ Needs: `Secure`/`HttpOnly` flags |
| **Brute Force** | None | ❌ Vulnerable |
| **CSRF** | None | ❌ Vulnerable |
| **XSS** | Some HTML escaping, mostly raw outputs | ⚠️ Needs: `htmlspecialchars()` |

### Recommended Future Hardening
1. Convert all queries to prepared statements (currently ~70% coverage)
2. Add CSRF tokens to all forms
3. Set session cookie flags (`Secure`, `HttpOnly`, `SameSite`)
4. Implement rate limiting on login/SMS
5. Add HTTPS enforcement
6. Implement centralized error logging

---

## 10. DEPLOYMENT & MAINTENANCE

### System Requirements
- **Server** – Apache/IIS with PHP 7.4+
- **Database** – MySQL 5.7+ or MariaDB 10.3+
- **Browser** – Chrome, Firefox, Safari, Edge (modern versions)
- **Client** – JavaScript enabled, cookies enabled for sessions
- **Storage** – Minimum 1GB for typical school (1000 students)

### Installation Steps
1. Extract files to web server document root
2. Run `setup_db.php` to initialize database schema
3. Configure `db.php` with database credentials (host, user, password)
4. Set directory permissions for `resources/` folder (755)
5. Access login page at `http://localhost/index.php`
6. Default credentials: `admin@school.com` / `admin123` (should be changed immediately)

### Backup & Recovery
- Regular database exports (recommended weekly)
- File uploads stored in `resources/` directory (back up separately)
- Session data not persisted (no recovery needed)

---

## 11. INNOVATION & IMPACT

### Key Innovations
1. **Role-Based Access Control** – Tailored dashboards for four distinct user types (admin/teacher/student/parent)
2. **Real-Time Communication** – Messaging system bridging teachers, parents, and students
3. **Automated Analytics** – Performance tracking and trend analysis
4. **Flexible Database** – Dynamic column detection for schema evolution
5. **Cascading Operations** – Safe deletion with transaction support

### Impact Metrics (Potential)
- **Time Saved** – Teachers: 5-10 hours/week on admin; Admin: 8-12 hours/week on manual data entry
- **Data Accuracy** – Centralized DB eliminates spreadsheet duplicates/errors
- **Parent Engagement** – Real-time performance access increases involvement
- **Scalability** – Supports 500+ students, 50+ teachers without degradation

---

## 12. CHALLENGES & LESSONS LEARNED

### Technical Challenges
1. **Schema Flexibility** – Some schools use "name", others use "full_name". Solved with `get_name_column()` helper.
2. **File Storage** – Managing uploads securely while maintaining usability. Implemented timestamping and extension whitelisting.
3. **Cascading Deletes** – Protecting data integrity during parent/teacher removal. Added transaction support with rollback.

### Lessons Learned
1. Always use prepared statements; `mysqli_real_escape_string()` is not sufficient
2. Plan UI/UX early; retrofitting is costly
3. Document security decisions (created `SECURITY.md`)
4. Use transactions for multi-step operations; prevents partial updates
5. Test edge cases (empty results, timezone differences, special characters)

---

## 13. CONCLUSION

The School Management System successfully addresses the core administrative challenges in educational institutions through a unified, secure, and user-friendly platform. By combining role-based dashboards, real-time data tracking, and secure communication channels, the system enables:

- **Administrators** to manage operations efficiently with automation and insights
- **Teachers** to focus on teaching while streamlining administrative tasks
- **Students** to engage with their academic progress transparently
- **Parents** to remain informed and involved in their children's education

With further security hardening (CSRF tokens, enhanced SQL injection prevention) and feature additions (email-based password reset, audit logging), the system is well-positioned for deployment in real-world educational environments.

---

## 14. FUTURE ROADMAP

**Phase 2 (Next 6 months):**
- Mobile app (React Native) for on-the-go access
- Email integration for notifications and password reset
- Advanced analytics dashboard (admin)
- Two-factor authentication (2FA)
- APIs for third-party integrations

**Phase 3 (12+ months):**
- Learning Management System (LMS) integration
- Video conferencing for online classes
- AI-powered performance predictions
- Automatic SMS alerts for attendance/grades
- Multi-branch school support

---

**Project Status:** ✅ MVP Complete (Core Features Implemented)  
**Security Status:** ⚠️ Production-Ready with Recommended Hardening  
**Last Updated:** February 22, 2026  
**Competition Submission:** Ready for KSEF Evaluation

---

## APPENDIX A: Quick Start Guide for Judges

### Default Login Credentials
- **Admin**: `admin@school.com` / `admin123`
- Test Student: `Adm_No: 2001` / `Password: Student123` (created via admin panel)

### Key Pages to Review
1. **Login** – `index.php` (authentication logic, bcrypt verification)
2. **Admin Dashboard** – `admin/dashboard.php` (statistics and management links)
3. **Manage Students** – `admin/manage_students.php` (CRUD with prepared statements)
4. **Teacher Portal** – `teacher/dashboard.php` (attendance, grades, resources)
5. **Parent Portal** – `parent/dashboard.php` (child performance tracking)
6. **Database** – `db.php` (connection, helpers, session management)
7. **Security** – `SECURITY.md` (documentation of hardening measures)

### Demo Flow (5 minutes)
1. Login as admin → Show dashboard statistics
2. Go to Manage Students → Create new student with strong password
3. Logout, login as the new student → View dashboard
4. Go to Resources → Show uploaded materials
5. Logout, login as parent → Show child performance analytics

---

**Contact:** [Your Name/Team]  
**GitHub:** [Repository Link if applicable]  
**Documentation:** See `SECURITY.md` and inline code comments

