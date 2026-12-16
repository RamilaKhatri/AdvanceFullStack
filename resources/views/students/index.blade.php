@extends('layouts.app')

@section('title', 'Students')
@section('page_heading', 'Students')

@section('content')
    <div class="page-header">
        <div>
            <h1>Students</h1>
            <p>Manage student records, contact details, and personal information from one place.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Add New Student
            </a>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3>All Students</h3>
                <p>Search students by name or email</p>
            </div>
            <div class="panel-toolbar">
                <div class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                    <label for="student-search" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">Search students</label>
                    <input
                        type="search"
                        id="student-search"
                        placeholder="Search students..."
                        aria-label="Search students by name or email"
                    >
                </div>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table" id="students-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Date of Birth</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div class="empty-state" id="students-empty" style="display: none; padding: 28px 20px;">
            <span class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
            </span>
            <h3 id="students-empty-title">No students found.</h3>
            <p id="students-empty-text">Try a different search term.</p>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding: 16px 20px; border-top:1px solid #e5e7eb; flex-wrap:wrap;" id="student-pagination">
            <button type="button" id="student-previous" class="btn btn-outline btn-sm" disabled>Previous</button>
            <span id="student-page" class="muted" style="font-weight:600;">Page 1</span>
            <button type="button" id="student-next" class="btn btn-outline btn-sm">Next</button>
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
                const address = student.address ? escapeHtml(student.address) : '<span class="muted">Not provided</span>';
                const dateOfBirth = student.date_of_birth_display
                    ? escapeHtml(student.date_of_birth_display)
                    : '<span class="muted">Not provided</span>';
                const initials = escapeHtml(getInitials(student.name));

                studentTableBody.innerHTML += `
                    <tr>
                        <td>
                            <div class="person">
                                <span class="avatar" aria-hidden="true">${initials}</span>
                                <div>
                                    <strong>${name}</strong>
                                    <small>${email} · ID: ${student.id}</small>
                                </div>
                            </div>
                        </td>
                        <td>${phone}</td>
                        <td>${address}</td>
                        <td>${dateOfBirth}</td>
                        <td>
                            <div class="actions">
                                <a href="/students/${student.id}" class="btn btn-outline btn-sm" title="View student">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View
                                </a>
                                <a href="/students/${student.id}/edit" class="btn btn-secondary btn-sm" title="Edit student">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                                    Edit
                                </a>
                                <form action="/students/${student.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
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
