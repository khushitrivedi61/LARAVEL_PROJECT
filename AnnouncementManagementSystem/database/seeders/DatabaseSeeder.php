<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\AnnouncementAttachment;
use App\Models\AnnouncementRead;
use App\Models\Category;
use App\Models\Classroom;
use App\Models\Comment;
use App\Models\User;
use App\Notifications\NewAnnouncementNotification;
use App\Notifications\NewCommentNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Categories
        $categoriesData = [
            ['name' => 'General', 'slug' => 'general', 'color' => '#d97706'],
            ['name' => 'Exam', 'slug' => 'exam', 'color' => '#dc2626'],
            ['name' => 'Assignment', 'slug' => 'assignment', 'color' => '#f59e0b'],
            ['name' => 'Event', 'slug' => 'event', 'color' => '#10b981'],
            ['name' => 'Important', 'slug' => 'important', 'color' => '#8b5cf6'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 2. Seed Users
        // Teacher
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@announcements.com'],
            [
                'name' => 'Prof. Alex Reynolds',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'email_verified_at' => now(),
            ]
        );

        // Students
        $student1 = User::firstOrCreate(
            ['email' => 'student@announcements.com'],
            [
                'name' => 'Emily Watson',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        $student2 = User::firstOrCreate(
            ['email' => 'liam@announcements.com'],
            [
                'name' => 'Liam Davis',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        $student3 = User::firstOrCreate(
            ['email' => 'sophia@announcements.com'],
            [
                'name' => 'Sophia Martinez',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        // 3. Seed Classrooms
        $class1 = Classroom::firstOrCreate(
            ['code' => 'WEB2026'],
            [
                'teacher_id' => $teacher->id,
                'name' => 'Advanced Web Development',
                'subject' => 'CS-402 Laravel & Modern Architecture',
                'section' => 'Semester 6 - Division A',
                'description' => 'Comprehensive course exploring modern PHP, Laravel MVC architecture, Eloquent ORM, RESTful APIs, and full-stack responsive web systems.',
                'theme_color' => '#d97706',
            ]
        );

        $class2 = Classroom::firstOrCreate(
            ['code' => 'DBMS101'],
            [
                'teacher_id' => $teacher->id,
                'name' => 'Database Management Systems',
                'subject' => 'CS-301 Relational & NoSQL Databases',
                'section' => 'Semester 5 - Group B',
                'description' => 'In-depth study of relational query design, normalization, transactions, ACID compliance, indexing, and high-performance MySQL tuning.',
                'theme_color' => '#059669',
            ]
        );

        $class3 = Classroom::firstOrCreate(
            ['code' => 'CLOUD99'],
            [
                'teacher_id' => $teacher->id,
                'name' => 'Cloud Computing & DevOps',
                'subject' => 'CS-405 Containerization & CI/CD',
                'section' => 'Semester 6 - Elective',
                'description' => 'Hands-on practice with containerized deployments, Docker, Linux administration, GitHub Actions, and cloud hosting architecture.',
                'theme_color' => '#7c3aed',
            ]
        );

        // 4. Enroll Students into Classrooms
        $class1->students()->syncWithoutDetaching([
            $student1->id => ['joined_at' => Carbon::now()->subDays(10)],
            $student2->id => ['joined_at' => Carbon::now()->subDays(8)],
            $student3->id => ['joined_at' => Carbon::now()->subDays(5)],
        ]);

        $class2->students()->syncWithoutDetaching([
            $student1->id => ['joined_at' => Carbon::now()->subDays(12)],
            $student2->id => ['joined_at' => Carbon::now()->subDays(11)],
        ]);

        $class3->students()->syncWithoutDetaching([
            $student1->id => ['joined_at' => Carbon::now()->subDays(6)],
            $student3->id => ['joined_at' => Carbon::now()->subDays(4)],
        ]);

        // 5. Create Sample Attachment Files
        $dummyPdfContent = "%PDF-1.4\n1 0 obj\n<<\n/Title (Announcements Sample Document)\n/Author (Prof. Alex Reynolds)\n>>\nendobj\ntrailer\n<<\n/Root 1 0 R\n>>\n%%EOF";
        Storage::disk('public')->put('attachments/syllabus_cs402.pdf', $dummyPdfContent);
        Storage::disk('public')->put('attachments/assignment_1_specifications.pdf', $dummyPdfContent);

        // 6. Seed Announcements
        // Announcement 1: Pinned Welcome in Class 1
        $a1 = Announcement::firstOrCreate(
            ['title' => 'Welcome to Advanced Web Development (Spring 2026)'],
            [
                'classroom_id' => $class1->id,
                'user_id' => $teacher->id,
                'category_id' => $categories['important']->id,
                'content' => "Welcome everyone to CS-402!\n\nThis semester we will explore production Laravel development including Eloquent relationships, MVC structures, database migrations, authentication, and full-stack Blade components.\n\nPlease review the attached syllabus and ensure your local development environments (PHP 8.2+, MySQL, and Composer) are configured.\n\nOffice hours are held every Tuesday & Thursday from 3:00 PM to 5:00 PM in Room 304.",
                'publication_date' => Carbon::now()->subDays(5)->toDateString(),
                'due_date' => null,
                'is_pinned' => true,
            ]
        );

        AnnouncementAttachment::firstOrCreate(
            ['announcement_id' => $a1->id, 'file_name' => 'CS402_Syllabus_2026.pdf'],
            [
                'file_path' => 'attachments/syllabus_cs402.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 1024 * 145, // 145 KB
            ]
        );

        // Announcement 2: Assignment 1 with Approaching Deadline
        $a2 = Announcement::firstOrCreate(
            ['title' => 'Assignment 1: Laravel MVC & Database Migration Setup'],
            [
                'classroom_id' => $class1->id,
                'user_id' => $teacher->id,
                'category_id' => $categories['assignment']->id,
                'content' => "Your first programming assignment is now live.\n\nTasks:\n1. Initialize a clean Laravel 10/11 application.\n2. Design and execute migrations for users, classrooms, announcements, and comments.\n3. Implement foreign key constraints and proper indexing.\n4. Submit your zipped repository or GitHub repository link before the deadline.\n\nRefer to the specifications PDF attached below.",
                'publication_date' => Carbon::now()->subDays(2)->toDateString(),
                'due_date' => Carbon::now()->addDays(2)->setTime(23, 59, 0), // Approaching in 2 days
                'is_pinned' => false,
            ]
        );

        AnnouncementAttachment::firstOrCreate(
            ['announcement_id' => $a2->id, 'file_name' => 'Assignment_1_Specifications.pdf'],
            [
                'file_path' => 'attachments/assignment_1_specifications.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 1024 * 280, // 280 KB
            ]
        );

        // Announcement 3: Midterm Examination Notice (Upcoming Deadline)
        $a3 = Announcement::firstOrCreate(
            ['title' => 'Midterm Examination Schedule & Topics'],
            [
                'classroom_id' => $class1->id,
                'user_id' => $teacher->id,
                'category_id' => $categories['exam']->id,
                'content' => "Please note that the Midterm Examination for CS-402 is scheduled for next week.\n\nExamination format:\n- 40% Conceptual Multiple Choice\n- 60% Practical code analysis and controller writing\n\nAll lecture slides from Week 1 to Week 5 will be covered. Bring your student IDs.",
                'publication_date' => Carbon::now()->subDay()->toDateString(),
                'due_date' => Carbon::now()->addDays(8)->setTime(10, 0, 0),
                'is_pinned' => false,
            ]
        );

        // Announcement 4: DBMS Normalization Homework (Past / Overdue)
        $a4 = Announcement::firstOrCreate(
            ['title' => 'Homework 1: 3NF & BCNF Normalization Exercises'],
            [
                'classroom_id' => $class2->id,
                'user_id' => $teacher->id,
                'category_id' => $categories['assignment']->id,
                'content' => "Submit the solutions to Exercises 3.1 through 3.8 from the database course textbook. Ensure all functional dependencies are clearly mapped out.",
                'publication_date' => Carbon::now()->subDays(7)->toDateString(),
                'due_date' => Carbon::now()->subDays(2)->setTime(18, 0, 0), // Overdue
                'is_pinned' => false,
            ]
        );

        // Announcement 5: Cloud Computing Guest Lecture (Event)
        $a5 = Announcement::firstOrCreate(
            ['title' => 'Guest Industry Lecture: Kubernetes in Modern DevOps'],
            [
                'classroom_id' => $class3->id,
                'user_id' => $teacher->id,
                'category_id' => $categories['event']->id,
                'content' => "We are delighted to host a guest lecture on practical container orchestration in cloud microservices. Attendance is mandatory for all enrolled students.",
                'publication_date' => Carbon::now()->toDateString(),
                'due_date' => Carbon::now()->addDays(5)->setTime(14, 30, 0),
                'is_pinned' => true,
            ]
        );

        // 7. Seed Read Receipts
        // Emily read a1 and a2
        AnnouncementRead::firstOrCreate(['announcement_id' => $a1->id, 'user_id' => $student1->id], ['read_at' => Carbon::now()->subDays(4)]);
        AnnouncementRead::firstOrCreate(['announcement_id' => $a2->id, 'user_id' => $student1->id], ['read_at' => Carbon::now()->subDay()]);
        // Liam read a1
        AnnouncementRead::firstOrCreate(['announcement_id' => $a1->id, 'user_id' => $student2->id], ['read_at' => Carbon::now()->subDays(3)]);
        // Sophia read a1 and a5
        AnnouncementRead::firstOrCreate(['announcement_id' => $a1->id, 'user_id' => $student3->id], ['read_at' => Carbon::now()->subDays(2)]);
        AnnouncementRead::firstOrCreate(['announcement_id' => $a5->id, 'user_id' => $student3->id], ['read_at' => Carbon::now()->subHours(3)]);

        // 8. Seed Comments & Teacher Replies
        $c1 = Comment::firstOrCreate(
            ['announcement_id' => $a2->id, 'user_id' => $student1->id, 'comment' => 'Prof. Reynolds, should we include unit tests for the controllers in Assignment 1 or is that optional?'],
            ['parent_id' => null, 'created_at' => Carbon::now()->subHours(12)]
        );

        Comment::firstOrCreate(
            ['announcement_id' => $a2->id, 'user_id' => $teacher->id, 'comment' => 'Unit tests are optional for Assignment 1, but implementing them will earn extra credit!'],
            ['parent_id' => $c1->id, 'created_at' => Carbon::now()->subHours(8)]
        );

        Comment::firstOrCreate(
            ['announcement_id' => $a1->id, 'user_id' => $student2->id, 'comment' => 'Looking forward to this course! Are we going to cover FullCalendar integration as well?'],
            ['parent_id' => null, 'created_at' => Carbon::now()->subDays(2)]
        );

        // 9. Seed Database Notifications
        $student1->notify(new NewAnnouncementNotification($a2));
        $student1->notify(new NewAnnouncementNotification($a3));
        $student2->notify(new NewAnnouncementNotification($a1));
        $student3->notify(new NewAnnouncementNotification($a5));
        $teacher->notify(new NewCommentNotification($c1));
    }
}
