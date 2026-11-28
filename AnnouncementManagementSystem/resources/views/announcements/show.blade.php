@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
<div class="container-fluid p-0">
    <!-- Breadcrumb & Back -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('classrooms.show', $announcement->classroom_id) }}" class="btn btn-sm btn-light border py-1 px-2 rounded-circle">
                <i class="bi bi-arrow-left"></i>
            </a>
            <span class="text-muted small">
                <a href="{{ route('classrooms.show', $announcement->classroom_id) }}" class="text-decoration-none text-muted">{{ $announcement->classroom->name }}</a>
                / Announcement Details
            </span>
        </div>

        <!-- Teacher Actions Toolbar -->
        @if($isTeacher)
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('announcements.pin', $announcement->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $announcement->is_pinned ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} rounded-3">
                        <i class="bi {{ $announcement->is_pinned ? 'bi-pin-angle' : 'bi-pin-angle-fill' }} me-1"></i>
                        {{ $announcement->is_pinned ? 'Unpin' : 'Pin Post' }}
                    </button>
                </form>

                <!-- Move Announcement Button (Modal Trigger) -->
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3" data-bs-toggle="modal" data-bs-target="#moveModal">
                    <i class="bi bi-arrows-move me-1"></i> Move
                </button>

                <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-sm btn-outline-primary rounded-3">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>

                <button type="button" class="btn btn-sm btn-outline-danger rounded-3" data-bs-toggle="modal" data-bs-target="#deletePostModal">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </div>
        @endif
    </div>

    <div class="row g-4">
        <!-- Main Column: Announcement & Comments -->
        <div class="col-lg-8">
            <div class="card card-custom p-4 p-md-5 mb-4 {{ $announcement->is_pinned ? 'announcement-card pinned' : '' }}">
                <!-- Meta Row -->
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @if($announcement->is_pinned)
                            <span class="badge bg-warning text-dark"><i class="bi bi-pin-angle-fill me-1"></i> Pinned Announcement</span>
                        @endif
                        <span class="badge" style="background-color: {{ $announcement->category?->color ?? '#d97706' }}; color: #fff;">
                            {{ $announcement->category?->name ?? 'General' }}
                        </span>
                        <span class="badge bg-light text-secondary border">
                            <i class="bi bi-easel2 me-1"></i> {{ $announcement->classroom->name }}
                        </span>
                    </div>
                    <span class="text-muted small">
                        <i class="bi bi-calendar3 me-1"></i> Published: {{ $announcement->publication_date->format('F d, Y') }}
                    </span>
                </div>

                <!-- Title -->
                <h3 class="fw-bold text-dark mb-3">{{ $announcement->title }}</h3>

                <!-- Author Header -->
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom">
                    <div class="avatar-circle">
                        {{ strtoupper(substr($announcement->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold text-dark small">{{ $announcement->user->name }}</div>
                        <div class="text-muted small" style="font-size: 0.72rem;">Instructor • {{ $announcement->created_at->diffForHumans() }}</div>
                    </div>
                </div>

                <!-- Announcement Body -->
                <div class="announcement-content text-dark mb-4" style="line-height: 1.7; font-size: 1rem; white-space: pre-line;">
                    {{ $announcement->content }}
                </div>

                <!-- Due Date Box (if set) -->
                @if($announcement->due_date)
                    @php
                        $dueStatus = $announcement->due_status;
                        $statusClass = match($dueStatus) {
                            'overdue' => 'border-danger bg-danger-subtle text-danger',
                            'approaching' => 'border-warning bg-warning-subtle text-warning-emphasis',
                            default => 'border-primary bg-primary-subtle text-primary'
                        };
                    @endphp
                    <div class="p-3 mb-4 rounded-3 border {{ $statusClass }} d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history fs-4"></i>
                            <div>
                                <span class="fw-bold d-block small text-uppercase">Deadline / Due Date</span>
                                <span class="fw-semibold">{{ $announcement->due_date->format('l, F d, Y - g:i A') }}</span>
                            </div>
                        </div>
                        <span class="badge {{ $dueStatus === 'overdue' ? 'bg-danger text-white' : ($dueStatus === 'approaching' ? 'bg-warning text-dark' : 'bg-primary text-white') }} px-3 py-2 text-capitalize">
                            {{ $dueStatus }}
                        </span>
                    </div>
                @endif

                <!-- Attachments Section -->
                @if($announcement->attachments->count() > 0)
                    <div class="mb-4">
                        <h6 class="fw-bold text-secondary small text-uppercase mb-2">Attachments ({{ $announcement->attachments->count() }})</h6>
                        <div class="row g-2">
                            @foreach($announcement->attachments as $attachment)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2 text-truncate me-2">
                                            <i class="bi {{ $attachment->icon_class }} fs-3"></i>
                                            <div class="overflow-hidden">
                                                <div class="fw-semibold small text-truncate text-dark">{{ $attachment->file_name }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">{{ $attachment->formatted_size }}</div>
                                            </div>
                                        </div>
                                        <a href="{{ route('attachments.download', $attachment->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 text-nowrap">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Comments & Discussion Section -->
            <div class="card card-custom p-4 p-md-5" id="comments-section">
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-chat-dots text-primary me-2"></i> Class Discussion ({{ $announcement->allComments()->count() }})
                    </h5>
                </div>

                <!-- Add Comment Form -->
                <form method="POST" action="{{ route('comments.store', $announcement->id) }}" class="mb-4">
                    @csrf
                    <div class="d-flex align-items-start gap-2">
                        <div class="avatar-circle mt-1" style="width: 36px; height: 36px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <textarea name="comment" class="form-control rounded-3 @error('comment') is-invalid @enderror" rows="2" placeholder="Write a comment or ask a question to the instructor..." required></textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="d-flex justify-content-end mt-2">
                                <button type="submit" class="btn btn-brand btn-sm px-3 rounded-pill shadow-sm">
                                    <i class="bi bi-send me-1"></i> Post Comment
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Comments Thread List -->
                <div class="comments-thread">
                    @forelse($announcement->comments as $comment)
                        <div class="p-3 mb-3 rounded-3 bg-light border" id="comment-{{ $comment->id }}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-bold small text-dark">{{ $comment->user->name }}</span>
                                        <span class="badge {{ $comment->user->isTeacher() ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-success-subtle text-success border border-success-subtle' }} ms-1" style="font-size: 0.65rem;">
                                            {{ ucfirst($comment->user->role) }}
                                        </span>
                                        <span class="text-muted small ms-2" style="font-size: 0.72rem;">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <!-- Comment Options (Delete / Edit) -->
                                @if(Auth::id() === $comment->user_id || $isTeacher)
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border-0 py-0 px-1 text-muted" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                            @if(Auth::id() === $comment->user_id)
                                                <li>
                                                    <button type="button" class="dropdown-item small" onclick="toggleEditComment({{ $comment->id }})">
                                                        <i class="bi bi-pencil me-2 text-primary"></i> Edit
                                                    </button>
                                                </li>
                                            @endif
                                            <li>
                                                <form method="POST" action="{{ route('comments.destroy', $comment->id) }}" onsubmit="return confirm('Delete this comment?');">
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

                            <!-- Comment Content View -->
                            <div class="comment-text small text-dark mb-2" id="comment-text-{{ $comment->id }}" style="white-space: pre-line;">{{ $comment->comment }}</div>

                            <!-- Edit Form (Hidden by default) -->
                            <div class="d-none mb-2" id="comment-edit-form-{{ $comment->id }}">
                                <form method="POST" action="{{ route('comments.update', $comment->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <textarea name="comment" class="form-control form-control-sm mb-2" rows="2" required>{{ $comment->comment }}</textarea>
                                    <div class="d-flex gap-2 justify-content-end">
                                        <button type="button" class="btn btn-sm btn-light" onclick="toggleEditComment({{ $comment->id }})">Cancel</button>
                                        <button type="submit" class="btn btn-sm btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Reply Button & Form -->
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-link text-primary text-decoration-none p-0 small fw-semibold" onclick="toggleReplyForm({{ $comment->id }})">
                                    <i class="bi bi-reply-fill"></i> Reply
                                </button>
                            </div>

                            <!-- Hidden Reply Input Box -->
                            <div class="d-none mt-2 ps-3 border-start border-2 border-primary" id="reply-form-{{ $comment->id }}">
                                <form method="POST" action="{{ route('comments.store', $announcement->id) }}">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                    <div class="d-flex gap-2">
                                        <input type="text" name="comment" class="form-control form-control-sm" placeholder="Write a reply..." required>
                                        <button type="submit" class="btn btn-sm btn-brand text-nowrap">Reply</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Nested Replies -->
                            @if($comment->replies->count() > 0)
                                <div class="mt-3 ps-3 border-start border-2 border-primary-subtle d-flex flex-column gap-2">
                                    @foreach($comment->replies as $reply)
                                        <div class="p-2 bg-white rounded-2 border" id="comment-{{ $reply->id }}">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar-circle" style="width: 24px; height: 24px; font-size: 0.7rem;">
                                                        {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <span class="fw-bold text-dark" style="font-size: 0.8rem;">{{ $reply->user->name }}</span>
                                                        <span class="badge {{ $reply->user->isTeacher() ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }}" style="font-size: 0.6rem;">
                                                            {{ ucfirst($reply->user->role) }}
                                                        </span>
                                                        <span class="text-muted" style="font-size: 0.7rem;">• {{ $reply->created_at->diffForHumans() }}</span>
                                                    </div>
                                                </div>
                                                @if(Auth::id() === $reply->user_id || $isTeacher)
                                                    <form method="POST" action="{{ route('comments.destroy', $reply->id) }}" onsubmit="return confirm('Delete this reply?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Delete reply">
                                                            <i class="bi bi-x-lg" style="font-size: 0.75rem;"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                            <div class="small text-dark mt-1 ps-4" style="font-size: 0.85rem;">{{ $reply->comment }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-chat-square-text fs-3 opacity-50 d-block mb-1"></i>
                            No comments yet. Be the first to start the discussion!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Read Receipts (Teacher) or Classroom Info (Student) -->
        <div class="col-lg-4">
            @if($isTeacher && $readStats)
                <!-- Read Receipts Analytics Card -->
                <div class="card card-custom p-4 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-eye-fill text-primary me-2"></i> Read Receipts
                        </h6>
                        <span class="badge bg-primary rounded-pill">{{ $readStats['percentage'] }}% Read</span>
                    </div>

                    <!-- Progress Bar -->
                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $readStats['percentage'] }}%" aria-valuenow="{{ $readStats['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    <div class="row g-2 text-center mb-3">
                        <div class="col-4">
                            <div class="p-2 bg-light rounded-3 border">
                                <span class="text-muted d-block" style="font-size: 0.65rem;">TOTAL</span>
                                <span class="fw-bold text-dark fs-6">{{ $readStats['total_students'] }}</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-success-subtle rounded-3 border border-success-subtle">
                                <span class="text-success d-block" style="font-size: 0.65rem;">VIEWED</span>
                                <span class="fw-bold text-success fs-6">{{ $readStats['viewed_count'] }}</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-danger-subtle rounded-3 border border-danger-subtle">
                                <span class="text-danger d-block" style="font-size: 0.65rem;">UNVIEWED</span>
                                <span class="fw-bold text-danger fs-6">{{ $readStats['unviewed_count'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Student Read Status Roster -->
                    <div class="border rounded-3 p-2 overflow-y-auto" style="max-height: 280px;">
                        @forelse($readStats['students'] as $item)
                            <div class="d-flex align-items-center justify-content-between p-2 border-bottom">
                                <div class="d-flex align-items-center gap-2 overflow-hidden me-2">
                                    <div class="avatar-circle" style="width: 26px; height: 26px; font-size: 0.7rem;">
                                        {{ strtoupper(substr($item['student']->name, 0, 1)) }}
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="fw-semibold small text-truncate text-dark">{{ $item['student']->name }}</div>
                                        <div class="text-muted" style="font-size: 0.68rem;">{{ $item['student']->email }}</div>
                                    </div>
                                </div>
                                <div>
                                    @if($item['has_read'])
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" title="{{ $item['read_at']->format('M d, Y h:i A') }}" style="font-size: 0.65rem;">
                                            <i class="bi bi-check-all"></i> Read
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem;">
                                            Unread
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3 text-muted small">No students in classroom</div>
                        @endforelse
                    </div>
                </div>
            @endif

            <!-- Classroom Card -->
            <div class="card card-custom p-4">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="bi bi-easel2 text-primary me-2"></i> Classroom Details
                </h6>
                <div class="mb-2">
                    <span class="text-muted small d-block">Classroom:</span>
                    <a href="{{ route('classrooms.show', $announcement->classroom_id) }}" class="fw-semibold text-primary text-decoration-none">
                        {{ $announcement->classroom->name }}
                    </a>
                </div>
                <div class="mb-2">
                    <span class="text-muted small d-block">Subject:</span>
                    <span class="fw-semibold text-dark small">{{ $announcement->classroom->subject }}</span>
                </div>
                <div class="mb-3">
                    <span class="text-muted small d-block">Instructor:</span>
                    <span class="fw-semibold text-dark small">{{ $announcement->classroom->teacher->name }}</span>
                </div>
                <a href="{{ route('classrooms.show', $announcement->classroom_id) }}" class="btn btn-outline-primary btn-sm w-100 rounded-3">
                    View Classroom Stream &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

@if($isTeacher)
    <!-- Move Classroom Modal -->
    <div class="modal fade" id="moveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark">Move Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('announcements.move', $announcement->id) }}">
                    @csrf
                    <div class="modal-body p-4">
                        <p class="mb-3">Move <strong>"{{ $announcement->title }}"</strong> from <em>{{ $announcement->classroom->name }}</em> to another of your classrooms:</p>
                        @if($teacherClassrooms->isEmpty())
                            <div class="alert alert-info small mb-0">
                                You do not have any other classrooms to move this announcement to.
                            </div>
                        @else
                            <div class="mb-3">
                                <label for="new_classroom_id" class="form-label small fw-semibold text-secondary">Select Destination Classroom</label>
                                <select name="new_classroom_id" id="new_classroom_id" class="form-select" required>
                                    @foreach($teacherClassrooms as $tc)
                                        <option value="{{ $tc->id }}">{{ $tc->name }} ({{ $tc->subject }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer border-top bg-light-subtle">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                        @if(!$teacherClassrooms->isEmpty())
                            <button type="submit" class="btn btn-primary rounded-3 px-3">Confirm Move</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Post Modal -->
    <div class="modal fade" id="deletePostModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-danger">Delete Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2">Are you sure you want to delete this announcement?</p>
                    <p class="text-muted small mb-0">All associated comments, attachments, and read tracking data will be permanently removed.</p>
                </div>
                <div class="modal-footer border-top bg-light-subtle">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('announcements.destroy', $announcement->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-3 px-3">Delete Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    function toggleEditComment(id) {
        const textEl = document.getElementById('comment-text-' + id);
        const formEl = document.getElementById('comment-edit-form-' + id);
        if (formEl.classList.contains('d-none')) {
            formEl.classList.remove('d-none');
            textEl.classList.add('d-none');
        } else {
            formEl.classList.add('d-none');
            textEl.classList.remove('d-none');
        }
    }

    function toggleReplyForm(id) {
        const formEl = document.getElementById('reply-form-' + id);
        if (formEl.classList.contains('d-none')) {
            formEl.classList.remove('d-none');
        } else {
            formEl.classList.add('d-none');
        }
    }
</script>
@endpush
