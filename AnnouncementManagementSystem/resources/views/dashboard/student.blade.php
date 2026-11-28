@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Header with Join Action -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Student Dashboard</h3>
            <p class="text-muted small mb-0">Welcome back, {{ Auth::user()->name }}! Track announcements, submissions, and deadlines.</p>
        </div>
        <div>
            <a href="{{ route('classrooms.joinForm') }}" class="btn btn-success rounded-3 px-3 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Join Classroom with Code
            </a>
        </div>
    </div>

    <!-- Metrics Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Enrolled Classrooms</span>
                    <div class="p-2 bg-success-subtle rounded-3 text-success">
                        <i class="bi bi-easel2-fill fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $joinedClassrooms->count() }}</div>
                <div class="text-muted small mt-1">
                    <a href="{{ route('classrooms.index') }}" class="text-decoration-none text-success fw-semibold small">View classrooms &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Total Announcements</span>
                    <div class="p-2 bg-primary-subtle rounded-3 text-primary">
                        <i class="bi bi-megaphone-fill fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $totalAnnouncements }}</div>
                <div class="text-muted small mt-1">Across all your classes</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Unread Announcements</span>
                    <div class="p-2 {{ $unreadCount > 0 ? 'bg-danger-subtle text-danger' : 'bg-light text-secondary' }} rounded-3">
                        <i class="bi bi-envelope-open-fill fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold {{ $unreadCount > 0 ? 'text-danger' : 'text-dark' }}">{{ $unreadCount }}</div>
                <div class="text-muted small mt-1">{{ $unreadCount > 0 ? 'Needs your attention' : 'All caught up!' }}</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Upcoming Deadlines</span>
                    <div class="p-2 bg-warning-subtle rounded-3 text-warning">
                        <i class="bi bi-alarm-fill fs-5"></i>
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
        <!-- Left: Joined Classrooms & Recent Announcements Feed -->
        <div class="col-lg-8">
            <!-- Joined Classrooms Carousel/Grid -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-easel2 text-success me-2"></i> My Classrooms
                    </h5>
                    <a href="{{ route('classrooms.index') }}" class="btn btn-sm btn-light text-success fw-semibold">All Classes</a>
                </div>
                <div class="card-body p-3">
                    @if($joinedClassrooms->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-journal-x fs-1 text-muted opacity-50"></i>
                            <h6 class="fw-bold text-dark mt-2">You haven't joined any classrooms yet</h6>
                            <p class="text-muted small mb-3">Ask your teacher for the classroom code and join to receive announcements.</p>
                            <a href="{{ route('classrooms.joinForm') }}" class="btn btn-success btn-sm">Join with Code</a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($joinedClassrooms->take(3) as $classroom)
                                <div class="col-md-6 col-xl-4">
                                    <div class="card card-custom card-hover h-100 overflow-hidden" style="border-top: 4px solid {{ $classroom->theme_color }};">
                                        <div class="p-3">
                                            <h6 class="fw-bold mb-1 text-truncate">{{ $classroom->name }}</h6>
                                            <div class="text-muted small mb-2 text-truncate">{{ $classroom->subject }}</div>
                                            <div class="small text-secondary mb-3">
                                                <i class="bi bi-person me-1"></i> {{ $classroom->teacher->name }}
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                                <span class="small text-muted"><i class="bi bi-megaphone me-1"></i> {{ $classroom->announcements_count }}</span>
                                                <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-sm btn-outline-success py-0 px-2 rounded-pill">Open</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Announcements Feed -->
            <div class="card card-custom">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bell text-primary me-2"></i> Classroom Stream
                    </h5>
                    <a href="{{ route('announcements.index') }}" class="btn btn-sm btn-light text-primary fw-semibold">View All Stream</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentAnnouncements as $announcement)
                        @php $hasRead = in_array($announcement->id, $readIds); @endphp
                        <div class="p-3 border-bottom {{ $announcement->is_pinned ? 'announcement-card pinned' : '' }} {{ !$hasRead ? 'bg-primary-subtle bg-opacity-10' : '' }}">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    @if(!$hasRead)
                                        <span class="badge bg-danger rounded-pill">Unread</span>
                                    @endif
                                    @if($announcement->is_pinned)
                                        <span class="badge bg-warning text-dark"><i class="bi bi-pin-angle-fill"></i> Pinned</span>
                                    @endif
                                    <span class="badge" style="background-color: {{ $announcement->category?->color ?? '#d97706' }}; color: #fff;">
                                        {{ $announcement->category?->name ?? 'General' }}
                                    </span>
                                    <span class="text-muted small fw-semibold">{{ $announcement->classroom->name }}</span>
                                </div>
                                <span class="text-muted small">{{ $announcement->publication_date->format('M d, Y') }}</span>
                            </div>
                            <h6 class="fw-bold mb-1">
                                <a href="{{ route('announcements.show', $announcement->id) }}" class="text-dark text-decoration-none">
                                    {{ $announcement->title }}
                                </a>
                            </h6>
                            <p class="text-muted small mb-2 text-truncate">{{ Str::limit(strip_tags($announcement->content), 120) }}</p>
                            <div class="d-flex align-items-center gap-3 small text-muted">
                                <span><i class="bi bi-person me-1"></i> {{ $announcement->classroom->teacher->name }}</span>
                                @if($announcement->attachments->count() > 0)
                                    <span><i class="bi bi-paperclip text-success me-1"></i> Attachment</span>
                                @endif
                                @if($announcement->due_date)
                                    <span class="text-danger fw-semibold"><i class="bi bi-clock me-1"></i> Due {{ $announcement->due_date->format('M d, g:i A') }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash fs-1 text-muted opacity-50"></i>
                            <h6 class="fw-bold text-dark mt-2">No announcements in your stream</h6>
                            <p class="text-muted small mb-0">Join classrooms to view teacher announcements.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Upcoming Deadlines & Calendar Widget -->
        <div class="col-lg-4">
            <!-- Upcoming Deadlines -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-alarm text-warning me-2"></i> Upcoming Deadlines
                    </h6>
                    <a href="{{ route('calendar.index') }}" class="text-muted small text-decoration-none">Calendar &rarr;</a>
                </div>
                <div class="card-body p-3">
                    @forelse($upcomingDeadlines as $deadline)
                        @php
                            $isUrgent = $deadline->due_date->diffInHours(now()) <= 48;
                        @endphp
                        <div class="p-2 mb-2 rounded-3 bg-light border d-flex align-items-center justify-content-between">
                            <div>
                                <a href="{{ route('announcements.show', $deadline->id) }}" class="fw-semibold text-dark text-decoration-none small d-block text-truncate" style="max-width: 170px;">
                                    {{ $deadline->title }}
                                </a>
                                <span class="text-muted" style="font-size: 0.72rem;">{{ $deadline->classroom->name }}</span>
                            </div>
                            <span class="badge {{ $isUrgent ? 'bg-danger text-white' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }}" style="font-size: 0.7rem;">
                                {{ $deadline->due_date->format('M d, g:i A') }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted small">
                            <i class="bi bi-check-circle fs-4 text-success d-block mb-1 opacity-75"></i>
                            No upcoming deadlines!
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Calendar Preview List -->
            <div class="card card-custom">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-calendar3 text-primary me-2"></i> Calendar Schedule
                    </h6>
                    <a href="{{ route('calendar.index') }}" class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill">Open</a>
                </div>
                <div class="card-body p-3">
                    @forelse($calendarPreview as $item)
                        <div class="d-flex align-items-start gap-2 mb-3 pb-2 border-bottom">
                            <div class="text-center p-1 rounded-3 bg-light border" style="min-width: 48px;">
                                <div class="fw-bold small text-primary" style="font-size: 0.72rem;">{{ $item->due_date->format('M') }}</div>
                                <div class="fw-bolder fs-6 text-dark" style="margin-top: -3px;">{{ $item->due_date->format('d') }}</div>
                            </div>
                            <div class="overflow-hidden">
                                <a href="{{ route('announcements.show', $item->id) }}" class="text-dark fw-semibold small text-decoration-none d-block text-truncate">
                                    {{ $item->title }}
                                </a>
                                <span class="badge" style="background-color: {{ $item->category?->color ?? '#d97706' }}; font-size: 0.65rem;">
                                    {{ $item->category?->name ?? 'General' }}
                                </span>
                                <span class="text-muted ms-1" style="font-size: 0.7rem;">{{ $item->due_date->format('g:i A') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-calendar-x fs-4 d-block mb-1 opacity-50"></i>
                            No scheduled dates yet
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
