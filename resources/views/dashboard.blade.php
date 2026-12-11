@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
    <section class="welcome-banner">
        <div class="welcome-copy">
            <span class="welcome-badge">{{ $isAdmin ? 'Administrator' : 'Instructor' }} Workspace</span>
            <h1>Welcome back, {{ auth()->user()->name }}</h1>
            <p>
                @if($isAdmin)
                    You are viewing the institute-wide overview. Manage every course, monitor active offerings, and keep student records up to date.
                @else
                    Here is a snapshot of your teaching workspace. Review your courses, track active offerings, and manage shared student records.
                @endif
            </p>
            <div class="welcome-actions">
                <a href="{{ route('courses.index') }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    {{ $isAdmin ? 'Manage Courses' : 'My Courses' }}
                </a>
                <a href="{{ route('students.index') }}" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                    Manage Students
                </a>
            </div>
        </div>
        <div class="welcome-aside">
            <div class="welcome-date">
                <span>Today</span>
                <strong>{{ now()->format('l') }}</strong>
                <small>{{ now()->format('M d, Y') }}</small>
            </div>
        </div>
    </section>

    <div class="stats-grid dashboard-stats">
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <div class="stat-body">
                <span>Total Students</span>
                <strong>{{ $stats['students'] }}</strong>
                <small class="stat-note">{{ $isAdmin ? 'Across the institute' : 'Shared student records' }}</small>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <div class="stat-body">
                <span>{{ $isAdmin ? 'Total Courses' : 'My Courses' }}</span>
                <strong>{{ $stats['courses'] }}</strong>
                <small class="stat-note">{{ $isAdmin ? 'Created by all users' : 'Owned by you' }}</small>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
            </span>
            <div class="stat-body">
                <span>Active Courses</span>
                <strong>{{ $stats['activeCourses'] }}</strong>
                <small class="stat-note">Currently open for enrolment</small>
            </div>
        </div>

        @if($isAdmin)
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <div class="stat-body">
                    <span>Registered Users</span>
                    <strong>{{ $stats['users'] }}</strong>
                    <small class="stat-note">Instructors and administrators</small>
                </div>
            </div>
        @endif
    </div>

    <div class="dashboard-grid">
        <section class="panel recent-panel">
            <div class="panel-header">
                <div>
                    <h3>Recently Added Courses</h3>
                    <p>{{ $isAdmin ? 'Latest courses created across the institute' : 'The latest courses you have created' }}</p>
                </div>
                <a href="{{ route('courses.index') }}" class="panel-link">View all</a>
            </div>

            @if($recentCourses->isEmpty())
                <div class="empty-state">
                    <span class="empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M12 7v6M9 10h6"/></svg>
                    </span>
                    <h3>No courses yet</h3>
                    <p>{{ $isAdmin ? 'No courses have been created by any user yet.' : 'Create your first course to see it highlighted here.' }}</p>
                    <a href="{{ route('courses.create') }}" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Add New Course
                    </a>
                </div>
            @else
                <div class="recent-list">
                    @foreach($recentCourses as $course)
                        <a href="{{ route('courses.show', $course) }}" class="recent-item">
                            <span class="recent-mark">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($course->name, 0, 2)) }}</span>
                            <span class="recent-main">
                                <strong>{{ $course->name }}</strong>
                                <small>
                                    {{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}
                                    &middot; {{ $course->difficulty }}
                                    @if($isAdmin)
                                        &middot; Course owner: {{ $course->user?->name ?? 'Unknown owner' }}
                                    @endif
                                </small>
                            </span>
                            <span class="recent-meta">
                                <span class="badge {{ $course->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="recent-date">{{ $course->created_at->diffForHumans() }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <aside class="dashboard-side">
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Quick Actions</h3>
                        <p>Jump straight to common tasks</p>
                    </div>
                </div>
                <div class="quick-list">
                    <a href="{{ route('courses.create') }}" class="quick-link">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                        <span>
                            <strong>Add New Course</strong>
                            <small>Create a course offering</small>
                        </span>
                        <span class="chevron">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                    <a href="{{ route('students.create') }}" class="quick-link">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg>
                        </span>
                        <span>
                            <strong>Add New Student</strong>
                            <small>Register a student record</small>
                        </span>
                        <span class="chevron">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                    <a href="{{ route('courses.index') }}" class="quick-link">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </span>
                        <span>
                            <strong>Browse Courses</strong>
                            <small>Review the course catalogue</small>
                        </span>
                        <span class="chevron">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                    <a href="{{ route('students.index') }}" class="quick-link">
                        <span class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                        </span>
                        <span>
                            <strong>Browse Students</strong>
                            <small>Manage shared student records</small>
                        </span>
                        <span class="chevron">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                </div>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Account Overview</h3>
                        <p>Your current access details</p>
                    </div>
                </div>
                <div class="overview-list">
                    <div class="overview-row">
                        <span>Name</span>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>
                    <div class="overview-row">
                        <span>Email</span>
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>
                    <div class="overview-row">
                        <span>Role</span>
                        <strong>
                            <span class="badge {{ $isAdmin ? 'badge-medium' : 'badge-active' }}">
                                {{ $isAdmin ? 'Administrator' : 'Regular User' }}
                            </span>
                        </strong>
                    </div>
                    <div class="overview-row">
                        <span>Access</span>
                        <strong>{{ $isAdmin ? 'All courses and students' : 'Own courses and shared students' }}</strong>
                    </div>
                </div>
            </section>
        </aside>
    </div>
@endsection
