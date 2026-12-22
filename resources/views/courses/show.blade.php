@extends('layouts.app')

@section('title', 'Course Details')
@section('page_heading', 'Course Details')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Course Details</h1>
            <p class="mt-1.5 text-sm text-gray-500">Complete overview of this course, including pricing, duration, and availability.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                    Edit Course
                </a>
            @endcan
            <a href="{{ route('courses.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Courses
            </a>
        </div>
    </div>

    <div class="w-full max-w-4xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center gap-4 border-b border-gray-200 bg-gray-50 px-5 py-6 sm:px-7">
            <x-initial-avatar :name="$course->name" />
            <div class="min-w-0 flex-1">
                <h2 class="text-xl font-extrabold tracking-tight text-gray-900 sm:text-2xl">{{ $course->name }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }} course</p>
            </div>
            <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="px-5 py-6 sm:px-7">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <small class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Description</small>
                    @if($course->description)
                        <strong class="block text-sm font-medium leading-relaxed text-gray-900">{{ $course->description }}</strong>
                    @else
                        <span class="block text-sm italic text-gray-400">No description has been added for this course.</span>
                    @endif
                </div>

                <div>
                    <small class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Duration</small>
                    <strong class="block break-words text-sm font-semibold text-gray-900">{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</strong>
                </div>

                <div>
                    <small class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Fee</small>
                    <strong class="block break-words text-sm font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</strong>
                </div>

                <div>
                    <small class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Difficulty</small>
                    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ match(strtolower($course->difficulty)) { 'easy' => 'bg-green-100 text-green-800', 'medium' => 'bg-amber-100 text-amber-800', default => 'bg-red-100 text-red-700' } }}">{{ $course->difficulty }}</span>
                </div>

                <div>
                    <small class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Status</small>
                    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <div>
                    <small class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Course ID</small>
                    <strong class="block break-words text-sm font-semibold text-gray-900">#{{ $course->id }}</strong>
                </div>

                <div>
                    <small class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Record Created</small>
                    <strong class="block break-words text-sm font-semibold text-gray-900">{{ $course->created_at?->format('F d, Y') ?? 'Unknown' }}</strong>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:px-7">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                    Edit Course
                </a>
            @endcan
            <a href="{{ route('courses.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Courses
            </a>
        </div>
    </div>
@endsection
