@extends('layouts.app')

@section('title', 'Student Details')
@section('page_heading', 'Student Details')

@section('content')
    <div class="page-header">
        <div>
            <h1>Student Details</h1>
            <p>Full profile and contact information for this student.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Students
            </a>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-hero">
            <x-initial-avatar :name="$student->name" class="detail-avatar" />
            <div>
                <h2>{{ $student->name }}</h2>
                <p>{{ $student->email }}</p>
            </div>
            <span class="badge badge-active">Student</span>
        </div>

        <div class="detail-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <small>Full Name</small>
                    <strong>{{ $student->name }}</strong>
                </div>

                <div class="detail-item">
                    <small>Email Address</small>
                    <strong>{{ $student->email }}</strong>
                </div>

                <div class="detail-item">
                    <small>Phone Number</small>
                    <strong>{{ $student->phone }}</strong>
                </div>

                <div class="detail-item">
                    <small>Date of Birth</small>
                    @if($student->date_of_birth)
                        <strong>{{ $student->date_of_birth->format('F d, Y') }}</strong>
                    @else
                        <span class="empty">Not provided</span>
                    @endif
                </div>

                <div class="detail-item">
                    <small>Age</small>
                    @if($student->age !== null)
                        <strong>{{ $student->age }} {{ \Illuminate\Support\Str::plural('year', $student->age) }}</strong>
                    @else
                        <span class="empty">Not available</span>
                    @endif
                </div>

                <div class="detail-item full">
                    <small>Address</small>
                    @if($student->address)
                        <strong>{{ $student->address }}</strong>
                    @else
                        <span class="empty">No address on record</span>
                    @endif
                </div>

                <div class="detail-item">
                    <small>Student ID</small>
                    <strong>#{{ $student->id }}</strong>
                </div>

                <div class="detail-item">
                    <small>Record Created</small>
                    <strong>{{ $student->created_at?->format('F d, Y') ?? 'Unknown' }}</strong>
                </div>
            </div>
        </div>

        <div class="detail-actions">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Students
            </a>
        </div>
    </div>
@endsection
