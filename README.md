# Announcements – Smart Classroom & Announcement Management System

An educational classroom announcement platform inspired by Google Classroom, built with **Laravel 11, PHP 8.2, MySQL, Bootstrap 5 (Warm Golden Yellow & White Theme), Vanilla JavaScript, and FullCalendar.js**.

- **Student:** Khushi Trivedi (Enrollment No. 92400527261)
- **Guide:** Amit Gohil
- **Institution:** Marwadi University – Faculty of Computer Applications (FOCA)
- **Program:** Bachelor of Computer Applications (BCA)
- **Academic Year:** 2026 – 2027

---

## Repository Structure

```
.
├── AnnouncementManagementSystem/         # Full Laravel application source code
│   ├── app/                              # Controllers, Models, Notifications, Middleware
│   ├── database/                         # Migrations and Seeders
│   ├── resources/views/                  # Blade templates (Auth, Dashboards, Classrooms, Announcements)
│   ├── routes/web.php                    # Application routes
│   └── ...
├── Announcement_Milestone_2_Khushi_Trivedi.docx   # Milestone 2 Project Report (Word)
├── Announcement_Milestone_2_Khushi_Trivedi.pdf    # Milestone 2 Project Report (PDF)
├── diagrams/                             # System Architecture, ERD, Use Case, Flowchart
└── screenshots/                          # Real system screenshots (White & Golden Yellow theme)
```

---

## Quick Setup & Running Locally

### 1. Requirements
- PHP >= 8.2 with PDO, OpenSSL, Mbstring, Fileinfo extensions
- Composer
- MySQL Server (e.g. XAMPP)

### 2. Installation
```powershell
# Navigate into the Laravel project directory
cd AnnouncementManagementSystem

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application encryption key
php artisan key:generate

# Link storage directory for attachments
php artisan storage:link
```

### 3. Database Configuration
Ensure MySQL is running, create the database `announcements_db`, and configure your `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=announcements_db
DB_USERNAME=root
DB_PASSWORD=
```

Run database migrations and seed demo data:
```powershell
php artisan migrate --seed
```

### 4. Start Development Server
```powershell
php artisan serve
```
Open **`http://127.0.0.1:8000`** in your browser.

---

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| **Teacher** | `teacher@announcements.com` | `password123` |
| **Student 1** | `student@announcements.com` | `password123` |
| **Student 2** | `liam@announcements.com` | `password123` |
| **Student 3** | `sophia@announcements.com` | `password123` |

---

## Key Features

- **Role-Based Authentication**: Secure Teacher and Student accounts.
- **Classroom Hub**: Create classrooms, auto-generate unique joining codes, student join/leave workflows.
- **Announcement Management**: Card feed, pinning, categories (General, Exam, Assignment, Event, Important), due dates, search & filtering.
- **File Attachments**: Upload/download PDFs, images, DOCX documents with server-side validation.
- **Interactive Calendar**: FullCalendar.js view for deadlines, exams, and event dates.
- **Read Receipts & Analytics**: Teachers track real-time student view counts and per-student read status.
- **Threaded Comments & Moderation**: Classroom discussions with teacher moderations and replies.
- **Database Notifications**: Navbar dropdown with live unread count and mark-as-read tracking.

---

## Deploying on Render (via GitHub)

This repository includes a production-ready **`render.yaml` Blueprint** and **`Dockerfile`** for automated 1-click deployment on Render.

### Option 1: 1-Click Blueprint (Recommended)
1. Go to [Render Dashboard](https://dashboard.render.com/).
2. Click **New +** -> **Blueprint**.
3. Connect your GitHub repository: `https://github.com/khushitrivedi61/LARAVEL_PROJECT`.
4. Render will automatically parse `render.yaml` and configure:
   - **Web Service** (`announcements-app`) using Docker
   - **PostgreSQL Database** (`announcements-db`) on Free tier
   - Auto-generated `APP_KEY`
   - Database migrations & initial demo seeders
5. Click **Apply**. Render will build and launch your application!

### Option 2: Manual Web Service Setup
1. On Render, click **New +** -> **Web Service**.
2. Connect `https://github.com/khushitrivedi61/LARAVEL_PROJECT`.
3. Set **Runtime** to `Docker`.
4. Set **Root Directory** to blank (or `AnnouncementManagementSystem`).
5. Under **Environment Variables**, add:
   - `APP_ENV`: `production`
   - `APP_DEBUG`: `false`
   - `APP_KEY`: *(paste output of `php artisan key:generate --show`)*
   - `DB_CONNECTION`: `pgsql` (or `mysql`)
   - `DATABASE_URL`: *(Internal connection string from your Render PostgreSQL or external MySQL)*
6. Click **Create Web Service**.

