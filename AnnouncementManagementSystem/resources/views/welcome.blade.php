@extends('layouts.auth')

@section('title', 'Welcome to Announcements')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="card auth-card p-4 p-md-5">
            <div class="text-center mb-5">
                <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-4 text-white shadow-sm mb-3" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); box-shadow: 0 8px 20px rgba(217, 119, 6, 0.3) !important;">
                    <i class="bi bi-megaphone-fill fs-2"></i>
                </div>
                <h1 class="display-6 fw-bold text-dark mb-2">Announcements</h1>
                <p class="lead text-muted mx-auto" style="max-width: 650px;">
                    Smart Classroom & Announcement Management System designed for seamless teacher-student communication, deadline tracking, and document distribution.
                </p>
                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="{{ route('login') }}" class="btn btn-brand px-4 py-2 fs-6">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Account
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary px-4 py-2 fs-6 fw-semibold rounded-3">
                        <i class="bi bi-person-plus me-1"></i> Create New Account
                    </a>
                </div>
            </div>

            <!-- Features Grid -->
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100">
                        <div class="text-primary fs-3 mb-3">
                            <i class="bi bi-easel2-fill"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Classrooms & Codes</h5>
                        <p class="text-muted small mb-0">
                            Teachers can easily create dedicated subject classrooms with auto-generated unique joining codes for instant student enrollment.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100">
                        <div class="text-warning fs-3 mb-3">
                            <i class="bi bi-pin-angle-fill"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Smart Announcements</h5>
                        <p class="text-muted small mb-0">
                            Categorized posts (Exam, Assignment, Event, Important), pin to top, multi-format attachments (PDF, DOCX, Images), and read receipts.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light border h-100">
                        <div class="text-success fs-3 mb-3">
                            <i class="bi bi-calendar2-check-fill"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Deadlines & Calendar</h5>
                        <p class="text-muted small mb-0">
                            FullCalendar.js integration with approaching/overdue indicators, real-time comment threads, and database notifications.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Demo Credentials Helper Banner -->
            <div class="mt-5 p-3 rounded-3 bg-light border text-center">
                <span class="text-muted small">Ready to explore? You can sign in using pre-configured seed accounts or register your own Teacher / Student profile.</span>
            </div>
        </div>
    </div>
</div>
@endsection
