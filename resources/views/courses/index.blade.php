@extends('layouts.app')

@section('title', 'Courses')
@section('page_heading', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1.5 text-sm text-gray-500">Browse, manage, and update the course catalogue and availability status.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('courses.create') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Add New Course
            </a>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Courses</span>
                <strong class="mt-1 block text-2xl font-extrabold text-gray-900">{{ $courses->count() }}</strong>
            </div>
        </div>
        <div class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-green-50 text-green-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
            </span>
            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">Active Courses</span>
                <strong class="mt-1 block text-2xl font-extrabold text-gray-900">{{ $courses->where('is_active', true)->count() }}</strong>
            </div>
        </div>
        <div class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
            </span>
            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">Inactive Courses</span>
                <strong class="mt-1 block text-2xl font-extrabold text-gray-900">{{ $courses->where('is_active', false)->count() }}</strong>
            </div>
        </div>
    </div>

    @if($courses->isEmpty())
        <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="empty-state flex flex-col items-center px-4 py-14 text-center">
                <span class="empty-icon mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 text-blue-600">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M12 7v6M9 10h6"/></svg>
                </span>
                <h3 class="text-base font-bold text-gray-900">No courses yet</h3>
                <p class="mt-1.5 mb-5 max-w-sm text-sm text-gray-500">Create your first course to start building the catalogue. You can set its duration, fee, difficulty, and availability.</p>
                <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Add New Course
                </a>
            </div>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Course Catalogue</h3>
                    <p class="mt-0.5 text-xs text-gray-500">Search courses by name</p>
                </div>
                <div class="panel-toolbar">
                    <div class="search-box relative w-full sm:min-w-[240px] sm:max-w-xs">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                        <label for="course-search" class="sr-only">Search Courses</label>
                        <input
                            type="search"
                            id="course-search"
                            class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-9 pr-3 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                            placeholder="Search by course name..."
                            aria-label="Search courses by name"
                        >
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-5">
                <div class="course-grid grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3" id="course-results">
                    @foreach($courses as $course)
                        <article class="course-card flex flex-col gap-3.5 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="course-card-head flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-bold text-gray-900">{{ $course->name }}</h3>
                                </div>
                                <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <p class="course-desc line-clamp-3 min-h-[60px] text-sm leading-relaxed text-gray-500">
                                {{ $course->description ?: 'No description has been added for this course yet.' }}
                            </p>

                            <div class="course-meta flex flex-wrap items-center gap-2">
                                <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ match(strtolower($course->difficulty)) { 'easy' => 'bg-green-100 text-green-800', 'medium' => 'bg-amber-100 text-amber-800', default => 'bg-red-100 text-red-700' } }}">{{ $course->difficulty }}</span>
                                <span class="inline-flex rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-semibold text-gray-500">Course #{{ $course->id }}</span>
                            </div>

                            <div class="course-stats grid grid-cols-2 gap-3 border-y border-gray-200 py-3.5">
                                <div class="course-stat">
                                    <small class="mb-0.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Duration</small>
                                    <strong class="block text-sm font-bold text-gray-900">{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</strong>
                                </div>
                                <div class="course-stat">
                                    <small class="mb-0.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Fee</small>
                                    <strong class="block text-sm font-bold text-gray-900">{{ number_format($course->fee, 2) }}</strong>
                                </div>
                            </div>

                            <div class="course-card-actions mt-auto flex flex-wrap items-center gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="inline-flex cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View
                                </a>
                                @can('manage-course', $course)
                                    <a href="{{ route('courses.edit', $course) }}" class="inline-flex cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                                        Edit
                                    </a>
                                    <span class="spacer flex-1"></span>
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="m-0 inline" onsubmit="return confirm('Are you sure you want to delete this course?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-200 bg-red-50 px-2.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2" title="Delete course">
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="empty-state flex flex-col items-center px-4 py-14 text-center" id="courses-search-empty" style="display: none;">
                    <span class="empty-icon mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                    </span>
                    <h3 class="text-base font-bold text-gray-900">No courses found.</h3>
                    <p class="mt-1.5 max-w-sm text-sm text-gray-500" id="courses-search-empty-text">Try a different course name.</p>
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
            const statusClass = isActive ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600';
            const statusText = isActive ? 'Active' : 'Inactive';
            const difficulty = escapeHtml(course.difficulty || '');
            const difficultyKey = difficulty.toLowerCase();
            const difficultyClass = difficultyKey === 'easy'
                ? 'bg-green-100 text-green-800'
                : (difficultyKey === 'medium' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700');
            const duration = Number(course.duration || 0);
            const durationUnit = duration === 1 ? 'week' : 'weeks';
            const fee = Number(course.fee || 0).toFixed(2);
            const description = course.description
                ? escapeHtml(course.description)
                : 'No description has been added for this course yet.';

            let actions = `
                <a href="/courses/${course.id}" class="inline-flex cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                </a>`;

            if (course.can_manage) {
                actions += `
                <a href="/courses/${course.id}/edit" class="inline-flex cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                    Edit
                </a>
                <span class="spacer flex-1"></span>
                <form action="/courses/${course.id}" method="POST" class="m-0 inline" onsubmit="return confirm('Are you sure you want to delete this course?');">
                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-200 bg-red-50 px-2.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2" title="Delete course">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                    </button>
                </form>`;
            }

            return `
                <article class="course-card flex flex-col gap-3.5 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="course-card-head flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-gray-900">${escapeHtml(course.name)}</h3>
                        </div>
                        <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold ${statusClass}">${statusText}</span>
                    </div>

                    <p class="course-desc line-clamp-3 min-h-[60px] text-sm leading-relaxed text-gray-500">${description}</p>

                    <div class="course-meta flex flex-wrap items-center gap-2">
                        <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold ${difficultyClass}">${difficulty}</span>
                        <span class="inline-flex rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-semibold text-gray-500">Course #${course.id}</span>
                    </div>

                    <div class="course-stats grid grid-cols-2 gap-3 border-y border-gray-200 py-3.5">
                        <div class="course-stat">
                            <small class="mb-0.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Duration</small>
                            <strong class="block text-sm font-bold text-gray-900">${duration} ${durationUnit}</strong>
                        </div>
                        <div class="course-stat">
                            <small class="mb-0.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Fee</small>
                            <strong class="block text-sm font-bold text-gray-900">${fee}</strong>
                        </div>
                    </div>

                    <div class="course-card-actions mt-auto flex flex-wrap items-center gap-2">${actions}</div>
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
