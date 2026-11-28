@extends('layouts.app')

@section('title', 'Enrolled Students - ' . $classroom->name)

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-sm btn-light border py-1 px-2 rounded-circle">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h3 class="fw-bold text-dark mb-0">Enrolled Students</h3>
            </div>
            <p class="text-muted small mb-0">{{ $classroom->name }} ({{ $classroom->subject }}) • Total: {{ $students->total() }} students</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-light text-secondary border px-3 py-2 fs-6">Class Code: <strong class="text-dark">{{ $classroom->code }}</strong></span>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">#</th>
                            <th scope="col">Student</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Enrolled Date</th>
                            <th scope="col" class="text-end pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                            <tr>
                                <td class="ps-4 text-muted small">{{ $students->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-circle" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold text-dark">{{ $student->name }}</span>
                                    </div>
                                </td>
                                <td class="text-secondary small">{{ $student->email }}</td>
                                <td class="text-muted small">{{ \Carbon\Carbon::parse($student->pivot->joined_at)->format('M d, Y h:i A') }}</td>
                                <td class="text-end pe-4">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Enrolled</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted small">
                                    <i class="bi bi-people fs-1 text-muted opacity-50 d-block mb-2"></i>
                                    No students are enrolled in this classroom yet. Share the code <strong>{{ $classroom->code }}</strong> with students.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($students->hasPages())
            <div class="card-footer bg-white border-top p-3">
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
