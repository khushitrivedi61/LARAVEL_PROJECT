@extends('layouts.app')

@section('title', 'Join Classroom')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card card-custom p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex p-3 rounded-circle bg-success-subtle text-success mb-3">
                    <i class="bi bi-box-arrow-in-right fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Join a Classroom</h4>
                <p class="text-muted small mb-0">Enter the 7-character code provided by your teacher to enroll instantly.</p>
            </div>

            <form method="POST" action="{{ route('classrooms.join') }}">
                @csrf

                <div class="mb-4">
                    <label for="code" class="form-label small fw-semibold text-secondary">Classroom Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-lg text-center font-monospace fw-bold tracking-wider text-uppercase @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" required maxlength="10" placeholder="e.g. 7X9K2P1" autofocus>
                    @error('code')
                        <div class="invalid-feedback text-center mt-2">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-center mt-2">
                        Class codes look like <strong>ABC1234</strong> with no spaces.
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 fs-6 rounded-3 shadow-sm mb-3">
                    <i class="bi bi-check2-circle me-1"></i> Join Classroom
                </button>

                <div class="text-center">
                    <a href="{{ route('classrooms.index') }}" class="text-muted small text-decoration-none">Cancel and return</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
