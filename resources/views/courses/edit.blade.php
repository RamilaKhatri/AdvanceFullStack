@extends('layouts.app')

@section('title', 'Edit Course')
@section('page_heading', 'Edit Course')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Course</h1>
            <p>Update the details and availability of {{ $course->name }}.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('courses.show', $course) }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                View Course
            </a>
            <a href="{{ route('courses.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Courses
            </a>
        </div>
    </div>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h3>Course Information</h3>
            <p>Fields marked with <span style="color: var(--danger);">*</span> are required.</p>

            <div class="form-grid">
                <div class="form-group full">
                    <label for="name">Course Name <span>*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $course->name) }}" placeholder="e.g. Advanced Web Development" required autofocus>
                    @error('name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" placeholder="Summarise what students will learn in this course...">{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                    <span class="form-help">Optional. Maximum 1000 characters.</span>
                </div>

                <div class="form-group">
                    <label for="duration">Duration (Weeks) <span>*</span></label>
                    <input type="number" id="duration" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $course->duration) }}" placeholder="e.g. 12" min="1" required>
                    @error('duration')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fee">Fee <span>*</span></label>
                    <input type="number" id="fee" name="fee" class="form-control @error('fee') is-invalid @enderror" value="{{ old('fee', $course->fee) }}" placeholder="e.g. 250.00" min="0" step="0.01" required>
                    @error('fee')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="difficulty">Difficulty <span>*</span></label>
                    <select id="difficulty" name="difficulty" class="form-control @error('difficulty') is-invalid @enderror" required>
                        @foreach(['Easy', 'Medium', 'Hard'] as $level)
                            <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('difficulty')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="is_active">Status <span>*</span></label>
                    <select id="is_active" name="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                        <option value="1" {{ old('is_active', $course->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', $course->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('is_active')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                Update Course
            </button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>

    <div class="danger-zone">
        <div>
            <h3>Delete Course</h3>
            <p>This action permanently removes {{ $course->name }} from the catalogue and cannot be undone.</p>
        </div>
        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this course?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                Delete Course
            </button>
        </form>
    </div>
@endsection
