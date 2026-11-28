@extends('layouts.app')

@section('title', 'Announcements Feed')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Announcements Feed</h3>
            <p class="text-muted small mb-0">Browse and filter classroom updates, assignments, exams, and event notices.</p>
        </div>
        @if(Auth::user()->isTeacher())
            <div>
                <a href="{{ route('announcements.create') }}" class="btn btn-brand rounded-3 px-3 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> New Announcement
                </a>
            </div>
        @endif
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('announcements.index') }}" class="row g-2 align-items-center">
            <!-- Search -->
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search title or content..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Classroom Filter -->
            <div class="col-sm-6 col-md-3">
                <select name="classroom_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Classrooms</option>
                    @foreach($userClassrooms as $cls)
                        <option value="{{ $cls->id }}" {{ request('classroom_id') == $cls->id ? 'selected' : '' }}>
                            {{ $cls->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Category Filter -->
            <div class="col-sm-6 col-md-2">
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sort -->
            <div class="col-sm-6 col-md-2">
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                </select>
            </div>

            <!-- Reset -->
            <div class="col-sm-6 col-md-1">
                @if(request()->hasAny(['search', 'classroom_id', 'category_id', 'sort']))
                    <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary w-100" title="Reset Filters">
                        <i class="bi bi-x-circle"></i>
                    </a>
                @else
                    <button type="submit" class="btn btn-light w-100 border text-muted">
                        <i class="bi bi-funnel"></i>
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Feed Stream -->
    @if($announcements->isEmpty())
        <div class="card card-custom p-5 text-center">
            <i class="bi bi-megaphone-slash fs-1 text-muted opacity-50 mb-2"></i>
            <h5 class="fw-bold text-dark">No announcements found</h5>
            <p class="text-muted small mb-3">Try adjusting your filters or search keywords.</p>
            @if(request()->hasAny(['search', 'classroom_id', 'category_id']))
                <div>
                    <a href="{{ route('announcements.index') }}" class="btn btn-outline-primary btn-sm">Clear Filters</a>
                </div>
            @endif
        </div>
    @else
        <div class="row g-3">
            @foreach($announcements as $announcement)
                @php
                    $isStudent = Auth::user()->isStudent();
                    $hasRead = $isStudent ? in_array($announcement->id, $readIds) : true;
                @endphp
                <div class="col-12">
                    <div class="card card-custom card-hover overflow-hidden {{ $announcement->is_pinned ? 'announcement-card pinned' : '' }} {{ !$hasRead ? 'bg-primary-subtle bg-opacity-10' : '' }}">
                        <div class="p-4">
                            <!-- Top Meta Row -->
                            <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    @if(!$hasRead)
                                        <span class="badge bg-danger rounded-pill"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> New / Unread</span>
                                    @endif
                                    @if($announcement->is_pinned)
                                        <span class="badge bg-warning text-dark"><i class="bi bi-pin-angle-fill me-1"></i> Pinned</span>
                                    @endif
                                    <span class="badge" style="background-color: {{ $announcement->category?->color ?? '#d97706' }}; color: #fff;">
                                        {{ $announcement->category?->name ?? 'General' }}
                                    </span>
                                    <a href="{{ route('classrooms.show', $announcement->classroom_id) }}" class="badge bg-light text-secondary border text-decoration-none">
                                        <i class="bi bi-easel2 me-1"></i> {{ $announcement->classroom->name }}
                                    </a>
                                </div>
                                <span class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i> Published: {{ $announcement->publication_date->format('M d, Y') }}
                                </span>
                            </div>

                            <!-- Title -->
                            <h5 class="fw-bold text-dark mb-2">
                                <a href="{{ route('announcements.show', $announcement->id) }}" class="text-dark text-decoration-none hover-primary">
                                    {{ $announcement->title }}
                                </a>
                            </h5>

                            <!-- Content Preview -->
                            <p class="text-secondary small mb-3">
                                {{ Str::limit(strip_tags($announcement->content), 200) }}
                            </p>

                            <!-- Badges: Due Date & Attachments -->
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @if($announcement->due_date)
                                    @php
                                        $dueStatus = $announcement->due_status;
                                        $badgeClass = match($dueStatus) {
                                            'overdue' => 'bg-danger text-white',
                                            'approaching' => 'bg-warning text-dark',
                                            default => 'bg-primary-subtle text-primary border border-primary-subtle'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-clock-fill"></i> Due: {{ $announcement->due_date->format('M d, Y - g:i A') }} ({{ ucfirst($dueStatus) }})
                                    </span>
                                @endif

                                @if($announcement->attachments->count() > 0)
                                    @foreach($announcement->attachments as $att)
                                        <a href="{{ route('attachments.download', $att->id) }}" class="badge bg-light text-dark border text-decoration-none d-inline-flex align-items-center gap-1">
                                            <i class="bi {{ $att->icon_class }}"></i> {{ $att->file_name }} ({{ $att->formatted_size }})
                                        </a>
                                    @endforeach
                                @endif
                            </div>

                            <!-- Footer Bar -->
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top small text-muted">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex align-items-center gap-1">
                                        <i class="bi bi-person-circle"></i> {{ $announcement->user->name }}
                                    </span>
                                    <span><i class="bi bi-chat-left-text me-1"></i> {{ $announcement->comments_count }} comments</span>
                                    @if(Auth::user()->isTeacher())
                                        <span><i class="bi bi-eye text-primary me-1"></i> {{ $announcement->reads_count }} views</span>
                                    @endif
                                </div>
                                <a href="{{ route('announcements.show', $announcement->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Read Full Post &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $announcements->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
