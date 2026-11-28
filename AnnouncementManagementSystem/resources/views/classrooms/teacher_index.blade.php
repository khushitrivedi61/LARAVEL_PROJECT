@extends('layouts.app')

@section('title', 'My Classrooms')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">My Classrooms</h3>
            <p class="text-muted small mb-0">Manage your active classes, generate joining codes, and monitor student rosters.</p>
        </div>
        <div>
            <a href="{{ route('classrooms.create') }}" class="btn btn-brand rounded-3 px-3 shadow-sm">
                <i class="bi bi-building-add me-1"></i> Create Classroom
            </a>
        </div>
    </div>

    <!-- Classroom Cards Grid -->
    @if($classrooms->isEmpty())
        <div class="card card-custom p-5 text-center">
            <div class="py-4">
                <div class="d-inline-flex p-3 rounded-circle bg-primary-subtle text-primary mb-3">
                    <i class="bi bi-easel2 fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark">No classrooms created yet</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 450px;">
                    Create a classroom to organize your curriculum, post announcements, share lecture notes, and invite students using unique class codes.
                </p>
                <a href="{{ route('classrooms.create') }}" class="btn btn-brand px-4 py-2">
                    <i class="bi bi-plus-lg me-1"></i> Create Your First Classroom
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($classrooms as $classroom)
                <div class="col-md-6 col-xl-4">
                    <div class="card card-custom card-hover h-100 overflow-hidden d-flex flex-column">
                        <!-- Card Banner -->
                        <div class="p-4 text-white position-relative" style="background: linear-gradient(135deg, {{ $classroom->theme_color }}, #1e293b); min-height: 120px;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-1 text-white">{{ $classroom->name }}</h5>
                                    <div class="small opacity-75">{{ $classroom->subject }} {{ $classroom->section ? '• Sec ' . $classroom->section : '' }}</div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light bg-white bg-opacity-25 text-white border-0 rounded-circle" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                        <li>
                                            <a class="dropdown-item small" href="{{ route('classrooms.edit', $classroom->id) }}">
                                                <i class="bi bi-pencil me-2 text-primary"></i> Edit Classroom
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item small" href="{{ route('classrooms.students', $classroom->id) }}">
                                                <i class="bi bi-people me-2 text-success"></i> View Roster ({{ $classroom->students_count }})
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button type="button" class="dropdown-item small text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal-{{ $classroom->id }}">
                                                <i class="bi bi-trash me-2"></i> Delete Classroom
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-3 flex-grow-1 d-flex flex-column justify-content-between">
                            <p class="text-muted small mb-3">
                                {{ Str::limit($classroom->description ?? 'No classroom description provided.', 90) }}
                            </p>

                            <!-- Classroom Code & Copy -->
                            <div class="bg-light p-2 rounded-3 border d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <span class="text-muted" style="font-size: 0.72rem;">Class Code:</span>
                                    <span class="fw-bold text-dark font-monospace ms-1">{{ $classroom->code }}</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="copyCode('{{ $classroom->code }}', this)" title="Copy Code">
                                    <i class="bi bi-clipboard me-1"></i> Copy
                                </button>
                            </div>

                            <!-- Footer Stats & Link -->
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <div class="small text-muted d-flex gap-3">
                                    <span><i class="bi bi-people me-1"></i> {{ $classroom->students_count }}</span>
                                    <span><i class="bi bi-megaphone me-1"></i> {{ $classroom->announcements_count }}</span>
                                </div>
                                <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Enter Class
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal-{{ $classroom->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-bottom">
                                <h5 class="modal-title fw-bold text-danger">Delete Classroom</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <p class="mb-2">Are you sure you want to delete <strong>{{ $classroom->name }}</strong>?</p>
                                <div class="alert alert-warning small mb-0">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> This will permanently delete all announcements, attachments, student enrollments, and comments in this classroom. This action cannot be undone.
                                </div>
                            </div>
                            <div class="modal-footer border-top bg-light-subtle">
                                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                                <form method="POST" action="{{ route('classrooms.destroy', $classroom->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger rounded-3 px-3">Yes, Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $classrooms->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function copyCode(code, btn) {
        navigator.clipboard.writeText(code).then(() => {
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 text-success me-1"></i> Copied!';
            btn.classList.add('btn-success', 'text-white');
            btn.classList.remove('btn-outline-secondary');
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('btn-success', 'text-white');
                btn.classList.add('btn-outline-secondary');
            }, 2000);
        });
    }
</script>
@endpush
