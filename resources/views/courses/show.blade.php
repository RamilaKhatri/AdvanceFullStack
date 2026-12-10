@extends('layouts.app')

@section('title', 'Course Details')
@section('page_heading', 'Course Details')

@section('content')
    <div class="page-header">
        <div>
            <h1>Course Details</h1>
            <p>Complete overview of this course, including pricing, duration, and availability.</p>
        </div>
        <div class="header-actions">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                    Edit Course
                </a>
            @endcan
            <a href="{{ route('courses.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Courses
            </a>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-hero">
            <x-initial-avatar :name="$course->name" class="detail-avatar" />
            <div>
                <h2>{{ $course->name }}</h2>
                <p>{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }} course</p>
            </div>
            <span class="badge {{ $course->is_active ? 'badge-active' : 'badge-inactive' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="detail-body">
            <div class="detail-grid">
                <div class="detail-item full">
                    <small>Description</small>
                    @if($course->description)
                        <strong style="font-weight: 500; line-height: 1.7;">{{ $course->description }}</strong>
                    @else
                        <span class="empty">No description has been added for this course.</span>
                    @endif
                </div>

                <div class="detail-item">
                    <small>Duration</small>
                    <strong>{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</strong>
                </div>

                <div class="detail-item">
                    <small>Fee</small>
                    <strong>{{ number_format($course->fee, 2) }}</strong>
                </div>

                <div class="detail-item">
                    <small>Difficulty</small>
                    <span class="badge badge-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span>
                </div>

                <div class="detail-item">
                    <small>Status</small>
                    <span class="badge {{ $course->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <div class="detail-item">
                    <small>Course ID</small>
                    <strong>#{{ $course->id }}</strong>
                </div>

                <div class="detail-item">
                    <small>Record Created</small>
                    <strong>{{ $course->created_at?->format('F d, Y') ?? 'Unknown' }}</strong>
                </div>
            </div>
        </div>

        <div class="detail-actions">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                    Edit Course
                </a>
            @endcan
            <a href="{{ route('courses.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Courses
            </a>
        </div>
    </div>
@endsection
