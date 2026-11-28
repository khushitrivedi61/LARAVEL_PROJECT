@extends('layouts.app')

@section('title', 'Edit Classroom')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="card card-custom p-4 p-md-5">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Edit Classroom</h4>
                    <p class="text-muted small mb-0">Update information for <strong>{{ $classroom->name }}</strong> (Code: {{ $classroom->code }}).</p>
                </div>
                <div class="p-2 bg-primary-subtle text-primary rounded-3">
                    <i class="bi bi-pencil-square fs-4"></i>
                </div>
            </div>

            <form method="POST" action="{{ route('classrooms.update', $classroom->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-secondary">Classroom Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $classroom->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="subject" class="form-label small fw-semibold text-secondary">Subject / Course Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject', $classroom->subject) }}" required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-5">
                        <label for="section" class="form-label small fw-semibold text-secondary">Section / Semester</label>
                        <input type="text" class="form-control @error('section') is-invalid @enderror" id="section" name="section" value="{{ old('section', $classroom->section) }}">
                        @error('section')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label small fw-semibold text-secondary">Description / Syllabus</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $classroom->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary d-block mb-2">Theme Color</label>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($colors as $color)
                            <label class="theme-color-option" style="cursor: pointer;">
                                <input type="radio" name="theme_color" value="{{ $color }}" class="d-none color-radio" {{ old('theme_color', $classroom->theme_color) === $color ? 'checked' : '' }}>
                                <span class="d-inline-block rounded-circle color-pill" style="width: 32px; height: 32px; background-color: {{ $color }}; border: 3px solid transparent; transition: all 0.2s;"></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-light rounded-3 px-3">Cancel</a>
                    <button type="submit" class="btn btn-brand rounded-3 px-4 shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.color-radio').forEach(radio => {
        function updateBorders() {
            document.querySelectorAll('.color-pill').forEach(pill => pill.style.borderColor = 'transparent');
            if (radio.checked) {
                radio.nextElementSibling.style.borderColor = '#0f172a';
            }
        }
        radio.addEventListener('change', updateBorders);
        if (radio.checked) updateBorders();
    });
</script>
@endpush
