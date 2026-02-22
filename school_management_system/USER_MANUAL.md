# School Management System - USER MANUAL

## For KSEF Judges & Users

**Version:** 1.0  
**Last Updated:** February 22, 2026  

---

## TABLE OF CONTENTS

1. Getting Started
2. Administrator Guide
3. Teacher Guide
4. Student Guide
5. Parent Guide
6. Troubleshooting
7. FAQ

---

## 1. GETTING STARTED

### 1.1 System Access

**URL:** `http://localhost/index.php` (or your server URL)

**Supported Browsers:**
- Chrome (recommended)
- Firefox
- Safari
- Edge

### 1.2 First-Time Login

**Default Credentials:**
```
Email: admin@school.com
Password: admin123
Role: Admin
```

⚠️ **IMPORTANT:** Change the default admin password immediately after first login:
1. Click "Change Password" in the top menu
2. Enter current password: `admin123`
3. Enter new password (must be 8+ characters with uppercase letter and number)
4. Click "Update"

### 1.3 Creating Test Accounts

For demonstration purposes:

**Test Student:**
- Admission No: `2001`
- Full Name: `Test Student`
- Class: `Form 4A`
- Stream: `Science`
- Password: `Student@123`

**Test Teacher:**
- TSC No: `1001`
- Full Name: `Test Teacher`
- Subject: `Mathematics`
- Password: `Teacher@123`

**Test Parent:**
- Email: `parent@school.com`
- Name: `Test Parent`
- Password: `Parent@123`

---

## 2. ADMINISTRATOR GUIDE

### 2.1 Administrator Dashboard

**Access:** Login as admin → Click "Dashboard"

**Feature:** Overview of all school statistics

**What You'll See:**
- Total Students count
- Total Teachers count
- Total Subjects count
- Total Parents count

**Purpose:** Quick system overview; helps verify data has been entered correctly

### 2.2 Managing Students

**Access:** Dashboard → "Manage Students"

#### Creating a New Student

1. Click **"Add New Student"** button (green button at top)
2. Fill in the form:
   - **Admission No:** Unique ID (e.g., 2001, 2002)
   - **Full Name:** Student's complete name
   - **Class:** Select from dropdown (e.g., Form 4A)
   - **Stream:** Select stream (e.g., Science, Arts)
   - **Parent:** Select from parent dropdown (or create parent first)
   - **Password:** Must be 8+ characters, with uppercase letter and number
     - ✅ Good: `Student@123`
     - ❌ Bad: `student123` (no uppercase)
     - ❌ Bad: `pass1` (too short)

3. Click **"Save"** button
4. You'll see a success message

#### Viewing Student List

- Table shows all students with:
  - Admission Number
  - Name
  - Class
  - Stream
  - Parent Name
  - Delete button

**Pagination:** If more than 10 students, pages appear at bottom

#### Editing a Student

Currently, editing is done via delete + recreate. Future versions will add direct edit.

#### Deleting a Student

⚠️ **WARNING:** Deleting a student also deletes:
- All attendance records
- All grade records
- All comments

**How to Delete:**
1. Find student in table
2. Click red "Delete" button
3. Confirm deletion (or click Cancel to abort)

**Note:** All related records are automatically deleted (cascading delete with transaction support)

### 2.3 Managing Teachers

**Access:** Dashboard → "Manage Teachers"

#### Adding Teacher

1. Click **"Add Teacher"** (green button)
2. Fill form:
   - **TSC Number:** Teacher's registration number
   - **Full Name:** Teacher name
   - **Subject:** Assigned subject
   - **Phone:** Contact number
   - **Password:** 8+ chars with uppercase + number

3. Click **"Save"**

#### Viewing Teachers

- List shows all teachers with phone numbers
- Delete button to remove (also removes subject assignments)

### 2.4 Managing Parents

**Access:** Dashboard → "Manage Parents"

#### Adding Parent

1. Click **"Add Parent"** button
2. Fill form:
   - **Email:** Unique email address (used for login)
   - **Name:** Parent's name
   - **Phone:** Contact number
   - **Password:** 8+ chars with uppercase + number

3. Click **"Save"**

**Note:** Parents use email to login, not username

### 2.5 Managing Subjects

**Access:** Dashboard → "Manage Subjects"

#### Adding Subject

1. Click **"Add Subject"** button
2. Fill form:
   - **Subject Name:** (e.g., "Mathematics", "English", "Physics")
   - **Teacher:** Select which teacher teaches this

3. Click **"Save"**

#### Viewing Subjects

- Shows all subjects and assigned teachers
- Click Delete to remove (removes subject but teacher remains)

### 2.6 System Settings

#### Password Reset

If users forget passwords or accounts are compromised:

1. Go to **"Reset Password"** (if available in admin menu)
2. Select user type (Student/Teacher/Parent)
3. Select the user
4. Click "Reset"
5. Generate temporary password
6. Inform user to change on next login

#### Notifications/SMS

For sending bulk messages:

1. Go to **"Send SMS"** (admin menu)
2. Select recipient type (Parents/Teachers/Students)
3. Enter message
4. Click "Send"

**Note:** Currently a stub function. To activate:
- Get API key from SMS provider (AfricasTalking, Twilio, etc.)
- Update `send_sms()` function in db.php with API call

---

## 3. TEACHER GUIDE

### 3.1 Teacher Dashboard

**Access:** Login with your TSC number

**Shows:**
- List of your assigned classes
- Quick stats on students
- Links to main functions

### 3.2 Marking Attendance

**Access:** Dashboard → "Mark Attendance"

#### Daily Attendance

1. Select date (defaults to today)
2. See list of all students in your classes
3. For each student, click:
   - **Present** (green) – Student attended
   - **Absent** (red) – Student did not attend
   - **Late** (yellow) – Student arrived late

4. All students will show as "not marked" until you click one
5. Click **"Submit Attendance"** at bottom
6. Success message confirms save

#### Viewing Attendance History

- Go to **"Manage Attendance"**
- See all attendance records in table format
- Can click "Edit" to change past records
- Can click "Delete" to remove entries

### 3.3 Recording Grades

**Access:** Dashboard → "Record Results"

#### Entering a Grade

1. Click **"Add Result"** button
2. Fill form:
   - **Student:** Select from dropdown
   - **Subject:** Select subject you teach
   - **Score:** Enter mark (0-100)
   - **Date:** When was this test/exam

3. Click **"Save"**

#### Viewing Grades

- Go to **"Manage Results"**
- See all grades you've entered
- Edit or delete as needed

### 3.4 Adding Student Comments

**Access:** Dashboard → "Add Comments"

#### Entering Comments

1. Click **"Add New Comment"** button
2. Fill form:
   - **Student:** Select student
   - **Comment:** Write feedback (e.g., "Excellent participation", "Needs help with quadratic equations")

3. Click **"Save"**

**Purpose:** Comments help students and parents understand progress beyond just grades

#### Viewing All Comments

- Go to **"Manage Comments"**
- See all your comments in chronological order
- Edit or delete as neededaa

### 3.5 Uploading Learning Resources

**Access:** Dashboard → "Upload Resources"

#### Uploading Files

1. Click **"Choose File"** button
2. Select document from computer
3. Fill in:
   - **Subject/Topic:** What this resource is about (e.g., "Mathematics – Chapter 5")
   - **Description:** Brief description for students

4. Click **"Upload"**
5. File automatically saved to `resources/` folder

**Allowed File Types:**
- PDF, DOC, DOCX (Word documents)
- XLS, XLSX (Excel spreadsheets)
- PPT, PPTX (Presentations)
- TXT (Text files)
- ZIP (Compressed archives)

**Size Limit:** Maximum 5MB per file

#### Students Accessing Resources

- Students can go to "Resources" → View all uploaded materials
- Click download to get file

### 3.6 Sending Messages

**Access:** Dashboard → "Messages"

#### Sending Message

1. Click **"Send Message"** button
2. Select recipient:
   - Specific student
   - Specific parent
   - All parents
   - All students

3. Type message
4. Click **"Send"**

**Recipients will receive:**
- Message appears in their inbox
- Notification (if system has email configured)

### 3.7 Viewing Schedule

**Access:** Dashboard → "View Schedule"

Shows your assigned timetable:
- Which classes you teach
- Which times
- Which days

(Admin sets this up; teachers view only)

---

## 4. STUDENT GUIDE

### 4.1 Student Dashboard

**Access:** Login with your Admission Number

**See:**
- Your recent grades
- Your attendance summary
- Quick links to main areas

### 4.2 Viewing Your Grades

**Access:** Dashboard → "View Results"

See all your test scores organized by subject
- Subject name
- Score received
- Date of exam/test

**Click individual result to see details**

### 4.3 Checking Your Attendance

**Access:** Dashboard → "View Attendance"

See:
- How many days you've been present
- How many days absent
- How many days late

**Percentage:** Calculated as (Present days ÷ Total school days) × 100

### 4.4 Downloading Learning Resources

**Access:** Dashboard → "Resources"

See all materials uploaded by teachers:
- Resource title
- Subject/topic
- Description
- Upload date

**To download:**
1. Click file name or "Download" button
2. File saves to your Downloads folder
3. Open with appropriate program (PDF reader, Word, etc.)

### 4.5 Viewing Class Schedule

**Access:** Dashboard → "View Timetable"

See your class schedule:
- What subject at what time
- Which teacher teaches it
- Which day of week

### 4.6 Reading Messages

**Access:** Dashboard → "Messages"

See messages from:
- Teachers
- School administration
- Parents (if system links accounts)

**Unread messages** shown in bold
**Received date** shown for each message

---

## 5. PARENT GUIDE

### 5.1 Parent Dashboard

**Access:** Login with your email address (not username)

### 5.2 Viewing Child's Performance

**Access:** Dashboard → "View Child Performance"

#### Step 1: Select Child
- Dropdown shows all children linked to your account
- Click a child's name to view

#### Step 2: Performance Summary
See at-a-glance stats:
- **Average Score:** Child's average across all subjects
- **Attendance Rate:** Percentage of days present
- **Recent Grades:** Last 10 test scores
- **Attendance Details:** Present, absent, late counts

#### Step 3: Detailed Breakdown

**Grades by Subject:**
- Subject name
- Score received
- Date of exam

**Attendance Timeline:**
- Date
- Status (Present/Absent/Late)

### 5.3 Reading Messages

**Access:** Dashboard → "Messages"

See communications from:
- Teachers
- School administration

**Purpose:** Stay updated on child's progress, upcoming events, important notices

---

## 6. TROUBLESHOOTING

### Issue: "Forgotten Password"

**Solution:**
1. Go to login page
2. Look for "Forgot Password" link (if available)
3. Enter email/username
4. Follow reset instructions (sent to email if configured)

**Alternative (if no email recovery):**
- Contact school admin to reset your password

### Issue: "Access Denied" or "You must log in"

**Solution:**
1. Check that you're logged in (look for "Logout" button at top right)
2. If logged out, login again
3. Make sure you selected correct role (Admin/Teacher/Student/Parent)

### Issue: "Session Expired"

**Reason:** You were inactive for more than 30 minutes

**Solution:**
1. System automatically logged you out for security
2. Login again with your credentials
3. Your data is saved; just need to re-authenticate

### Issue: "File Upload Failed"

**Possible Reasons:**
- File is too large (max 5MB)
- File type not allowed (only PDF, Word, Excel, PowerPoint, TXT, ZIP)
- Permissions issue on server

**Solution:**
1. Check file size (right-click → Properties)
2. Check file type (correct extension)
3. Contact school IT if problem persists

### Issue: "Cannot create account" or database error

**Solution:**
- Ensure you're using correct data format:
  - Unique admission numbers for students
  - Unique email addresses for parents
  - Passwords must have uppercase + number
  - No special characters in names

### Issue: "No students/teachers/parents showing"

**Solution:**
- Perhaps none have been created yet
- Admin needs to create users first before they can login
- Check by going to Manage Students/Teachers/Parents

### Issue: "Can't see other students' grades"

**Solution (expected behavior):**
- Students can only see their own grades (security feature)
- Parents can only see their own child's grades
- Teachers can only see their assigned students
- Only admins see all records

This is by design to protect privacy.

---

## 7. FREQUENTLY ASKED QUESTIONS

### Q: Is my data secure?

**A:** Yes. 
- Passwords are encrypted with bcrypt (can't be read even if stolen)
- Database queries use prepared statements (prevents hacking)
- Sessions timeout after 30 minutes (prevents account hijacking)
- Role-based access (you only see data you're supposed to see)

### Q: How often is data backed up?

**A:** 
- This depends on your school's IT team
- **Recommended:** Daily backups
- Ask school admin about backup schedule

### Q: Can I use this on my mobile phone?

**A:** 
- **Yes** – The website works on phones (responsive design)
- Go to same URL on your phone
- Interface automatically adjusts for small screens
- **Future:** Phase 2 will include dedicated mobile apps

### Q: What happens if I forget my password?

**A:** 
1. If "Forgot Password" link exists, use it (sends reset email)
2. Otherwise, contact school admin for password reset
3. Admin can give you a temporary password
4. Change it immediately after logging in

### Q: Can parents see other parents' children?

**A:** No. 
- Each parent account is linked to specific children
- You can only see YOUR child's data
- This is enforced by the system for privacy

### Q: How many students can the system handle?

**A:** 
- Designed for up to **500+ users** without problems
- Can be expanded if needed with database optimization
- Performance tested at this scale

### Q: What if I have a bug to report?

**A:** 
- Contact school IT administrator
- Provide details: What were you doing? What happened?
- Admin can forward to development team

### Q: Can I export student records?

**A:** 
- Not yet (Phase 1 limitation)
- Phase 2 will add export to Excel/CSV
- For now, school IT can directly query database

### Q: Will my internet speed affect performance?

**A:** 
- System works on local networks (no cloud dependency)
- Even slow internet (2Mbps) sufficient if server on local LAN
- File uploads/downloads depend on file size and internet speed

### Q: Is this GDPR compliant?

**A:** 
- No (GDPR is European regulation)
- System complies with Kenya's Data Protection Act
- School must have data privacy policy for parents

### Q: Can teachers see students' passwords?

**A:** 
- No. Even school admins cannot see passwords
- Passwords are one-way encrypted with bcrypt
- If forgotten, must be reset (not retrieved)

### Q: What if the server crashes?

**A:** 
- System goes offline
- Contact school IT to restart server
- Data is safe (stored in database backups)
- Recommended: Daily backups by IT team

### Q: Can I customize the system?

**A:** 
- Yes – Full source code provided
- Your school's IT team can modify
- We provide documentation for changes

### Q: What if I want new features?

**A:** 
- Phase 2 roadmap available (mobile app, email, analytics)
- Contact development team for custom features
- Future versions will be released regularly

---

## DEFAULT CREDENTIALS (FOR TESTING)

```
ADMIN LOGIN:
Email: admin@school.com
Password: admin123

TEST STUDENT:
Admission No: 2001
Password: Student@123

TEST TEACHER:
TSC No: 1001
Password: Teacher@123

TEST PARENT:
Email: parent@school.com
Password: Parent@123
```

⚠️ **Change all passwords after first login for security**

---

## QUICK START CHECKLIST

For school implementing this system:

- [ ] Install system on server
- [ ] Run setup_db.php to create database tables
- [ ] Login as admin and change password
- [ ] Create teacher accounts
- [ ] Create parent accounts
- [ ] Create student accounts (link to parents)
- [ ] Create subject list and assign teachers
- [ ] Brief teachers on marking attendance/grades
- [ ] Brief parents & students on account access
- [ ] Set up daily backups with IT team
- [ ] Monitor system for first week

---

**For Support:** Contact school administrator or IT team

**Documentation Version:** 1.0  
**Last Updated:** February 22, 2026

