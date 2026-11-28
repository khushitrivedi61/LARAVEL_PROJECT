@extends('layouts.app')

@section('title', $classroom->name)

@section('content')
<div class="container-fluid p-0">
    <!-- Google Classroom Style Banner -->
    <div class="rounded-4 p-4 p-md-5 text-white mb-4 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, {{ $classroom->theme_color }} 0%, #0f172a 100%);">
        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
                <div>
                    <h2 class="display-6 fw-bold mb-1">{{ $classroom->name }}</h2>
                    <p class="fs-5 opacity-90 mb-2">{{ $classroom->subject }} {{ $classroom->section ? '• Section ' . $classroom->section : '' }}</p>
                    <div class="small opacity-75">
                        <i class="bi bi-person-circle me-1"></i> Instructor: <strong>{{ $classroom->teacher->name }}</strong>
                    </div>
                </div>

                <!-- Class Code Card -->
                <div class="bg-white text-dark p-3 rounded-3 shadow-sm" style="min-width: 220px;">
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Class Joining Code</div>
                    <div class="d-flex align-items-center justify-content-between gap-2 mt-1">
                        <span class="fs-4 fw-bolder font-monospace text-primary tracking-wider">{{ $classroom->code }}</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="copyCodeBtn" onclick="copyClassCode('{{ $classroom->code }}')">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                    <div class="text-muted mt-1" style="font-size: 0.72rem;">Share this code with students to join</div>
                </div>
            </div>

            @if($classroom->description)
                <div class="mt-3 pt-3 border-top border-white border-opacity-25 small opacity-90" style="max-width: 800px;">
                    {{ $classroom->description }}
                </div>
            @endif
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs border-bottom mb-4" id="classroomTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold text-dark px-4 py-2" id="stream-tab" data-bs-toggle="tab" data-bs-target="#stream-pane" type="button" role="tab">
                <i class="bi bi-megaphone me-1 text-primary"></i> Stream ({{ $classroom->announcements()->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold text-dark px-4 py-2" id="roster-tab" data-bs-toggle="tab" data-bs-target="#roster-pane" type="button" role="tab">
                <i class="bi bi-people me-1 text-success"></i> Students & Roster ({{ $classroom->students()->count() }})
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="classroomTabsContent">
        <!-- Stream Tab Pane -->
        <div class="tab-pane fade show active" id="stream-pane" role="tabpanel">
            <div class="row g-4">
                <!-- Left Column: Announcements Stream -->
                <div class="col-lg-8">
                    <!-- Quick Announcement Box for Teacher -->
                    @if(Auth::user()->isTeacher() && $classroom->teacher_id === Auth::id())
                        <div class="card card-custom p-3 mb-4 shadow-sm bg-light-subtle">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <a href="{{ route('announcements.create', ['classroom_id' => $classroom->id]) }}" class="form-control text-muted text-decoration-none bg-white rounded-pill py-2 px-3 shadow-none border">
                                    Announce something to your class...
                                </a>
                                <a href="{{ route('announcements.create', ['classroom_id' => $classroom->id]) }}" class="btn btn-brand rounded-circle p-2" style="width: 38px; height: 38px;">
                                    <i class="bi bi-send-fill text-white"></i>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Feed Cards -->
                    @if($announcements->isEmpty())
                        <div class="card card-custom p-5 text-center">
                            <i class="bi bi-megaphone fs-1 text-muted opacity-50 mb-2"></i>
                            <h5 class="fw-bold text-dark">No announcements posted yet</h5>
                            <p class="text-muted small mb-3">This classroom does not have any announcements published.</p>
                            @if(Auth::user()->isTeacher() && $classroom->teacher_id === Auth::id())
                                <div>
                                    <a href="{{ route('announcements.create', ['classroom_id' => $classroom->id]) }}" class="btn btn-brand btn-sm">
                                        Post First Announcement
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        @foreach($announcements as $announcement)
                            <div class="card card-custom card-hover mb-3 overflow-hidden {{ $announcement->is_pinned ? 'announcement-card pinned' : '' }}">
                                <div class="p-4">
                                    <!-- Header -->
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            @if($announcement->is_pinned)
                                                <span class="badge bg-warning text-dark"><i class="bi bi-pin-angle-fill me-1"></i> Pinned</span>
                                            @endif
                                            <span class="badge" style="background-color: {{ $announcement->category?->color ?? '#d97706' }}; color: #fff;">
                                                {{ $announcement->category?->name ?? 'General' }}
                                            </span>
                                            <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> {{ $announcement->publication_date->format('M d, Y') }}</span>
                                        </div>

                                        <!-- Teacher Actions Dropdown -->
                                        @if(Auth::user()->isTeacher() && $announcement->user_id === Auth::id())
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border-0 rounded-circle" type="button" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                                    <li>
                                                        <a class="dropdown-item small" href="{{ route('announcements.edit', $announcement->id) }}">
                                                            <i class="bi bi-pencil me-2 text-primary"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <form method="POST" action="{{ route('announcements.pin', $announcement->id) }}">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item small">
                                                                <i class="bi {{ $announcement->is_pinned ? 'bi-pin-angle' : 'bi-pin-angle-fill' }} me-2 text-warning"></i>
                                                                {{ $announcement->is_pinned ? 'Unpin' : 'Pin to Top' }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form method="POST" action="{{ route('announcements.destroy', $announcement->id) }}" onsubmit="return confirm('Delete this announcement?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item small text-danger">
                                                                <i class="bi bi-trash me-2"></i> Delete
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Title & Body -->
                                    <h5 class="fw-bold text-dark mb-2">
                                        <a href="{{ route('announcements.show', $announcement->id) }}" class="text-dark text-decoration-none">
                                            {{ $announcement->title }}
                                        </a>
                                    </h5>
                                    <p class="text-secondary small mb-3">
                                        {{ Str::limit(strip_tags($announcement->content), 180) }}
                                    </p>

                                    <!-- Due Date / Attachment badges -->
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        @if($announcement->due_date)
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-clock-fill"></i> Due: {{ $announcement->due_date->format('M d, Y - g:i A') }}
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

                                    <!-- Footer / Stats -->
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top small text-muted">
                                        <div class="d-flex gap-3">
                                            <span><i class="bi bi-chat-left-text me-1"></i> {{ $announcement->comments_count }} comments</span>
                                            @if(Auth::user()->isTeacher())
                                                <span><i class="bi bi-eye text-primary me-1"></i> {{ $announcement->reads_count }} read</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('announcements.show', $announcement->id) }}" class="btn btn-sm btn-link text-primary text-decoration-none fw-semibold p-0">
                                            View Details &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-3">
                            {{ $announcements->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>

                <!-- Right Column: Class Summary & Details -->
                <div class="col-lg-4">
                    <div class="card card-custom p-4 mb-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-info-circle text-primary me-2"></i> About this Classroom
                        </h6>
                        <div class="mb-2">
                            <span class="text-muted small d-block">Subject:</span>
                            <span class="fw-semibold text-dark small">{{ $classroom->subject }}</span>
                        </div>
                        @if($classroom->section)
                            <div class="mb-2">
                                <span class="text-muted small d-block">Section:</span>
                                <span class="fw-semibold text-dark small">{{ $classroom->section }}</span>
                            </div>
                        @endif
                        <div class="mb-3">
                            <span class="text-muted small d-block">Teacher / Instructor:</span>
                            <span class="fw-semibold text-dark small">{{ $classroom->teacher->name }}</span>
                            <span class="text-muted small d-block" style="font-size: 0.75rem;">{{ $classroom->teacher->email }}</span>
                        </div>
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted small d-block" style="font-size: 0.7rem;">ENROLLED STUDENTS</span>
                                    <span class="fs-5 fw-bold text-dark">{{ $classroom->students->count() }}</span>
                                </div>
                                <i class="bi bi-people fs-3 text-secondary opacity-50"></i>
                            </div>
                        </div>

                        @if(Auth::user()->isStudent())
                            <div class="mt-3 pt-3 border-top">
                                <form method="POST" action="{{ route('classrooms.leave', $classroom->id) }}" onsubmit="return confirm('Are you sure you want to leave this classroom?');">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                                        <i class="bi bi-box-arrow-left me-1"></i> Leave Classroom
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Roster Tab Pane -->
        <div class="tab-pane fade" id="roster-pane" role="tabpanel">
            <div class="card card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark">Class Roster ({{ $classroom->students->count() }} Enrolled)</h5>
                    @if(Auth::user()->isTeacher() && $classroom->teacher_id === Auth::id())
                        <a href="{{ route('classrooms.students', $classroom->id) }}" class="btn btn-sm btn-outline-primary">
                            Full Roster Page
                        </a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Student Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Joined Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classroom->students as $student)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                            </div>
                                            <span class="fw-semibold text-dark">{{ $student->name }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted small">{{ $student->email }}</td>
                                    <td class="text-muted small">{{ $student->pivot->joined_at ? \Carbon\Carbon::parse($student->pivot->joined_at)->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">
                                        No students have joined this classroom yet. Share class code <strong>{{ $classroom->code }}</strong> with students.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyClassCode(code) {
        navigator.clipboard.writeText(code).then(() => {
            const btn = document.getElementById('copyCodeBtn');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
            setTimeout(() => {
                btn.innerHTML = originalHTML;
            }, 2000);
        });
    }
</script>
@endpush
