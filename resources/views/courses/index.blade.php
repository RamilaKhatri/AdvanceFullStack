@extends('layouts.app')

@section('title', 'Courses')
@section('page_heading', 'Courses')

@section('content')
    <div class="page-header">
        <div>
            <h1>Courses</h1>
            <p>Browse, manage, and update the course catalogue and availability status.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Add New Course
            </a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <div class="stat-body">
                <span>Total Courses</span>
                <strong>{{ $courses->count() }}</strong>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
            </span>
            <div class="stat-body">
                <span>Active Courses</span>
                <strong>{{ $courses->where('is_active', true)->count() }}</strong>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
            </span>
            <div class="stat-body">
                <span>Inactive Courses</span>
                <strong>{{ $courses->where('is_active', false)->count() }}</strong>
            </div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="empty-panel">
            <div class="empty-state">
                <span class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M12 7v6M9 10h6"/></svg>
                </span>
                <h3>No courses yet</h3>
                <p>Create your first course to start building the catalogue. You can set its duration, fee, difficulty, and availability.</p>
                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Add New Course
                </a>
            </div>
        </div>
    @else
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3>Course Catalogue</h3>
                    <p>Search courses by name or difficulty</p>
                </div>
                <div class="panel-toolbar">
                    <div class="search-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input type="search" placeholder="Search courses..." data-course-search aria-label="Search courses">
                    </div>
                </div>
            </div>

            <div style="padding: 20px;">
                <div class="course-grid" id="course-grid">
                    @foreach($courses as $course)
                        <article class="course-card" data-course-card data-search="{{ \Illuminate\Support\Str::lower($course->name . ' ' . $course->difficulty . ' ' . ($course->is_active ? 'active' : 'inactive')) }}">
                            <div class="course-card-head">
                                <div>
                                    <h3>{{ $course->name }}</h3>
                                </div>
                                <span class="badge {{ $course->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <p class="course-desc">
                                {{ $course->description ?: 'No description has been added for this course yet.' }}
                            </p>

                            <div class="course-meta">
                                <span class="badge badge-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span>
                                <span class="pill">Course #{{ $course->id }}</span>
                            </div>

                            <div class="course-stats">
                                <div class="course-stat">
                                    <small>Duration</small>
                                    <strong>{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</strong>
                                </div>
                                <div class="course-stat">
                                    <small>Fee</small>
                                    <strong>{{ number_format($course->fee, 2) }}</strong>
                                </div>
                            </div>

                            <div class="course-card-actions">
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View
                                </a>
                                @can('manage-course', $course)
                                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary btn-sm">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                                        Edit
                                    </a>
                                    <span class="spacer"></span>
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this course?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete course">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="empty-state" id="courses-search-empty" style="display: none;">
                    <span class="empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                    </span>
                    <h3>No matching courses</h3>
                    <p>Try a different course name or difficulty level.</p>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (function () {
            var input = document.querySelector('[data-course-search]');
            if (!input) return;

            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-course-card]'));
            var empty = document.getElementById('courses-search-empty');

            input.addEventListener('input', function () {
                var term = this.value.trim().toLowerCase();
                var visible = 0;

                cards.forEach(function (card) {
                    var matches = card.dataset.search.indexOf(term) !== -1;
                    card.style.display = matches ? '' : 'none';
                    if (matches) visible++;
                });

                if (empty) {
                    empty.style.display = visible === 0 ? '' : 'none';
                }
            });
        })();
    </script>
@endpush
