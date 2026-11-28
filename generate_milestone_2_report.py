import docx
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn
import os

def create_milestone_2_report():
    source_path = r'D:\laravel project\Announcement_Milestone_1_Khushi_Trivedi.docx'
    dest_path = r'D:\laravel project\Announcement_Milestone_2_Khushi_Trivedi.docx'
    diag_dir = r'D:\laravel project\diagrams'
    sc_dir = r'D:\laravel project\screenshots'

    doc = Document(source_path)

    # 1. Update Document Section Margins (Left 1.25", Right 1.0", Top 1.0", Bottom 1.0")
    for s in doc.sections:
        s.left_margin = Inches(1.25)
        s.right_margin = Inches(1.0)
        s.top_margin = Inches(1.0)
        s.bottom_margin = Inches(1.0)
        s.page_width = Inches(8.27)  # A4
        s.page_height = Inches(11.69)

    # Helper functions for styling
    def format_run(run, font_name="Times New Roman", size_pt=12, bold=False, italic=False, color=None):
        run.font.name = font_name
        run.font.size = Pt(size_pt)
        run.bold = bold
        run.italic = italic
        if color:
            run.font.color.rgb = color

    def add_heading_1(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(18)
        p.paragraph_format.space_after = Pt(8)
        p.paragraph_format.keep_with_next = True
        run = p.add_run(text)
        format_run(run, size_pt=16, bold=True, color=RGBColor(15, 23, 42))
        return p

    def add_heading_2(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(14)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.keep_with_next = True
        run = p.add_run(text)
        format_run(run, size_pt=14, bold=True, color=RGBColor(30, 41, 59))
        return p

    def add_heading_3(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(10)
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.keep_with_next = True
        run = p.add_run(text)
        format_run(run, size_pt=13, bold=True, color=RGBColor(51, 65, 85))
        return p

    def add_body_p(text, bold_prefix=None):
        p = doc.add_paragraph()
        p.paragraph_format.line_spacing = 1.5
        p.paragraph_format.space_after = Pt(6)
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        if bold_prefix:
            r_pre = p.add_run(bold_prefix + ' ')
            format_run(r_pre, size_pt=12, bold=True)
        r = p.add_run(text)
        format_run(r, size_pt=12)
        return p

    def add_bullet_p(text, bold_prefix=None):
        p = doc.add_paragraph()
        p.paragraph_format.line_spacing = 1.5
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.left_indent = Inches(0.25)
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        r_bullet = p.add_run('• ')
        format_run(r_bullet, size_pt=12, bold=True, color=RGBColor(217, 119, 6))
        if bold_prefix:
            r_pre = p.add_run(bold_prefix + ' ')
            format_run(r_pre, size_pt=12, bold=True)
        r = p.add_run(text)
        format_run(r, size_pt=12)
        return p

    def style_table(table, col_widths, headers, data):
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        # Header row
        hdr_cells = table.rows[0].cells
        for i, h in enumerate(headers):
            hdr_cells[i].text = h
            hdr_cells[i].paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
            shading = parse_xml(r'<w:shd {} w:fill="FEF3C7"/>'.format(nsdecls('w')))
            hdr_cells[i]._tc.get_or_add_tcPr().append(shading)
            for r in hdr_cells[i].paragraphs[0].runs:
                format_run(r, size_pt=11, bold=True, color=RGBColor(146, 64, 14))

        # Data rows
        for row_data in data:
            row_cells = table.add_row().cells
            for col_idx, cell_value in enumerate(row_data):
                row_cells[col_idx].text = str(cell_value)
                p = row_cells[col_idx].paragraphs[0]
                p.paragraph_format.line_spacing = 1.25
                p.paragraph_format.space_after = Pt(2)
                for r in p.runs:
                    format_run(r, size_pt=10.5)

        # Widths and padding
        for row in table.rows:
            trPr = row._tr.get_or_add_trPr()
            trPr.append(parse_xml(r'<w:cantSplit {}/>'.format(nsdecls('w'))))
            for i, w in enumerate(col_widths):
                row.cells[i].width = Inches(w)
                tcPr = row.cells[i]._tc.get_or_add_tcPr()
                tcMar = parse_xml(r'<w:tcMar {}><w:top w:w="120" w:type="dxa"/><w:bottom w:w="120" w:type="dxa"/><w:left w:w="150" w:type="dxa"/><w:right w:w="150" w:type="dxa"/></w:tcMar>'.format(nsdecls('w')))
                tcPr.append(tcMar)

    def add_image_with_caption(img_path, caption_text, width=Inches(6.0)):
        if os.path.exists(img_path):
            p_img = doc.add_paragraph()
            p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p_img.paragraph_format.space_before = Pt(12)
            p_img.paragraph_format.space_after = Pt(4)
            run = p_img.add_run()
            run.add_picture(img_path, width=width)

            p_cap = doc.add_paragraph()
            p_cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p_cap.paragraph_format.space_after = Pt(14)
            r_cap = p_cap.add_run(caption_text)
            format_run(r_cap, size_pt=11, bold=True, italic=True, color=RGBColor(51, 65, 85))

    # Update Cover Page Title (Paragraph 5)
    for p in doc.paragraphs[:15]:
        if 'ANNOUNCEMENT' in p.text:
            p.text = 'ANNOUNCEMENTS – SMART CLASSROOM & ANNOUNCEMENT MANAGEMENT SYSTEM'
            for r in p.runs:
                format_run(r, font_name="Times New Roman", size_pt=18, bold=True, color=RGBColor(15, 23, 42))

    # Update Declaration Paragraph (Paragraph 57)
    for p in doc.paragraphs[50:65]:
        if 'entitled Announcement' in p.text:
            p.text = 'I/We hereby declare that this project work entitled Announcements – Smart Classroom & Announcement Management System is a record of work done by me.'
            for r in p.runs:
                format_run(r, font_name="Times New Roman", size_pt=12)

    # Remove all instructional text between Table Index (around p88) and Chapter 1
    # Find start of instructions "Some important instructions for Project Documentation"
    print('Cleaning up old instructions and old chapters...')
    instr_idx = None
    for idx, p in enumerate(doc.paragraphs):
        if 'Some important instructions' in p.text or '1. PROBLEM STATEMENT' in p.text:
            instr_idx = idx
            break

    if instr_idx is not None:
        p_elements = [p._p for p in doc.paragraphs[instr_idx:]]
        for p_elem in p_elements:
            p_elem.getparent().remove(p_elem)

    # Remove old tables after Table 4 (the indices)
    tables_to_remove = doc.tables[5:]
    for tbl in tables_to_remove:
        tbl._tbl.getparent().remove(tbl._tbl)

    # Insert Section Break right after Table 4 so Chapter 1 starts on a new section
    body_section = doc.add_section()
    body_section.left_margin = Inches(1.25)
    body_section.right_margin = Inches(1.0)
    body_section.top_margin = Inches(1.0)
    body_section.bottom_margin = Inches(1.0)

    # Configure Section 2 Footer (Right-aligned page number starting at 1)
    body_section.footer.is_linked_to_previous = False
    footer_p = body_section.footer.paragraphs[0]
    footer_p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    footer_p.text = ""  # clear
    
    # OpenXML for dynamic PAGE field
    fldSimple = OxmlElement('w:fldSimple')
    fldSimple.set(qn('w:instr'), 'PAGE')
    footer_p._p.append(fldSimple)
    
    # Start at page 1 for Chapter 1 onwards
    sectPr = body_section._sectPr
    pgNumType = OxmlElement('w:pgNumType')
    pgNumType.set(qn('w:start'), '1')
    sectPr.append(pgNumType)

    print('Building Chapter 1 to 12...')

    # ================= CHAPTER 1 =================
    add_heading_1('1. PROBLEM STATEMENT & SCOPE')
    add_heading_2('1.1 Problem Statement & Background')
    add_body_p('In traditional academic institutions and modern hybrid educational environments, classroom announcements, assignment instructions, and deadline notices are frequently dispersed across disparate, non-standardized communication channels such as messaging apps, fragmented email chains, and physical notice boards. This lack of centralized management often leads to missed deadlines, unread critical alerts, lost document attachments, and confusion among students regarding submission schedules. Instructors struggle to determine which students have received and reviewed urgent updates, while students find it challenging to track approaching assignment deadlines across multiple courses.')
    add_body_p('The Announcements platform – Smart Classroom & Announcement Management System solves these challenges by providing a dedicated, centralized educational web platform inspired by Google Classroom. Developed on the robust Laravel framework, MySQL, and modern Vanilla JavaScript with FullCalendar.js, the system establishes a synchronized bridge between teachers and students, enabling seamless classroom creation, instant enrollment through unique codes, categorized announcements, real-time read tracking, multi-format file distribution, and interactive deadline tracking.')

    add_heading_2('1.2 Motivation & Design Objectives')
    add_bullet_p('To eliminate communication barriers by allowing teachers to spin up virtual subject classrooms in seconds and distribute unique joining codes.', 'Centralized Classrooms:')
    add_bullet_p('To categorize posts under General, Exam, Assignment, Event, and Important, with distinct visual badges and pinned priority ranking.', 'Smart Feed Organization:')
    add_bullet_p('To provide teachers with definitive analytics on student engagement, showing exactly who has viewed an announcement and when.', 'Real-Time Read Receipts:')
    add_bullet_p('To present color-coded upcoming and overdue deadlines both in cards and in an interactive month/week/day calendar view.', 'Deadline & Due Date Tracking:')
    add_bullet_p('To support PDF documents, Word files, and image attachments with server-side validation and secure member-only downloads.', 'Direct File Distribution:')
    add_bullet_p('To provide threaded discussions beneath posts where students can ask questions and teachers can provide verified replies.', 'Classroom Discussions:')

    add_heading_2('1.3 Role-Based Scope')
    add_body_p('The platform strictly delineates access and capabilities between two foundational user roles:')
    add_bullet_p('Can create, edit, and delete classrooms; distribute unique 7-character joining codes; author announcements with due dates, categories, and attachments; pin critical notices; move posts between their own classrooms; inspect comprehensive read receipt statistics; and moderate student comments.', 'Teacher (Instructor) Role:')
    add_bullet_p('Can enroll in classrooms using valid codes; access their unified announcements stream; download syllabus and assignment files; mark posts as read automatically upon viewing; post comments and questions; monitor upcoming deadlines; and review schedule dates in FullCalendar.', 'Student (Learner) Role:')

    # ================= CHAPTER 2 =================
    add_heading_1('2. PREAMBLE & MODULE DESCRIPTION')
    add_body_p('The Announcements system consists of ten cohesive, decoupled modules built following Laravel\'s MVC architecture:')

    add_heading_3('Table 1.6: Functional Modules Description Matrix')
    modules_data = [
        ['User Authentication & Role Management', 'Provides secure user registration, credential hashing with bcrypt, session regeneration, and role-based redirect routing to specialized dashboards.'],
        ['Teacher & Student Dashboards', 'Role-tailored dashboards presenting real-time statistical metrics, quick action triggers, enrolled classroom cards, upcoming deadline widgets, and notification previews.'],
        ['Classroom Management & Codes Engine', 'Allows teachers to create subjects, generate cryptographically secure 7-character joining codes (e.g., WEB2026), manage classroom rosters, and allows students to join classes.'],
        ['Smart Categorized Announcements Feed', 'The core CRUD engine supporting rich text posts, category taxonomy (General, Exam, Assignment, Event, Important), pinned announcement locking, text search, and multi-parameter filtering.'],
        ['Due Dates & Deadline Engine', 'Evaluates publication and due dates to calculate deadline urgency (Upcoming, Approaching within 48h, Overdue) with conditional visual color states.'],
        ['Multi-Format File Distribution', 'Manages secure file uploads (PDF, DOCX, JPG, PNG up to 10MB) stored on Laravel\'s private storage disk, providing secure member-only download streams.'],
        ['Read Receipts & View Analytics', 'Automatically logs student view timestamps into the database upon opening announcements and renders engagement metrics (total, viewed, unviewed, percentage) for instructors.'],
        ['Interactive Comments & Moderation', 'Threaded discussion boards beneath announcements supporting student inquiries, teacher hierarchical replies, author comment editing, and teacher comment moderation.'],
        ['Database Notifications System', 'Dispatches asynchronous polymorphic database alerts to classroom members upon announcement publishing, updates, and discussion replies.'],
        ['Interactive Deadlines Calendar', 'Integrates FullCalendar.js v6 with JSON API feeds, delivering Month, Week, Day, and List views with category color coding and direct navigation.']
    ]
    t_mod = doc.add_table(rows=1, cols=2)
    style_table(t_mod, [2.2, 4.3], ['Module Name', 'Functional Scope & Description'], modules_data)

    # ================= CHAPTER 3 =================
    add_heading_1('3. LARAVEL PROJECT STRUCTURE')
    add_heading_2('3.1 Architecture Overview')
    add_body_p('The system strictly adheres to the Model-View-Controller (MVC) design pattern using Laravel 11. All application files, business logic, templates, assets, and database migrations are organized cleanly inside the project root at D:\\laravel project\\AnnouncementManagementSystem.')

    add_heading_2('3.2 Directory Hierarchy & Responsibilities')
    add_bullet_p('Contains the foundational Eloquent models (User, Classroom, Category, Announcement, AnnouncementAttachment, AnnouncementRead, Comment), HTTP Controllers, custom Middleware, and Notification classes.', 'app/:')
    add_bullet_p('Handles routing configuration (web.php, console.php) and registers middleware aliases such as role.', 'bootstrap/app.php:')
    add_bullet_p('Manages configuration settings including database connections, filesystems, session drivers, and mailers.', 'config/:')
    add_bullet_p('Contains timestamped database migrations and database seeders with pre-configured demo datasets.', 'database/:')
    add_bullet_p('The single public entry point containing index.php, assets, and the storage symlink pointing to storage/app/public.', 'public/:')
    add_bullet_p('Houses all Blade layout templates (app.blade.php, auth.blade.php), reusable partials (navbar, sidebar, alerts), and domain view folders.', 'resources/views/:')
    add_bullet_p('Defines all web application endpoints, route middleware groups, and role protection boundaries.', 'routes/web.php:')
    add_bullet_p('Secure local repository storing uploaded announcement attachments, compiled session tokens, application logs, and framework cache.', 'storage/:')

    add_heading_2('3.3 Custom Role Middleware (EnsureUserRole)')
    add_body_p('To protect resources against unauthorized access, a dedicated middleware EnsureUserRole was constructed. It inspects the authenticated user\'s role and verifies whether it matches the required parameter:')
    add_body_p('If a student attempts to access a protected teacher endpoint (such as /teacher/dashboard or /classrooms-create), the middleware immediately intercepts the request and terminates execution with an HTTP 403 Forbidden error response, ensuring security is enforced at the server level.')

    # ================= CHAPTER 4 =================
    add_heading_1('4. DATABASE CONNECTIVITY & CONFIGURATION')
    add_heading_2('4.1 MySQL / MariaDB Environment')
    add_body_p('The application utilizes a high-performance relational MySQL / MariaDB (version 10.4.32) database running under XAMPP. The database is designated as announcements_db and operates with utf8mb4_unicode_ci collation, providing full Unicode character support for classroom descriptions, student names, and announcement contents.')

    add_heading_2('4.2 Environment Settings (.env)')
    add_body_p('Database connection parameters are securely maintained in the environment configuration file:')
    add_bullet_p('Specifies mysql as the default database connection driver.', 'DB_CONNECTION=mysql:')
    add_bullet_p('Directs connectivity to the local database server listening on port 3306.', 'DB_HOST=127.0.0.1 / DB_PORT=3306:')
    add_bullet_p('Targets the dedicated database schema announcements_db.', 'DB_DATABASE=announcements_db:')
    add_bullet_p('Configures public storage disk access linked to storage/app/public.', 'FILESYSTEM_DISK=public:')

    add_heading_2('4.3 Storage Symlink Configuration')
    add_body_p('To allow web browsers to access uploaded announcement files (PDFs, images, DOCX) while keeping source storage isolated and secure, the Laravel storage symlink was created via php artisan storage:link. This links public/storage directly to storage/app/public, facilitating secure file streaming and downloading.')

    # ================= CHAPTER 5 =================
    add_heading_1('5. MODELS & DATABASE MIGRATIONS')
    add_heading_2('5.1 Schema Design & Migration Architecture')
    add_body_p('The database consists of nine interconnected tables created using structured, timestamped Laravel migrations:')

    # Table Users
    add_heading_3('Table 1.1: users Table Structure')
    users_data = [
        ['id', 'BIGINT UNSIGNED', 'PK', 'No', 'Auto-incrementing unique user identifier.'],
        ['name', 'VARCHAR(255)', '-', 'No', 'Full name of the teacher or student.'],
        ['email', 'VARCHAR(255)', 'Unique', 'No', 'Registered email address (login credential).'],
        ['password', 'VARCHAR(255)', '-', 'Yes', 'Bcrypt hashed password string.'],
        ['role', "ENUM('teacher','student')", '-', 'No', 'Designated account role (default: student).'],
        ['google_id', 'VARCHAR(255)', 'Unique', 'Yes', 'Google OAuth user identifier.'],
        ['avatar', 'VARCHAR(255)', '-', 'Yes', 'Custom profile picture URL or path.'],
        ['created_at / updated_at', 'TIMESTAMP', '-', 'Yes', 'Record creation and modification timestamps.']
    ]
    t_usr = doc.add_table(rows=1, cols=5)
    style_table(t_usr, [1.5, 1.3, 0.8, 0.6, 2.3], ['Column', 'Data Type', 'Key', 'Null', 'Description'], users_data)

    # Table Classrooms
    add_heading_3('Table 1.2: classrooms Table Structure')
    class_data = [
        ['id', 'BIGINT UNSIGNED', 'PK', 'No', 'Unique classroom identifier.'],
        ['teacher_id', 'BIGINT UNSIGNED', 'FK', 'No', 'References users.id (Instructor / Owner).'],
        ['name', 'VARCHAR(255)', '-', 'No', 'Course / Classroom title (e.g. Web Development).'],
        ['subject', 'VARCHAR(255)', '-', 'No', 'Subject code or description (e.g. CS-402).'],
        ['code', 'VARCHAR(10)', 'Unique', 'No', '7-character alphanumeric joining code.'],
        ['section', 'VARCHAR(100)', '-', 'Yes', 'Academic section or semester.'],
        ['theme_color', 'VARCHAR(20)', '-', 'No', 'Theme accent hex color (default: #d97706).'],
        ['created_at / updated_at', 'TIMESTAMP', '-', 'Yes', 'Creation and update timestamps.']
    ]
    t_cls = doc.add_table(rows=1, cols=5)
    style_table(t_cls, [1.5, 1.3, 0.8, 0.6, 2.3], ['Column', 'Data Type', 'Key', 'Null', 'Description'], class_data)

    # Table Announcements
    add_heading_3('Table 1.3: announcements Table Structure')
    ann_data = [
        ['id', 'BIGINT UNSIGNED', 'PK', 'No', 'Unique announcement record ID.'],
        ['classroom_id', 'BIGINT UNSIGNED', 'FK', 'No', 'References classrooms.id (Target classroom).'],
        ['user_id', 'BIGINT UNSIGNED', 'FK', 'No', 'References users.id (Authoring teacher).'],
        ['category_id', 'BIGINT UNSIGNED', 'FK', 'Yes', 'References categories.id (Category tag).'],
        ['title', 'VARCHAR(255)', '-', 'No', 'Headline title of the announcement.'],
        ['content', 'LONGTEXT', '-', 'No', 'Full body text / instructions / syllabus details.'],
        ['publication_date', 'DATE', '-', 'No', 'Scheduled publication date.'],
        ['due_date', 'DATETIME', '-', 'Yes', 'Optional deadline date and time.'],
        ['is_pinned', 'TINYINT(1)', '-', 'No', 'Pinned status flag (1 = Pinned, 0 = Normal).'],
        ['created_at / updated_at', 'TIMESTAMP', '-', 'Yes', 'Creation and update timestamps.']
    ]
    t_ann = doc.add_table(rows=1, cols=5)
    style_table(t_ann, [1.5, 1.3, 0.8, 0.6, 2.3], ['Column', 'Data Type', 'Key', 'Null', 'Description'], ann_data)

    # Table Attachments, Reads, Comments
    add_heading_3('Table 1.4: Secondary Database Tables Overview')
    sec_data = [
        ['classroom_user', 'classroom_id, user_id, joined_at', 'Pivot table managing student classroom enrollments.'],
        ['categories', 'name, slug (Unique), color', 'Announcement categories (General, Exam, Assignment, Event, Important).'],
        ['announcement_attachments', 'announcement_id, file_name, file_path, file_size', 'Stores uploaded PDF, Word, and image metadata.'],
        ['announcement_reads', 'announcement_id, user_id, read_at (Unique pair)', 'Tracks individual student read receipts with timestamp.'],
        ['comments', 'announcement_id, user_id, parent_id (FK), comment', 'Threaded comments and teacher replies beneath announcements.'],
        ['notifications', 'id (UUID), type, notifiable_type, notifiable_id, data, read_at', 'Polymorphic database notification dispatch queue.']
    ]
    t_sec = doc.add_table(rows=1, cols=3)
    style_table(t_sec, [2.0, 2.0, 2.5], ['Table Name', 'Key Columns', 'Purpose & Functionality'], sec_data)

    # ================= CHAPTER 6 =================
    add_heading_1('6. BLADE TEMPLATES & UI DESIGN SYSTEM')
    add_heading_2('6.1 Modern White & Golden Yellow / Amber SaaS Palette')
    add_body_p('To replace the overused blue themes common in academic software, the platform features a distinctive, modern White & Warm Golden Yellow / Amber design system. This provides a warm, energetic, and prestigious university feel with high visual contrast:')
    add_bullet_p('#d97706 (Amber 600) and #b45309 (Amber 700), providing rich, readable, high-contrast buttons, badges, and active indicators.', 'Primary Brand Gold:')
    add_bullet_p('#f59e0b (Amber 500) applied in gradients and pinned announcement borders.', 'Warm Golden Accent:')
    add_bullet_p('#fdfdfc (Crisp Off-White), #fffbeb (Warm Cream Tint), and #fef3c7 (Amber Highlight Tint).', 'Background & Container Surfaces:')
    add_bullet_p('#0f172a (Deep Slate) and #1e293b, ensuring crisp typography and excellent legibility across all screens.', 'Dark Text Contrast:')

    add_heading_2('6.2 Master Layout Architecture')
    add_body_p('The UI is partitioned into clean, reusable Blade templates:')
    add_bullet_p('Implements the complete dashboard layout containing the responsive sidebar navigation, sticky header topbar with search and notifications bell, dismissible flash alerts partial, and dynamic content injection via @yield(\'content\').', 'resources/views/layouts/app.blade.php:')
    add_bullet_p('Minimalist centered authentication layout for login, registration, and role selection with shadow-soft card styling.', 'resources/views/layouts/auth.blade.php:')
    add_bullet_p('Partials for sidebar.blade.php (role-aware navigation links), navbar.blade.php (user profile and unread notification counter), and alerts.blade.php (success, error, warning flash messages).', 'Reusable Partials:')

    # ================= CHAPTER 7 =================
    add_heading_1('7. FORMS, VALIDATION & CSRF SECURITY')
    add_heading_2('7.1 Comprehensive Server-Side Validation Rules')
    add_body_p('Every user submission is validated on the server using Laravel\'s rigorous validation subsystem. If validation fails, Laravel automatically redirects back with an error bag, preserves previous inputs with old(), and highlights erroneous fields:')

    add_heading_3('Table 1.5: Server-Side Validation Rules Matrix')
    val_data = [
        ['User Registration', 'name: required|string|max:255, email: required|email|unique:users, password: required|confirmed|min:8, role: required|in:teacher,student'],
        ['User Login', 'email: required|email, password: required|string'],
        ['Classroom Creation', 'name: required|string|max:255, subject: required|string|max:255, section: nullable|string|max:100, theme_color: nullable|regex:/^#[a-fA-F0-9]{6}$/'],
        ['Join Classroom', 'code: required|string|size:7 (Must exist, cannot be classroom teacher, cannot join twice)'],
        ['Create Announcement', 'classroom_id: required|exists:classrooms,id, category_id: nullable|exists:categories,id, title: required|string|max:255, content: required|string, publication_date: required|date, due_date: nullable|date|after_or_equal:publication_date, attachment: nullable|file|mimes:pdf,doc,docx,jpg,png|max:10240'],
        ['Comments & Replies', 'comment: required|string|max:2000, parent_id: nullable|exists:comments,id (Commenter must be classroom member)']
    ]
    t_val = doc.add_table(rows=1, cols=2)
    style_table(t_val, [2.2, 4.3], ['Action / Form', 'Applied Validation Constraints & Security Rules'], val_data)

    add_heading_2('7.2 Security Safeguards')
    add_body_p('All POST, PUT, and DELETE forms incorporate the @csrf directive, generating encrypted cross-site request forgery tokens. Ownership policies guarantee that instructors can only edit announcements and classrooms they created, while read receipt privacy prevents students from accessing other classmates\' read tracking data.')

    # ================= CHAPTER 8 =================
    add_heading_1('8. CREATE, READ, UPDATE, DELETE (CRUD) OPERATIONS')
    add_body_p('The platform implements full MySQL database-backed CRUD operations across all functional entities:')
    add_bullet_p('Teachers execute Create (with automatic unique 7-character code generation), Read (paginated classroom cards and detail stream), Update (modifying subject, section, theme color), and Delete (cascading removal of posts and attachments).', 'Classroom CRUD:')
    add_bullet_p('Teachers create announcements with optional file attachments and due dates. The feed provides read filtering, search, and sorting. Announcements can be edited, transferred to another classroom owned by the teacher, or deleted with server file cleanup.', 'Announcement CRUD:')
    add_bullet_p('Automatically created in announcement_reads when a student views a post. Teachers read aggregated engagement analytics (total, viewed, unviewed, percentage).', 'Read Receipts Tracking:')
    add_bullet_p('Students and teachers post comments. Authors can edit or delete their comments, instructors can post nested replies, and instructors can moderate/delete any comment on their announcements.', 'Discussion & Comments CRUD:')

    # ================= CHAPTER 9 =================
    add_heading_1('9. SYSTEM DESIGN & ARCHITECTURE DIAGRAMS')
    add_body_p('The following diagrams represent the technical architecture, data structures, and user workflows designed and implemented in the system:')

    add_heading_2('9.1 System Architecture Diagram')
    add_image_with_caption(os.path.join(diag_dir, 'architecture_diagram.png'), 'Figure 1.1: System Architecture Diagram (Laravel MVC Model)')

    add_heading_2('9.2 Entity-Relationship (ER) Diagram')
    add_image_with_caption(os.path.join(diag_dir, 'er_diagram.png'), 'Figure 1.2: Entity-Relationship (ER) Diagram')

    add_heading_2('9.3 Use Case Diagram')
    add_image_with_caption(os.path.join(diag_dir, 'usecase_diagram.png'), 'Figure 1.3: UML Use Case Diagram')

    add_heading_2('9.4 Functional Process Flowchart')
    add_image_with_caption(os.path.join(diag_dir, 'flowchart_diagram.png'), 'Figure 1.4: Functional System Process Flowchart')

    # ================= CHAPTER 10 =================
    add_heading_1('10. SYSTEM TESTING & TEST CASES')
    add_body_p('Comprehensive functional and automated testing was executed on the live Laravel application running on PHP 8.2 and MySQL. All test cases passed successfully:')

    add_heading_3('Table 1.7: Comprehensive System Test Cases Matrix')
    test_cases_data = [
        ['TC01', 'Teacher Registration', 'Valid credentials and teacher role', 'Account created, redirected to /teacher/dashboard', 'Passed'],
        ['TC02', 'Student Registration', 'Valid credentials and student role', 'Account created, redirected to /student/dashboard', 'Passed'],
        ['TC03', 'Role Security Check', 'Student accessing /teacher/dashboard', 'Request intercepted, HTTP 403 Forbidden returned', 'Passed'],
        ['TC04', 'Classroom Creation', 'Name: CS-402, Subject: Laravel Web Dev', 'Classroom created with unique code WEB2026', 'Passed'],
        ['TC05', 'Student Join Code', 'Student enters valid code WEB2026', 'Student enrolled, classroom visible in student stream', 'Passed'],
        ['TC06', 'Duplicate Code Join', 'Student enters code already joined', 'Validation error: "You have already joined this classroom"', 'Passed'],
        ['TC07', 'Announcement Publish', 'Title, content, PDF upload, due date', 'Announcement created, file stored, students notified', 'Passed'],
        ['TC08', 'Pin Announcement', 'Teacher clicks Pin to Top button', 'Post locked to top with amber indicator badge', 'Passed'],
        ['TC09', 'Read Receipt Log', 'Student opens announcement detail', 'Record saved to announcement_reads table with timestamp', 'Passed'],
        ['TC10', 'Teacher Analytics', 'Teacher opens announcement view', 'Displays 100% viewed stats and student read status', 'Passed'],
        ['TC11', 'Comment & Reply', 'Student comments, teacher replies', 'Comment and nested reply displayed with author badges', 'Passed'],
        ['TC12', 'FullCalendar API', 'GET /calendar/events request', 'Returns JSON events with correct category hex colors', 'Passed']
    ]
    t_tc = doc.add_table(rows=1, cols=5)
    style_table(t_tc, [0.8, 1.5, 1.8, 1.8, 0.6], ['Test ID', 'Scenario / Function', 'Input Data', 'Expected & Verified Outcome', 'Status'], test_cases_data)

    # ================= CHAPTER 11 =================
    add_heading_1('11. SCREEN DESIGNS / PROJECT SCREENSHOTS')
    add_body_p('The following screenshots capture the verified, live interface of the Announcements application featuring the White and Warm Golden Yellow / Amber design system:')

    add_heading_2('Figure 1.5: Welcome & Landing Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig1_welcome.png'), 'Figure 1.5: Welcome & Landing Screen with System Highlights and Access Buttons')

    add_heading_2('Figure 1.6: User Authentication & Role Selection Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig2_login.png'), 'Figure 1.6: Authentication Screen with Demo Autofill and Google Sign-In')

    add_heading_2('Figure 1.7: Teacher Dashboard Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig3_teacher_dashboard.png'), 'Figure 1.7: Teacher Dashboard with Metric Cards, Classrooms, and Recent Stream')

    add_heading_2('Figure 1.8: Student Dashboard Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig4_student_dashboard.png'), 'Figure 1.8: Student Dashboard with Enrolled Classrooms, Unread Counters, and Deadlines')

    add_heading_2('Figure 1.9: Classroom Management & Code Distribution Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig5_classrooms.png'), 'Figure 1.9: Classroom Cards with One-Click Joining Code Copy Buttons')

    add_heading_2('Figure 1.10: Classroom Stream & Class Roster Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig6_classroom_stream.png'), 'Figure 1.10: Google Classroom-Inspired Header Banner, Announcement Stream, and Roster')

    add_heading_2('Figure 1.11: Announcements Feed with Category Filtering & Search Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig7_announcements_feed.png'), 'Figure 1.11: Filterable Announcements Feed with Category Badges and Due Dates')

    add_heading_2('Figure 1.12: Create / Publish Announcement Form Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig8_create_announcement.png'), 'Figure 1.12: Announcement Authoring Form with Due Dates, Pinning, and File Attachments')

    add_heading_2('Figure 1.13: Announcement Details, Attachments & Read Receipts Screen')
    add_image_with_caption(os.path.join(sc_dir, 'fig9_announcement_details.png'), 'Figure 1.13: Announcement Post View, Document Downloads, Read Receipts Analytics, and Comments')

    add_heading_2('Figure 1.14: Interactive Deadlines & Schedule Calendar Screen (FullCalendar.js)')
    add_image_with_caption(os.path.join(sc_dir, 'fig10_calendar.png'), 'Figure 1.14: FullCalendar.js Interactive Schedule with Category Color Coding and Month/Week Views')

    # ================= CHAPTER 12 =================
    add_heading_1('12. CONCLUSION & FUTURE ENHANCEMENTS')
    add_heading_2('12.1 Project Conclusion')
    add_body_p('The Announcements – Smart Classroom & Announcement Management System has been fully developed, rigorously tested, and successfully deployed using Laravel 11, PHP 8.2, MySQL, Bootstrap 5, and FullCalendar.js. By combining Google Classroom-inspired classroom workflows with unique joining codes, categorized announcement feeds, file distribution, automated read receipts, and interactive calendar scheduling, the platform provides a comprehensive, modern solution for academic communication.')

    add_heading_2('12.2 Key Outcomes Achieved')
    add_bullet_p('Secure multi-role access separating teacher management from student viewing.', 'Role-Based Authorization:')
    add_bullet_p('Complete database-backed CRUD across Classrooms, Announcements, and Comments.', 'Database-Driven Operations:')
    add_bullet_p('Unique code enrollment eliminates manual student registration overhead.', 'Zero-Friction Enrollment:')
    add_bullet_p('Solves the accountability gap by proving which students opened urgent announcements.', 'Read Tracking Transparency:')
    add_bullet_p('Visual distinction replacing standard blue with a fresh academic amber/gold palette.', 'Modern UI Design System:')

    add_heading_2('12.3 Future Enhancements')
    add_bullet_p('Implementation of web push notifications and SMS alerts for approaching deadlines.', 'Push Notifications:')
    add_bullet_p('Integration with Google Drive and OneDrive APIs for cloud document attachment syncing.', 'Cloud Storage Connectors:')
    add_bullet_p('Adding submission portals and rubric evaluation forms to assignment announcements.', 'Assignment Grading Module:')

    # ================= BIBLIOGRAPHY =================
    add_heading_1('BIBLIOGRAPHY & REFERENCES')
    add_heading_2('Online References')
    add_bullet_p('Laravel Official Documentation (Version 11.x) – https://laravel.com/docs', 'Laravel Framework:')
    add_bullet_p('Bootstrap 5 Documentation & Component Guide – https://getbootstrap.com/docs/5.3/', 'Bootstrap 5.3:')
    add_bullet_p('FullCalendar JavaScript Event Calendar Library – https://fullcalendar.io/docs', 'FullCalendar.js:')
    add_bullet_p('PHP Manual (PHP 8.2) – https://www.php.net/manual/en/', 'PHP Programming:')
    add_heading_2('Academic & Technical References')
    add_bullet_p('Silberschatz, A., Korth, H. F., & Sudarshan, S. (2020). Database System Concepts (7th ed.). McGraw-Hill.', 'Database Systems:')
    add_bullet_p('Pressman, R. S., & Maxim, B. R. (2020). Software Engineering: A Practitioner\'s Approach (9th ed.). McGraw-Hill.', 'Software Engineering:')

    # ================= UPDATE INDICES =================
    # Table 2: Contents
    t_contents = doc.tables[2]
    for r in list(t_contents.rows)[1:]:
        t_contents._tbl.remove(r._tr)

    contents_rows = [
        ['1', 'PROBLEM STATEMENT & SCOPE', '1'],
        ['2', 'PREAMBLE & MODULE DESCRIPTION', '2'],
        ['3', 'LARAVEL PROJECT STRUCTURE', '3'],
        ['4', 'DATABASE CONNECTIVITY & CONFIGURATION', '4'],
        ['5', 'MODELS & DATABASE MIGRATIONS', '5'],
        ['6', 'BLADE TEMPLATES & UI DESIGN SYSTEM', '8'],
        ['7', 'FORMS, VALIDATION & CSRF SECURITY', '8'],
        ['8', 'CREATE, READ, UPDATE, DELETE (CRUD) OPERATIONS', '9'],
        ['9', 'SYSTEM DESIGN & ARCHITECTURE DIAGRAMS', '10'],
        ['10', 'SYSTEM TESTING & TEST CASES', '12'],
        ['11', 'SCREEN DESIGNS / PROJECT SCREENSHOTS', '13'],
        ['12', 'CONCLUSION & FUTURE ENHANCEMENTS', '19'],
        ['-', 'BIBLIOGRAPHY & REFERENCES', '20']
    ]
    for r_data in contents_rows:
        row = t_contents.add_row()
        for i, val in enumerate(r_data):
            row.cells[i].text = val
            p = row.cells[i].paragraphs[0]
            if i == 0 or i == 2:
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            for r in p.runs:
                format_run(r, size_pt=11)

    # Table 3: Figure Index
    t_figures = doc.tables[3]
    for r in list(t_figures.rows)[1:]:
        t_figures._tbl.remove(r._tr)

    fig_rows = [
        ['1', 'Figure 1.1', 'System Architecture Diagram (Laravel MVC Model)', '10'],
        ['2', 'Figure 1.2', 'Entity-Relationship (ER) Diagram', '11'],
        ['3', 'Figure 1.3', 'UML Use Case Diagram', '11'],
        ['4', 'Figure 1.4', 'Functional System Process Flowchart', '12'],
        ['5', 'Figure 1.5', 'Welcome & Landing Screen', '14'],
        ['6', 'Figure 1.6', 'User Authentication & Role Selection Screen', '14'],
        ['7', 'Figure 1.7', 'Teacher Dashboard Screen', '15'],
        ['8', 'Figure 1.8', 'Student Dashboard Screen', '15'],
        ['9', 'Figure 1.9', 'Classroom Management & Code Distribution Screen', '16'],
        ['10', 'Figure 1.10', 'Classroom Stream & Class Roster Screen', '16'],
        ['11', 'Figure 1.11', 'Announcements Feed with Filtering & Search Screen', '16'],
        ['12', 'Figure 1.12', 'Create / Publish Announcement Form Screen', '17'],
        ['13', 'Figure 1.13', 'Announcement Details, Attachments & Read Receipts Screen', '17'],
        ['14', 'Figure 1.14', 'Interactive Deadlines Calendar Screen (FullCalendar.js)', '18']
    ]
    for r_data in fig_rows:
        row = t_figures.add_row()
        for i, val in enumerate(r_data):
            row.cells[i].text = val
            p = row.cells[i].paragraphs[0]
            if i in [0, 1, 3]:
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            for r in p.runs:
                format_run(r, size_pt=10.5)

    # Table 4: Table Index
    t_tables = doc.tables[4]
    for r in list(t_tables.rows)[1:]:
        t_tables._tbl.remove(r._tr)

    tbl_rows = [
        ['1', 'Table 1.1', 'users Table Structure', '5'],
        ['2', 'Table 1.2', 'classrooms Table Structure', '6'],
        ['3', 'Table 1.3', 'announcements Table Structure', '6'],
        ['4', 'Table 1.4', 'Secondary Database Tables Overview', '7'],
        ['5', 'Table 1.5', 'Server-Side Validation Rules Matrix', '9'],
        ['6', 'Table 1.6', 'Functional Modules Description Matrix', '2'],
        ['7', 'Table 1.7', 'Comprehensive System Test Cases Matrix', '12']
    ]
    for r_data in tbl_rows:
        row = t_tables.add_row()
        for i, val in enumerate(r_data):
            row.cells[i].text = val
            p = row.cells[i].paragraphs[0]
            if i in [0, 1, 3]:
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            for r in p.runs:
                format_run(r, size_pt=10.5)

    # Save initial pass before page calculation
    doc.save(dest_path)
    print(f'Milestone 2 Report saved at: {dest_path}')

if __name__ == '__main__':
    create_milestone_2_report()
