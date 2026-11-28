@extends('layouts.app')

@section('title', 'Edit Announcement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card card-custom p-4 p-md-5">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Edit Announcement</h4>
                    <p class="text-muted small mb-0">Update the details, attachments, or schedule for this post.</p>
                </div>
                <div class="p-2 bg-primary-subtle text-primary rounded-3">
                    <i class="bi bi-pencil-square fs-4"></i>
                </div>
            </div>

            <form method="POST" action="{{ route('announcements.update', $announcement->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="classroom_id" class="form-label small fw-semibold text-secondary">Classroom <span class="text-danger">*</span></label>
                        <select name="classroom_id" id="classroom_id" class="form-select @error('classroom_id') is-invalid @enderror" required>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}" {{ old('classroom_id', $announcement->classroom_id) == $cls->id ? 'selected' : '' }}>
                                    {{ $cls->name }} ({{ $cls->subject }})
                                </option>
                            @endforeach
                        </select>
                        @error('classroom_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="category_id" class="form-label small fw-semibold text-secondary">Category</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $announcement->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label small fw-semibold text-secondary">Announcement Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $announcement->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label small fw-semibold text-secondary">Content <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6" required>{{ old('content', $announcement->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="publication_date" class="form-label small fw-semibold text-secondary">Publication Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('publication_date') is-invalid @enderror" id="publication_date" name="publication_date" value="{{ old('publication_date', $announcement->publication_date->format('Y-m-d')) }}" required>
                        @error('publication_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="due_date" class="form-label small fw-semibold text-secondary">Due Date & Time (Optional)</label>
                        <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', $announcement->due_date ? $announcement->due_date->format('Y-m-d\TH:i') : '') }}">
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Existing Attachments -->
                @if($announcement->attachments->count() > 0)
                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <label class="form-label small fw-semibold text-secondary d-block mb-2">Current Attachment</label>
                        @foreach($announcement->attachments as $att)
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi {{ $att->icon_class }} fs-4"></i>
                                    <div>
                                        <span class="small fw-semibold text-dark">{{ $att->file_name }}</span>
                                        <span class="text-muted small">({{ $att->formatted_size }})</span>
                                    </div>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_attachment" id="remove_attachment" value="1">
                                    <label class="form-check-label text-danger small fw-semibold" for="remove_attachment">
                                        Remove file
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Replace or Add Attachment -->
                <div class="mb-4">
                    <label for="attachment" class="form-label small fw-semibold text-secondary">
                        {{ $announcement->attachments->count() > 0 ? 'Replace Attachment (Optional)' : 'Attach Document (Optional)' }}
                    </label>
                    <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <div class="form-text small">Uploading a new file will replace any current attachment. (PDF, DOCX, Images, max 10MB).</div>
                    @error('attachment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pinned Option -->
                <div class="mb-4 p-3 bg-light rounded-3 border">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned" value="1" {{ old('is_pinned', $announcement->is_pinned) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold text-dark small" for="is_pinned">
                            <i class="bi bi-pin-angle-fill text-warning me-1"></i> Pin this announcement to the top
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('announcements.show', $announcement->id) }}" class="btn btn-light rounded-3 px-3">Cancel</a>
                    <button type="submit" class="btn btn-brand rounded-3 px-4 shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Update Announcement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
