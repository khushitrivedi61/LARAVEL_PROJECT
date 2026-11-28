@extends('layouts.app')

@section('title', 'Joined Classrooms')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">My Joined Classrooms</h3>
            <p class="text-muted small mb-0">Browse through all the classrooms you are currently enrolled in.</p>
        </div>
        <div>
            <a href="{{ route('classrooms.joinForm') }}" class="btn btn-success rounded-3 px-3 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Join with Code
            </a>
        </div>
    </div>

    <!-- Classrooms Grid -->
    @if($classrooms->isEmpty())
        <div class="card card-custom p-5 text-center">
            <div class="py-4">
                <div class="d-inline-flex p-3 rounded-circle bg-success-subtle text-success mb-3">
                    <i class="bi bi-journal-x fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark">No classrooms joined yet</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 450px;">
                    Get a 7-character classroom code from your teacher and join the class to receive announcements, deadline notifications, and course documents.
                </p>
                <a href="{{ route('classrooms.joinForm') }}" class="btn btn-success px-4 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Enter Classroom Code
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($classrooms as $classroom)
                <div class="col-md-6 col-xl-4">
                    <div class="card card-custom card-hover h-100 overflow-hidden d-flex flex-column">
                        <!-- Banner -->
                        <div class="p-4 text-white position-relative" style="background: linear-gradient(135deg, {{ $classroom->theme_color }}, #0f172a); min-height: 120px;">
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
                                            <button type="button" class="dropdown-item small text-danger" data-bs-toggle="modal" data-bs-target="#leaveModal-{{ $classroom->id }}">
                                                <i class="bi bi-box-arrow-left me-2"></i> Leave Classroom
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="p-3 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="avatar-circle" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                        {{ strtoupper(substr($classroom->teacher->name, 0, 1)) }}
                                    </div>
                                    <span class="small fw-semibold text-secondary">{{ $classroom->teacher->name }}</span>
                                </div>
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($classroom->description ?? 'No classroom description provided.', 85) }}
                                </p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="small text-muted"><i class="bi bi-megaphone me-1"></i> {{ $classroom->announcements_count }} Announcements</span>
                                <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                    View Class
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leave Classroom Confirmation Modal -->
                <div class="modal fade" id="leaveModal-{{ $classroom->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-bottom">
                                <h5 class="modal-title fw-bold text-dark">Leave Classroom</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <p class="mb-2">Are you sure you want to leave <strong>{{ $classroom->name }}</strong>?</p>
                                <p class="text-muted small mb-0">You will no longer receive announcements or deadline updates for this classroom unless you rejoin with the classroom code.</p>
                            </div>
                            <div class="modal-footer border-top bg-light-subtle">
                                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                                <form method="POST" action="{{ route('classrooms.leave', $classroom->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-danger rounded-3 px-3">Leave Class</button>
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
