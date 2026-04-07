# School Portal - Setup Guide & Checkpoint Checklist

## FOLDER STRUCTURE
```
school_portal/
│
├── index.php           ← Login page (everyone uses this)
├── login_check.php     ← Checks login, redirects to correct portal
├── logout.php          ← Destroys session, sends to login
├── style.css           ← All CSS styles (shared)
├── db.php              ← Database connection (shared)
├── database.sql        ← Run this in phpMyAdmin first!
│
├── student/
│   ├── dashboard.php       ← Profile + stats
│   ├── attendance.php      ← Subject-wise attendance %
│   ├── marks.php           ← Marks / results
│   ├── timetable.php       ← View timetable
│   └── announcements.php   ← View notices
│
└── teacher/
    ├── dashboard.php       ← Stats + quick links
    ├── students.php        ← Add / Edit / Delete students (CRUD)
    ├── attendance.php      ← Mark attendance
    ├── marks.php           ← Upload marks
    ├── announcements.php   ← Post announcements
    └── timetable.php       ← Manage timetable
```

---

## STEP 1 — SETUP DATABASE
1. Open phpMyAdmin → go to SQL tab
2. Paste contents of `database.sql` and click Go
3. This creates the database with sample data

---

## STEP 2 — CONFIGURE DB CONNECTION
Open `db.php` and set:
```php
$host = "localhost";
$user = "root";
$pass = "";          // your MySQL password
$db   = "school_portal";
```

---

## STEP 3 — PUT FILES ON XAMPP/WAMP
Copy the `school_portal` folder to:
- XAMPP → `C:/xampp/htdocs/school_portal/`
- WAMP  → `C:/wamp/www/school_portal/`

Then open: `http://localhost/school_portal/`

---

## TEST LOGINS (from sample data)
| Role    | Email              | Password    |
|---------|--------------------|-------------|
| Teacher | sharma@school.com  | teacher123  |
| Student | rahul@school.com   | student123  |

---

## ✅ CHECKPOINT CHECKLIST

### Student Portal Checkpoints
- [ ] **Login** — Student logs in with email + password
- [ ] **Dashboard** — Shows name, roll number, stats (subjects, announcements, fee status)
- [ ] **Profile** — Shows name, email, roll number, class, fee status
- [ ] **Attendance** — Shows present/absent count and % per subject, red if below 75%
- [ ] **Marks** — Shows marks for each exam per subject with percentage
- [ ] **Timetable** — Shows day/subject/time, has print button
- [ ] **Announcements** — Lists all teacher announcements with date
- [ ] **Logout** — Clears session, returns to login

### Teacher Portal Checkpoints
- [ ] **Login** — Teacher logs in and reaches teacher dashboard
- [ ] **Dashboard** — Shows total students, subjects, announcements + quick action buttons
- [ ] **Add Student** — Fill form, student gets added to users + students table
- [ ] **Edit Student** — Edit name and class of existing student
- [ ] **Delete Student** — Removes student from both tables with confirmation
- [ ] **Mark Attendance** — Select student + subject + date + status, saves or updates
- [ ] **View Attendance** — Recent 20 attendance records shown below form
- [ ] **Upload Marks** — Select student + subject, enter exam name and marks
- [ ] **Delete Marks** — Remove any marks record
- [ ] **Post Announcement** — Textarea form, saves to DB with teacher name
- [ ] **Delete Announcement** — Remove any announcement
- [ ] **Add Timetable Slot** — Select subject, day, time slot
- [ ] **Delete Timetable Slot** — Remove slot with confirmation
- [ ] **Logout** — Clears session

---

## HOW THE LOGIN WORKS (simple explanation)
1. User fills email + password in `index.php`
2. Form submits to `login_check.php`
3. PHP checks DB: `SELECT * FROM users WHERE email=? AND password=MD5(?)`
4. If found → save user info in `$_SESSION` → redirect to student or teacher portal
5. Every page checks `$_SESSION['role']` at the top — if wrong role, redirect to login
6. `logout.php` calls `session_destroy()` and goes back to login

---

## DATABASE TABLES (simple summary)
| Table         | What it stores                        |
|---------------|---------------------------------------|
| users         | name, email, password, role           |
| students      | class, fee status (linked to users)   |
| subjects      | subject name, which teacher           |
| attendance    | who, which subject, date, present/absent |
| marks         | who, which subject, exam name, marks  |
| timetable     | subject, day, time slot               |
| announcements | teacher message + timestamp           |
