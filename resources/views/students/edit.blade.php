@extends('layouts.app')

@section('title', 'Edit Student')
@section('page_heading', 'Edit Student')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Edit Student</h1>
            <p class="mt-1.5 text-sm text-gray-500">Update the record for {{ $student->name }}. Changes are saved immediately.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('students.show', $student) }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                View Student
            </a>
            <a href="{{ route('students.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Students
            </a>
        </div>
    </div>

    @include('partials.errors')

    <form action="{{ route('students.update', $student) }}" method="POST" class="w-full max-w-4xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
        @csrf
        @method('PUT')

        <div>
            <h3 class="text-base font-bold text-gray-900">Student Information</h3>
            <p class="mt-1 text-xs text-gray-500">Fields marked with <span class="text-red-600">*</span> are required.</p>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-xs font-bold text-gray-700">Full Name <span class="text-red-600">*</span></label>
                    <input type="text" id="name" name="name" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('name') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('name', $student->name) }}" placeholder="e.g. Jane Doe" required autofocus>
                    @error('name')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-bold text-gray-700">Email Address <span class="text-red-600">*</span></label>
                    <input type="email" id="email" name="email" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('email') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('email', $student->email) }}" placeholder="e.g. jane@example.com" required>
                    @error('email')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-xs font-bold text-gray-700">Phone Number <span class="text-red-600">*</span></label>
                    <input type="text" id="phone" name="phone" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('phone') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('phone', $student->phone) }}" placeholder="e.g. +234 800 000 0000" required>
                    @error('phone')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="date_of_birth" class="mb-1.5 block text-xs font-bold text-gray-700">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="min-h-[44px] w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('date_of_birth') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}">
                    @error('date_of_birth')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="mb-1.5 block text-xs font-bold text-gray-700">Address</label>
                    <textarea id="address" name="address" class="min-h-[120px] w-full resize-y rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 @error('address') border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-500/30 @enderror" placeholder="House number, street, city, state...">{{ old('address', $student->address) }}</textarea>
                    @error('address')
                        <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                    <span class="mt-1 block text-xs text-gray-500">Optional. Maximum 500 characters.</span>
                </div>
            </div>
        </div>

        <div class="mt-7 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center">
            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                Update Student
            </button>
            <a href="{{ route('students.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Cancel</a>
        </div>
    </form>

    <div class="mt-5 flex w-full max-w-4xl flex-col gap-4 rounded-xl border border-red-200 bg-red-50/50 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <h3 class="text-sm font-bold text-red-700">Delete Student</h3>
            <p class="mt-1 text-xs text-red-800/80">This action permanently removes {{ $student->name }} from the system and cannot be undone.</p>
        </div>
        <form action="{{ route('students.destroy', $student) }}" method="POST" class="m-0 shrink-0" onsubmit="return confirm('Are you sure you want to delete this student?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                Delete Student
            </button>
        </form>
    </div>
@endsection
