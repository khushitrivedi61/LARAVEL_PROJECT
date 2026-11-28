@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7 col-xl-6">
        <div class="card auth-card p-4 p-sm-5">
            <!-- Brand Logo -->
            <div class="text-center mb-4">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <div class="brand-badge mx-auto mb-3">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                </a>
                <h3 class="fw-bold text-dark mb-1">Create an Account</h3>
                <p class="text-muted small mb-0">Join Announcements to manage or participate in classrooms</p>
            </div>

            @include('partials.alerts')

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Role Selector Cards -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary d-block mb-2">Select your role <span class="text-danger">*</span></label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="role" id="role-teacher" value="teacher" autocomplete="off" {{ old('role', 'teacher') === 'teacher' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary w-100 p-3 rounded-3 text-start d-flex flex-column h-100" for="role-teacher">
                                <i class="bi bi-person-workspace fs-4 mb-1"></i>
                                <span class="fw-bold">Teacher</span>
                                <span class="text-muted small" style="font-size: 0.72rem;">Create classrooms & post announcements</span>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="role" id="role-student" value="student" autocomplete="off" {{ old('role') === 'student' ? 'checked' : '' }}>
                            <label class="btn btn-outline-success w-100 p-3 rounded-3 text-start d-flex flex-column h-100" for="role-student">
                                <i class="bi bi-mortarboard fs-4 mb-1"></i>
                                <span class="fw-bold">Student</span>
                                <span class="text-muted small" style="font-size: 0.72rem;">Join with codes & view announcements</span>
                            </label>
                        </div>
                    </div>
                    @error('role')
                        <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-secondary">Full Name <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control border-start-0 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="e.g. Prof. John Doe or Jane Smith">
                    </div>
                    @error('name')
                        <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-secondary">Email Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-sm-6">
                        <label for="password" class="form-label small fw-semibold text-secondary">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" class="form-control border-start-0 @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters">
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shield-check"></i></span>
                            <input type="password" class="form-control border-start-0" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter password">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2 fs-6 mb-3">
                    <i class="bi bi-person-check me-1"></i> Complete Registration
                </button>
            </form>

            <!-- Footer Link -->
            <div class="text-center pt-2">
                <span class="text-muted small">Already have an account?</span>
                <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold small ms-1">Sign in here</a>
            </div>
        </div>
    </div>
</div>
@endsection
