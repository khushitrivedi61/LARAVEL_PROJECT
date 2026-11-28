@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Header with Quick Action -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Teacher Dashboard</h3>
            <p class="text-muted small mb-0">Welcome back, {{ Auth::user()->name }}! Here is what's happening across your classrooms.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('classrooms.create') }}" class="btn btn-outline-primary rounded-3 px-3">
                <i class="bi bi-building-add me-1"></i> New Classroom
            </a>
            <a href="{{ route('announcements.create') }}" class="btn btn-brand rounded-3 px-3 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Create Announcement
            </a>
        </div>
    </div>

    <!-- Metrics Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Total Classrooms</span>
                    <div class="p-2 bg-primary-subtle rounded-3 text-primary">
                        <i class="bi bi-easel2-fill fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $totalClassrooms }}</div>
                <div class="text-muted small mt-1">
                    <a href="{{ route('classrooms.index') }}" class="text-decoration-none text-primary fw-semibold small">View all classrooms &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Enrolled Students</span>
                    <div class="p-2 bg-success-subtle rounded-3 text-success">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $totalStudents }}</div>
                <div class="text-muted small mt-1">Unique enrolled students</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Total Announcements</span>
                    <div class="p-2 bg-info-subtle rounded-3 text-info">
                        <i class="bi bi-megaphone-fill fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $totalAnnouncements }}</div>
                <div class="text-muted small mt-1">Published posts & updates</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Upcoming Deadlines</span>
                    <div class="p-2 bg-warning-subtle rounded-3 text-warning">
                        <i class="bi bi-calendar-check-fill fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $upcomingDeadlines->count() }}</div>
                <div class="text-muted small mt-1">
                    <a href="{{ route('calendar.index') }}" class="text-decoration-none text-warning fw-semibold small">Open calendar &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Split -->
    <div class="row g-4">
        <!-- Left Column: Classrooms & Recent Announcements -->
        <div class="col-lg-8">
            <!-- Classrooms Section -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-easel2 text-primary me-2"></i> My Classrooms
                    </h5>
                    <a href="{{ route('classrooms.index') }}" class="btn btn-sm btn-light text-primary fw-semibold">View All</a>
                </div>
                <div class="card-body p-3">
                    @if($classrooms->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-building-exclamation fs-1 text-muted opacity-50"></i>
                            <h6 class="fw-bold text-dark mt-2">No classrooms yet</h6>
                            <p class="text-muted small mb-3">Create your first classroom and invite students with a unique code.</p>
                            <a href="{{ route('classrooms.create') }}" class="btn btn-brand btn-sm">Create Classroom</a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($classrooms->take(3) as $classroom)
                                <div class="col-md-6 col-xl-4">
                                    <div class="card card-custom card-hover h-100 overflow-hidden" style="border-top: 4px solid {{ $classroom->theme_color }};">
                                        <div class="p-3">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="fw-bold mb-0 text-truncate" style="max-width: 140px;">{{ $classroom->name }}</h6>
                                                <span class="badge bg-light text-secondary border">Code: {{ $classroom->code }}</span>
                                            </div>
                                            <div class="text-muted small mb-3 text-truncate">{{ $classroom->subject }}</div>
                                            <div class="d-flex justify-content-between align-items-center small text-muted border-top pt-2">
                                                <span><i class="bi bi-people me-1"></i> {{ $classroom->students_count }} students</span>
                                                <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill">Open</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Announcements -->
            <div class="card card-custom">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-megaphone text-primary me-2"></i> Recent Announcements
                    </h5>
                    <a href="{{ route('announcements.index') }}" class="btn btn-sm btn-light text-primary fw-semibold">View All</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentAnnouncements as $announcement)
                        <div class="p-3 border-bottom {{ $announcement->is_pinned ? 'bg-light-subtle' : '' }}">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    @if($announcement->is_pinned)
                                        <span class="badge bg-warning text-dark"><i class="bi bi-pin-angle-fill"></i> Pinned</span>
                                    @endif
                                    <span class="badge" style="background-color: {{ $announcement->category?->color ?? '#d97706' }}; color: #fff;">
                                        {{ $announcement->category?->name ?? 'General' }}
                                    </span>
                                    <span class="text-muted small">{{ $announcement->classroom->name }}</span>
                                </div>
                                <span class="text-muted small">{{ $announcement->publication_date->format('M d, Y') }}</span>
                            </div>
                            <h6 class="fw-bold mb-1">
                                <a href="{{ route('announcements.show', $announcement->id) }}" class="text-dark text-decoration-none hover-primary">
                                    {{ $announcement->title }}
                                </a>
                            </h6>
                            <p class="text-muted small mb-2 text-truncate">{{ Str::limit(strip_tags($announcement->content), 120) }}</p>
                            <div class="d-flex align-items-center gap-3 small text-muted">
                                <span><i class="bi bi-eye text-primary me-1"></i> {{ $announcement->reads_count }} read</span>
                                <span><i class="bi bi-chat text-secondary me-1"></i> {{ $announcement->comments_count }} comments</span>
                                @if($announcement->attachments->count() > 0)
                                    <span><i class="bi bi-paperclip text-success me-1"></i> {{ $announcement->attachments->count() }} file</span>
                                @endif
                                @if($announcement->due_date)
                                    <span class="text-danger fw-semibold"><i class="bi bi-clock me-1"></i> Due {{ $announcement->due_date->format('M d, g:i A') }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-megaphone-slash fs-1 text-muted opacity-50"></i>
                            <h6 class="fw-bold text-dark mt-2">No announcements published</h6>
                            <p class="text-muted small mb-3">Publish updates, exams, or homework assignments to your classrooms.</p>
                            <a href="{{ route('announcements.create') }}" class="btn btn-brand btn-sm">Create Announcement</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Upcoming Deadlines & Notifications -->
        <div class="col-lg-4">
            <!-- Upcoming Deadlines -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-calendar-check text-warning me-2"></i> Upcoming Deadlines
                    </h6>
                    <a href="{{ route('calendar.index') }}" class="text-muted small text-decoration-none">Calendar &rarr;</a>
                </div>
                <div class="card-body p-3">
                    @forelse($upcomingDeadlines as $deadline)
                        <div class="p-2 mb-2 rounded-3 bg-light border d-flex align-items-center justify-content-between">
                            <div>
                                <a href="{{ route('announcements.show', $deadline->id) }}" class="fw-semibold text-dark text-decoration-none small d-block text-truncate" style="max-width: 170px;">
                                    {{ $deadline->title }}
                                </a>
                                <span class="text-muted" style="font-size: 0.72rem;">{{ $deadline->classroom->name }}</span>
                            </div>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 0.7rem;">
                                {{ $deadline->due_date->format('M d, g:i A') }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted small">
                            <i class="bi bi-calendar-check fs-4 d-block mb-1 opacity-50"></i>
                            No upcoming deadlines scheduled
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Notifications -->
            <div class="card card-custom">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bell text-info me-2"></i> Notifications
                    </h6>
                    <a href="{{ route('notifications.index') }}" class="text-muted small text-decoration-none">All &rarr;</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentNotifications as $n)
                        <a href="{{ route('notifications.read', $n->id) }}" class="d-block p-3 border-bottom text-decoration-none {{ $n->read_at ? 'opacity-75' : 'bg-light-subtle' }}">
                            <div class="small fw-bold text-dark mb-1">{{ $n->data['title'] ?? 'Notification' }}</div>
                            <div class="small text-muted text-truncate mb-1">{{ $n->data['message'] ?? '' }}</div>
                            <div class="text-muted" style="font-size: 0.7rem;">{{ $n->created_at->diffForHumans() }}</div>
                        </a>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-bell-slash fs-4 d-block mb-1 opacity-50"></i>
                            No notifications
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
