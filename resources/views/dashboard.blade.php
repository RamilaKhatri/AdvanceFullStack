@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
    <section class="mb-6 flex flex-col gap-6 rounded-xl bg-gradient-to-br from-gray-900 via-blue-900 to-blue-600 p-6 text-white shadow-sm sm:p-8 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0 max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider">{{ $isAdmin ? 'Administrator' : 'Instructor' }} Workspace</span>
            <h1 class="mt-4 break-words text-2xl font-extrabold tracking-tight sm:text-3xl">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-blue-100">
                @if($isAdmin)
                    You are viewing the institute-wide overview. Manage every course, monitor active offerings, and keep student records up to date.
                @else
                    Here is a snapshot of your teaching workspace. Review your courses, track active offerings, and manage shared student records.
                @endif
            </p>
            <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('courses.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-gray-900 shadow-sm transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-900 sm:w-auto">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    {{ $isAdmin ? 'Manage Courses' : 'My Courses' }}
                </a>
                <a href="{{ route('students.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-white/30 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-900 sm:w-auto">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                    Manage Students
                </a>
            </div>
        </div>
        <div class="w-full shrink-0 rounded-xl border border-white/20 bg-white/10 p-5 backdrop-blur sm:w-auto sm:min-w-[170px]">
            <span class="block text-[11px] font-bold uppercase tracking-wider text-blue-200">Today</span>
            <strong class="mt-1 block text-xl font-extrabold">{{ now()->format('l') }}</strong>
            <small class="mt-1 block text-xs text-blue-100">{{ now()->format('M d, Y') }}</small>
        </div>
    </section>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <div class="min-w-0">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Students</span>
                <strong class="mt-1 block text-2xl font-extrabold text-gray-900">{{ $stats['students'] }}</strong>
                <small class="mt-1 block text-xs text-gray-500">{{ $isAdmin ? 'Across the institute' : 'Shared student records' }}</small>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <div class="min-w-0">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">{{ $isAdmin ? 'Total Courses' : 'My Courses' }}</span>
                <strong class="mt-1 block text-2xl font-extrabold text-gray-900">{{ $stats['courses'] }}</strong>
                <small class="mt-1 block text-xs text-gray-500">{{ $isAdmin ? 'Created by all users' : 'Owned by you' }}</small>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-green-50 text-green-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
            </span>
            <div class="min-w-0">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">Active Courses</span>
                <strong class="mt-1 block text-2xl font-extrabold text-gray-900">{{ $stats['activeCourses'] }}</strong>
                <small class="mt-1 block text-xs text-gray-500">Currently open for enrolment</small>
            </div>
        </div>

        @if($isAdmin)
            <div class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">Registered Users</span>
                    <strong class="mt-1 block text-2xl font-extrabold text-gray-900">{{ $stats['users'] }}</strong>
                    <small class="mt-1 block text-xs text-gray-500">Instructors and administrators</small>
                </div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Recently Added Courses</h3>
                    <p class="mt-0.5 text-xs text-gray-500">{{ $isAdmin ? 'Latest courses created across the institute' : 'The latest courses you have created' }}</p>
                </div>
                <a href="{{ route('courses.index') }}" class="whitespace-nowrap text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-500">View all</a>
            </div>

            @if($recentCourses->isEmpty())
                <div class="empty-state flex flex-col items-center px-4 py-12 text-center">
                    <span class="empty-icon mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M12 7v6M9 10h6"/></svg>
                    </span>
                    <h3 class="text-base font-bold text-gray-900">No courses yet</h3>
                    <p class="mt-1.5 mb-5 max-w-sm text-sm text-gray-500">{{ $isAdmin ? 'No courses have been created by any user yet.' : 'Create your first course to see it highlighted here.' }}</p>
                    <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Add New Course
                    </a>
                </div>
            @else
                <div class="recent-list divide-y divide-gray-100">
                    @foreach($recentCourses as $course)
                        <a href="{{ route('courses.show', $course) }}" class="recent-item flex flex-wrap items-center gap-3.5 px-5 py-4 transition hover:bg-gray-50 sm:px-6">
                            <span class="recent-mark grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($course->name, 0, 2)) }}</span>
                            <span class="recent-main min-w-0 flex-1">
                                <strong class="block break-words text-sm font-semibold text-gray-900">{{ $course->name }}</strong>
                                <small class="mt-0.5 block break-words text-xs text-gray-500">
                                    {{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}
                                    &middot; {{ $course->difficulty }}
                                    @if($isAdmin)
                                        &middot; Course owner: {{ $course->user?->name ?? 'Unknown owner' }}
                                    @endif
                                </small>
                            </span>
                            <span class="recent-meta flex w-full flex-row items-center justify-end gap-2 sm:w-auto sm:flex-col sm:items-end">
                                <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="recent-date text-xs font-medium text-gray-500">{{ $course->created_at->diffForHumans() }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <aside class="dashboard-side flex min-w-0 flex-col gap-5">
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                    <h3 class="text-base font-bold text-gray-900">Quick Actions</h3>
                    <p class="mt-0.5 text-xs text-gray-500">Jump straight to common tasks</p>
                </div>
                <div class="quick-list flex flex-col gap-2.5 p-4 sm:p-5">
                    <a href="{{ route('courses.create') }}" class="quick-link flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 transition hover:border-blue-300 hover:bg-white hover:shadow-sm">
                        <span class="quick-icon grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-gray-900">Add New Course</strong>
                            <small class="mt-0.5 block text-xs text-gray-500">Create a course offering</small>
                        </span>
                        <span class="chevron grid shrink-0 place-items-center text-gray-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                    <a href="{{ route('students.create') }}" class="quick-link flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 transition hover:border-blue-300 hover:bg-white hover:shadow-sm">
                        <span class="quick-icon grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-gray-900">Add New Student</strong>
                            <small class="mt-0.5 block text-xs text-gray-500">Register a student record</small>
                        </span>
                        <span class="chevron grid shrink-0 place-items-center text-gray-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                    <a href="{{ route('courses.index') }}" class="quick-link flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 transition hover:border-blue-300 hover:bg-white hover:shadow-sm">
                        <span class="quick-icon grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-gray-900">Browse Courses</strong>
                            <small class="mt-0.5 block text-xs text-gray-500">Review the course catalogue</small>
                        </span>
                        <span class="chevron grid shrink-0 place-items-center text-gray-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                    <a href="{{ route('students.index') }}" class="quick-link flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 transition hover:border-blue-300 hover:bg-white hover:shadow-sm">
                        <span class="quick-icon grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-gray-900">Browse Students</strong>
                            <small class="mt-0.5 block text-xs text-gray-500">Manage shared student records</small>
                        </span>
                        <span class="chevron grid shrink-0 place-items-center text-gray-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                        </span>
                    </a>
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4 sm:px-6">
                    <h3 class="text-base font-bold text-gray-900">Account Overview</h3>
                    <p class="mt-0.5 text-xs text-gray-500">Your current access details</p>
                </div>
                <div class="overview-list divide-y divide-gray-100 px-5 pb-3 sm:px-6">
                    <div class="overview-row flex items-start justify-between gap-4 py-3 text-sm">
                        <span class="shrink-0 font-medium text-gray-500">Name</span>
                        <strong class="min-w-0 break-words text-right font-semibold text-gray-900">{{ auth()->user()->name }}</strong>
                    </div>
                    <div class="overview-row flex items-start justify-between gap-4 py-3 text-sm">
                        <span class="shrink-0 font-medium text-gray-500">Email</span>
                        <strong class="min-w-0 break-words text-right font-semibold text-gray-900">{{ auth()->user()->email }}</strong>
                    </div>
                    <div class="overview-row flex items-start justify-between gap-4 py-3 text-sm">
                        <span class="shrink-0 font-medium text-gray-500">Role</span>
                        <strong class="min-w-0 text-right font-semibold text-gray-900">
                            <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ $isAdmin ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                {{ $isAdmin ? 'Administrator' : 'Regular User' }}
                            </span>
                        </strong>
                    </div>
                    <div class="overview-row flex items-start justify-between gap-4 py-3 text-sm">
                        <span class="shrink-0 font-medium text-gray-500">Access</span>
                        <strong class="min-w-0 break-words text-right font-semibold text-gray-900">{{ $isAdmin ? 'All courses and students' : 'Own courses and shared students' }}</strong>
                    </div>
                </div>
            </section>
        </aside>
    </div>
@endsection
