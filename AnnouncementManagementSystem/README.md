# Announcements – Smart Classroom & Announcement Management System

> **Announcements** is a modern, responsive, full-stack classroom communication and announcement management platform inspired by Google Classroom. Built on **Laravel**, **PHP**, **MySQL**, **Bootstrap 5**, **Vanilla JavaScript**, and **FullCalendar.js**, it bridges the gap between instructors and students with streamlined classroom joining codes, real-time read receipts, multi-format file distribution, categorized announcement feeds, deadline tracking, interactive comments, and database notifications.

---

## 1. Project Overview & Location

- **Project Name:** Announcements – Smart Classroom & Announcement Management System
- **Project Directory:** `D:\laravel project\AnnouncementManagementSystem`
- **Architecture:** Laravel MVC (Model-View-Controller)
- **CSS Framework:** Bootstrap 5.3 + Bootstrap Icons
- **Scripting:** Modern Vanilla JavaScript (No React, Vue, or Next.js)
- **Database:** MySQL / MariaDB (UTF-8 Unicode)
- **Calendar Engine:** FullCalendar.js v6

---

## 2. Technology Stack & Prerequisites

| Component | Technology | Version |
| :--- | :--- | :--- |
| **Backend** | Laravel Framework & PHP | PHP 8.2+ / Laravel 11 |
| **Frontend** | Laravel Blade Templates | Modern White & Golden Yellow/Amber SaaS Design |
| **Styles** | Bootstrap 5.3 + Custom CSS | Mobile-first responsive layout |
| **Icons** | Bootstrap Icons | v1.11.3 |
| **Database** | MySQL / MariaDB | 10.4.32+ |
| **Interactive Calendar**| FullCalendar.js | v6.1.15 |
| **Storage Engine** | Laravel Storage (Local/Public) | Symlinked via `storage:link` |

---

## 3. Core Modules & Key Features

### 3.1. Authentication & Role-Based Access Control
- **Dual Role System:** Separate dashboards and permissions for **Teacher** and **Student**.
- **Secure Registration:** Role selector (Teacher/Student) with password confirmation and server-side validation.
- **Role-Aware Redirection:** Automatically routes teachers to `/teacher/dashboard` and students to `/student/dashboard`.
- **Ownership & Permission Safeguards:** Route middleware (`role:teacher`, `role:student`) and controller authorization checks prevent unauthorized record modification.

### 3.2. Classroom Management
- **Teacher Tools:** Create classrooms, assign subject and section, select personalized theme color, update details, or delete classes.
- **Unique Joining Codes:** Automatically generates unique 7-character alphanumeric joining codes (e.g., `WEB2026`).
- **One-Click Code Copy:** Instant clipboard copy with visual button feedback.
- **Student Enrollment:** Students enter classroom code to enroll; prevents duplicate enrollment or teacher joining their own class as a student.
- **Classroom Roster:** Detailed table of enrolled students with join timestamps.
- **Leave Classroom:** Students can leave joined classrooms with confirmation.

### 3.3. Smart Announcement System
- **Categorized Feed:** Categorize posts under `General`, `Exam`, `Assignment`, `Event`, or `Important` with color badges.
- **Pin Important Posts:** Teachers can pin critical announcements to lock them at the top of the classroom stream.
- **Filters & Search:** Real-time text search (title and content), filter by classroom, filter by category, and sort by newest or oldest.
- **Move Announcement:** Teachers can safely transfer an announcement between classrooms they own.

### 3.4. Read Receipts & Analytics (Teacher Visibility)
- **Automatic Read Tracking:** When an enrolled student opens an announcement, a read receipt is recorded with timestamp.
- **Analytics Dashboard:** Teachers see total enrolled students, viewed count, unviewed count, percentage progress bar, and individual student status with timestamps.
- **Privacy:** Students only see their own unread badge and cannot inspect other students' read data.

### 3.5. Due Dates & Deadline Calendar
- **Optional Deadlines:** Set due dates and times when publishing or updating announcements.
- **Status Indicators:** Automatic labeling for `Upcoming`, `Approaching` (within 48 hours), and `Overdue` deadlines.
- **FullCalendar.js Integration:** Interactive schedule view with Month, Week, Day, and List views. Events are color-coded by category and clickable to open the announcement.

### 3.6. File Attachments
- **Supported Formats:** PDF, JPG, JPEG, PNG, DOC, and DOCX files (up to 10 MB).
- **Secure Storage:** Uploads stored in `storage/app/public/attachments/` with server-side validation.
- **One-Click Download:** Authorized classroom members can view file size, file type icons, and download documents.
- **Cleanup:** Attachment files are automatically deleted from server storage upon replacement or announcement deletion.

### 3.7. Discussion & Moderation
- **Comment Threads:** Clean discussion section below announcements with author avatars and timestamps.
- **Teacher Replies:** Instructors can reply directly to student comments via nested replies.
- **Edit & Delete:** Users can edit or delete their own comments; teachers can moderate/delete any comment on their announcements.

### 3.8. Database Notifications
- **Event-Driven Alerts:** Automated notifications for new announcements, updates, and comments.
- **Navbar Bell Dropdown:** Displays unread count badge, latest 5 notifications preview, and mark all read shortcut.
- **Notifications Hub:** Dedicated `/notifications` page with pagination and direct navigation.

---

## 4. Pre-configured Demo Accounts

The project includes seed data with pre-configured accounts for testing:

| Role | Email | Password | Pre-loaded Context |
| :--- | :--- | :--- | :--- |
| **Teacher** | `teacher@announcements.com` | `password123` | Owner of 3 classrooms, 5 announcements, discussion replies |
| **Student (Primary)** | `student@announcements.com` | `password123` | Enrolled in all 3 classrooms, read receipts, comments |
| **Student (Liam)** | `liam@announcements.com` | `password123` | Enrolled in 2 classrooms |
| **Student (Sophia)** | `sophia@announcements.com` | `password123` | Enrolled in 2 classrooms |

### Demo Classrooms & Joining Codes:
- **Advanced Web Development** (CS-402): Code **`WEB2026`**
- **Database Management Systems** (CS-301): Code **`DBMS101`**
- **Cloud Computing & DevOps** (CS-405): Code **`CLOUD99`**

---

## 5. Installation & Setup Guide

### Step 1: Open the Project Directory
```powershell
cd "D:\laravel project\AnnouncementManagementSystem"
```

### Step 2: Environment Configuration
Copy `.env.example` to `.env` (already configured):
```powershell
copy .env.example .env
```

Verify your `.env` database parameters:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=announcements_db
DB_USERNAME=root
DB_PASSWORD=
FILESYSTEM_DISK=public
```

### Step 3: Run Database Migrations & Seeds
Run the following artisan command to create all tables and populate demo data:
```powershell
php artisan migrate:fresh --seed
```

### Step 4: Create Symbolic Storage Link
Ensure the storage symlink is active:
```powershell
php artisan storage:link
```

### Step 5: Start Development Server
```powershell
php artisan serve
```
Open your browser and navigate to:
**`http://127.0.0.1:8000`**

---

## 6. Database Architecture

The application utilizes 9 core MySQL tables:

1. **`users`**: User records with `role` (`teacher` / `student`), `avatar`, and credentials.
2. **`classrooms`**: Created classrooms with `teacher_id`, `name`, `subject`, `code` (unique), and `theme_color`.
3. **`classroom_user`**: Pivot table associating students with classrooms (`joined_at` timestamp).
4. **`categories`**: Announcement categories (`General`, `Exam`, `Assignment`, `Event`, `Important`) with distinct hex colors.
5. **`announcements`**: Announcement posts with `classroom_id`, `user_id`, `category_id`, `title`, `content`, `publication_date`, `due_date`, and `is_pinned`.
6. **`announcement_attachments`**: Stored file paths, original names, mime types, and file sizes.
7. **`announcement_reads`**: Read receipt tracking associating students and announcements with `read_at` timestamp.
8. **`comments`**: Threaded comments and teacher replies (`parent_id` foreign key).
9. **`notifications`**: Polymorphic database notifications table.

---

## 8. Automated Testing & Verification

The application passed automated verification covering:
- Guest authentication flows (Registration, Login, Demo one-click fill).
- Teacher dashboard metrics, classroom creation, and code generation.
- Student classroom code joining and duplicate enrollment prevention.
- Categorized announcement CRUD, pinned post ranking, and multi-filter feeds.
- Document uploads, type validation, and secure downloads.
- Read receipts recording on student view and teacher analytics rendering.
- Comment threads, student inquiries, and teacher replies.
- Database notifications generation and unread counters.
- FullCalendar.js event feed and status mapping.
- Role-based security checks (403 Forbidden enforcement).
