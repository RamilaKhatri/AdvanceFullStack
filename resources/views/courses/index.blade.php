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
                    <p>Search courses by name</p>
                </div>
                <div class="panel-toolbar">
                    <div class="search-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                        <label for="course-search" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">Search Courses</label>
                        <input
                            type="search"
                            id="course-search"
                            placeholder="Search by course name..."
                            aria-label="Search courses by name"
                        >
                    </div>
                </div>
            </div>

            <div style="padding: 20px;">
                <div class="course-grid" id="course-results">
                    @foreach($courses as $course)
                        <article class="course-card">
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
                    <h3>No courses found.</h3>
                    <p id="courses-search-empty-text">Try a different course name.</p>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const emptyState = document.querySelector('#courses-search-empty');
        const emptyStateText = document.querySelector('#courses-search-empty-text');
        const searchUrl = @json(route('courses.search'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildCourseCard(course) {
            const isActive = Boolean(course.is_active);
            const statusClass = isActive ? 'badge-active' : 'badge-inactive';
            const statusText = isActive ? 'Active' : 'Inactive';
            const difficulty = escapeHtml(course.difficulty || '');
            const difficultyClass = 'badge-' + difficulty.toLowerCase();
            const duration = Number(course.duration || 0);
            const durationUnit = duration === 1 ? 'week' : 'weeks';
            const fee = Number(course.fee || 0).toFixed(2);
            const description = course.description
                ? escapeHtml(course.description)
                : 'No description has been added for this course yet.';

            let actions = `
                <a href="/courses/${course.id}" class="btn btn-outline btn-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                </a>`;

            if (course.can_manage) {
                actions += `
                <a href="/courses/${course.id}/edit" class="btn btn-secondary btn-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                    Edit
                </a>
                <span class="spacer"></span>
                <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this course?');">
                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger btn-sm" title="Delete course">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                    </button>
                </form>`;
            }

            return `
                <article class="course-card">
                    <div class="course-card-head">
                        <div>
                            <h3>${escapeHtml(course.name)}</h3>
                        </div>
                        <span class="badge ${statusClass}">${statusText}</span>
                    </div>

                    <p class="course-desc">${description}</p>

                    <div class="course-meta">
                        <span class="badge ${difficultyClass}">${difficulty}</span>
                        <span class="pill">Course #${course.id}</span>
                    </div>

                    <div class="course-stats">
                        <div class="course-stat">
                            <small>Duration</small>
                            <strong>${duration} ${durationUnit}</strong>
                        </div>
                        <div class="course-stat">
                            <small>Fee</small>
                            <strong>${fee}</strong>
                        </div>
                    </div>

                    <div class="course-card-actions">${actions}</div>
                </article>`;
        }

        function renderCourses(courses) {
            courseResults.innerHTML = '';

            if (!courses.length) {
                emptyStateText.textContent = 'Try a different course name.';
                emptyState.style.display = '';
                return;
            }

            emptyState.style.display = 'none';
            courses.forEach(function (course) {
                courseResults.innerHTML += buildCourseCard(course);
            });
        }

        function showSearchError(message) {
            courseResults.innerHTML = '';
            emptyStateText.textContent = message;
            emptyState.style.display = '';
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams();
            params.set('search', search);

            try {
                const response = await fetch(`${searchUrl}?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                renderCourses(Array.isArray(data.courses) ? data.courses : []);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                showSearchError('Something went wrong while searching courses. Please try again.');
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const value = this.value;

                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(function () {
                    searchCourses(value);
                }, 300);
            });
        }
    </script>
@endpush
