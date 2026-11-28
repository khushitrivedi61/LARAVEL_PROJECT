@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card auth-card p-4 p-sm-5">
            <!-- Brand Logo -->
            <div class="text-center mb-4">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <div class="brand-badge mx-auto mb-3">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                </a>
                <h3 class="fw-bold text-dark mb-1">Welcome back</h3>
                <p class="text-muted small mb-0">Sign in to your Announcements classroom dashboard</p>
            </div>

            @include('partials.alerts')

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-secondary">Email address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@example.com">
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="form-label small fw-semibold text-secondary mb-0">Password</label>
                    </div>
                    <div class="input-group mt-1">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" class="form-control border-start-0 @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">
                            Remember me on this device
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2 fs-6 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                </button>
            </form>

            <!-- Quick Demo Fill Pills -->
            <div class="p-3 bg-light rounded-3 border mb-3">
                <div class="text-muted small fw-bold mb-2 text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.05em;">Demo One-Click Autofill:</div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary w-50" onclick="fillCredentials('teacher@announcements.com', 'password123')">
                        <i class="bi bi-person-workspace me-1"></i> Teacher Demo
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success w-50" onclick="fillCredentials('student@announcements.com', 'password123')">
                        <i class="bi bi-mortarboard me-1"></i> Student Demo
                    </button>
                </div>
            </div>

            <!-- Footer Link -->
            <div class="text-center pt-2">
                <span class="text-muted small">Don't have an account?</span>
                <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold small ms-1">Create one here</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillCredentials(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
