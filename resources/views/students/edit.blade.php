@extends('layouts.app')

@section('title', 'Edit Student')
@section('page_heading', 'Edit Student')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Student</h1>
            <p>Update the record for {{ $student->name }}. Changes are saved immediately.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('students.show', $student) }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                View Student
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Students
            </a>
        </div>
    </div>

    <form action="{{ route('students.update', $student) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h3>Student Information</h3>
            <p>Fields marked with <span style="color: var(--danger);">*</span> are required.</p>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Full Name <span>*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $student->name) }}" placeholder="e.g. Jane Doe" required autofocus>
                    @error('name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span>*</span></label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $student->email) }}" placeholder="e.g. jane@example.com" required>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number <span>*</span></label>
                    <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $student->phone) }}" placeholder="e.g. +234 800 000 0000" required>
                    @error('phone')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_birth">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $student->date_of_birth ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}" max="{{ date('Y-m-d') }}">
                    @error('date_of_birth')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="House number, street, city, state...">{{ old('address', $student->address) }}</textarea>
                    @error('address')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                    <span class="form-help">Optional. Maximum 500 characters.</span>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                Update Student
            </button>
            <a href="{{ route('students.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>

    <div class="danger-zone">
        <div>
            <h3>Delete Student</h3>
            <p>This action permanently removes {{ $student->name }} from the system and cannot be undone.</p>
        </div>
        <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this student?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                Delete Student
            </button>
        </form>
    </div>
@endsection
