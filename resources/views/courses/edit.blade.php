@extends('layouts.app')

@section('title', 'Edit Course')
@section('page_heading', 'Edit Course')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Edit Course</h1>
            <p class="mt-1.5 text-sm text-gray-500">Update the details and availability of {{ $course->name }}.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('courses.show', $course) }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                View Course
            </a>
            <a href="{{ route('courses.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Courses
            </a>
        </div>
    </div>

    @include('partials.errors')

    <form action="{{ route('courses.update', $course) }}" method="POST" class="w-full max-w-4xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
        @csrf
        @method('PUT')

        <div>
            <h3 class="text-base font-bold text-gray-900">Course Information</h3>
            <p class="mt-1 text-xs text-gray-500">Fields marked with <span class="text-red-600">*</span> are required.</p>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="name" class="mb-1.5 block text-xs font-bold text-gray-700">Course Name <span class="text-red-600">*</span></label>
                    <input type="text" id="name" name="name" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('name') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('name', $course->name) }}" placeholder="e.g. Advanced Web Development" required autofocus>
                    @error('name')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="mb-1.5 block text-xs font-bold text-gray-700">Description</label>
                    <textarea id="description" name="description" class="min-h-[120px] w-full resize-y rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('description') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" placeholder="Summarise what students will learn in this course...">{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                    <span class="mt-1 block text-xs text-gray-500">Optional. Maximum 1000 characters.</span>
                </div>

                <div>
                    <label for="duration" class="mb-1.5 block text-xs font-bold text-gray-700">Duration (Weeks) <span class="text-red-600">*</span></label>
                    <input type="number" id="duration" name="duration" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('duration') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('duration', $course->duration) }}" placeholder="e.g. 12" min="1" required>
                    @error('duration')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="fee" class="mb-1.5 block text-xs font-bold text-gray-700">Fee <span class="text-red-600">*</span></label>
                    <input type="number" id="fee" name="fee" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('fee') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('fee', $course->fee) }}" placeholder="e.g. 250.00" min="0" step="0.01" required>
                    @error('fee')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="difficulty" class="mb-1.5 block text-xs font-bold text-gray-700">Difficulty <span class="text-red-600">*</span></label>
                    <select id="difficulty" name="difficulty" class="min-h-[44px] w-full cursor-pointer rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('difficulty') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" required>
                        @foreach(['Easy', 'Medium', 'Hard'] as $level)
                            <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('difficulty')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-gray-700">Status</label>
                    <input type="hidden" name="is_active" value="0">
                    <div class="flex min-h-[44px] items-center gap-2.5">
                        <input type="checkbox" id="is_active" name="is_active" value="1" class="h-4 w-4 shrink-0 cursor-pointer rounded border-gray-300 text-blue-600 accent-blue-600 focus:ring-2 focus:ring-blue-500" {{ old('is_active', $course->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>
                        <label for="is_active" class="cursor-pointer text-sm font-medium text-gray-700">Active course</label>
                    </div>
                    @error('is_active')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mt-7 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center">
            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                Update Course
            </button>
            <a href="{{ route('courses.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Cancel</a>
        </div>
    </form>

    <div class="mt-5 flex w-full max-w-4xl flex-col gap-4 rounded-xl border border-red-200 bg-red-50/50 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <h3 class="text-sm font-bold text-red-700">Delete Course</h3>
            <p class="mt-1 text-xs text-red-800/80">This action permanently removes {{ $course->name }} from the catalogue and cannot be undone.</p>
        </div>
        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="m-0 shrink-0" onsubmit="return confirm('Are you sure you want to delete this course?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                Delete Course
            </button>
        </form>
    </div>
@endsection
