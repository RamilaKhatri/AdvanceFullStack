@extends('layouts.app')

@section('title', 'Students')
@section('page_heading', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1.5 text-sm text-gray-500">Manage student records, contact details, and personal information from one place.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('students.create') }}" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Add New Student
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h3 class="text-base font-bold text-gray-900">All Students</h3>
                <p class="mt-0.5 text-xs text-gray-500">Search students by name or email</p>
            </div>
            <div class="panel-toolbar">
                <div class="search-box relative w-full sm:min-w-[240px] sm:max-w-xs">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                    <label for="student-search" class="sr-only">Search students</label>
                    <input
                        type="search"
                        id="student-search"
                        class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-9 pr-3 text-sm text-gray-900 placeholder-gray-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                        placeholder="Search students..."
                        aria-label="Search students by name or email"
                    >
                </div>
            </div>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse text-left text-sm" id="students-table">
                <thead class="bg-gray-50">
                    <tr class="border-b border-gray-200">
                        <th class="whitespace-nowrap px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500 sm:px-5">Student</th>
                        <th class="whitespace-nowrap px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500 sm:px-5">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500 sm:px-5">Address</th>
                        <th class="whitespace-nowrap px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500 sm:px-5">Date of Birth</th>
                        <th class="whitespace-nowrap px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-gray-500 sm:px-5">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-100">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div class="empty-state flex flex-col items-center px-4 py-12 text-center" id="students-empty" style="display: none;">
            <span class="empty-icon mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 text-blue-600">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
            </span>
            <h3 class="text-base font-bold text-gray-900" id="students-empty-title">No students found.</h3>
            <p class="mt-1.5 max-w-sm text-sm text-gray-500" id="students-empty-text">Try a different search term.</p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 px-4 py-3.5 sm:px-5" id="student-pagination">
            <button type="button" id="student-previous" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
            <span id="student-page" class="text-xs font-semibold text-gray-500">Page 1</span>
            <button type="button" id="student-next" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');
        const emptyState = document.querySelector('#students-empty');
        const emptyStateTitle = document.querySelector('#students-empty-title');
        const emptyStateText = document.querySelector('#students-empty-text');
        const studentsDataUrl = @json(route('students.data'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function getInitials(name) {
            const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
            if (parts.length === 0) {
                return 'S';
            }

            return parts.slice(0, 2).map(function (part) {
                return part.charAt(0).toUpperCase();
            }).join('');
        }

        function renderStudents(data) {
            const students = Array.isArray(data.students) ? data.students : [];
            studentTableBody.innerHTML = '';

            if (students.length === 0) {
                emptyStateTitle.textContent = 'No students found.';
                emptyStateText.textContent = studentSearchInput.value.trim() !== ''
                    ? 'Try a different name or email address.'
                    : 'No student records are available yet.';
                emptyState.style.display = '';
                return;
            }

            emptyState.style.display = 'none';

            students.forEach(function (student) {
                const name = escapeHtml(student.name);
                const email = escapeHtml(student.email);
                const phone = escapeHtml(student.phone);
                const address = student.address ? escapeHtml(student.address) : '<span class="text-gray-400">Not provided</span>';
                const dateOfBirth = student.date_of_birth_display
                    ? escapeHtml(student.date_of_birth_display)
                    : '<span class="text-gray-400">Not provided</span>';
                const initials = escapeHtml(getInitials(student.name));

                studentTableBody.innerHTML += `
                    <tr class="transition hover:bg-gray-50">
                        <td class="px-4 py-3.5 sm:px-5">
                            <div class="person flex min-w-0 items-center gap-3">
                                <span class="avatar grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700" aria-hidden="true">${initials}</span>
                                <div class="min-w-0">
                                    <strong class="block whitespace-nowrap text-sm font-semibold text-gray-900">${name}</strong>
                                    <small class="mt-0.5 block break-all text-xs text-gray-500">${email} · ID: ${student.id}</small>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-700 sm:px-5">${phone}</td>
                        <td class="px-4 py-3.5 text-sm text-gray-700 sm:px-5">${address}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-700 sm:px-5">${dateOfBirth}</td>
                        <td class="px-4 py-3.5 sm:px-5">
                            <div class="actions flex flex-wrap items-center gap-1.5">
                                <a href="/students/${student.id}" class="inline-flex cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" title="View student">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View
                                </a>
                                <a href="/students/${student.id}/edit" class="inline-flex cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-gray-300 bg-gray-50 px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" title="Edit student">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                                    Edit
                                </a>
                                <form action="/students/${student.id}" method="POST" class="m-0 inline" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>`;
            });
        }

        function updateStudentPagination(currentPage, lastPage) {
            currentStudentPage = currentPage;
            lastStudentPage = lastPage;

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        function showStudentError(message) {
            studentTableBody.innerHTML = '';
            emptyStateTitle.textContent = 'Unable to load students.';
            emptyStateText.textContent = message;
            emptyState.style.display = '';
        }

        async function loadStudents(page = 1) {
            const search = studentSearchInput.value.trim();

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams();
            params.set('search', search);
            params.set('page', String(page));

            try {
                const response = await fetch(`${studentsDataUrl}?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                const nextCurrentPage = Number(data.current_page || 1);
                const nextLastPage = Math.max(Number(data.last_page || 1), 1);

                renderStudents(data);
                updateStudentPagination(nextCurrentPage, nextLastPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                showStudentError('Something went wrong while loading students. Please try again.');
            }
        }

        if (previousButton) {
            previousButton.addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });
        }

        if (studentSearchInput) {
            studentSearchInput.addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 400);
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
@endpush
