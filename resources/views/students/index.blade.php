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

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
            </span>
            <div class="stat-body">
                <span>Total Students</span>
                <strong>{{ $students->count() }}</strong>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
            </span>
            <div class="stat-body">
                <span>With Address</span>
                <strong>{{ $students->whereNotNull('address')->where('address', '!=', '')->count() }}</strong>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </span>
            <div class="stat-body">
                <span>Date of Birth Added</span>
                <strong>{{ $students->whereNotNull('date_of_birth')->count() }}</strong>
            </div>
        </div>
    </div>

    @if($students->isEmpty())
        <div class="empty-panel">
            <div class="empty-state">
                <span class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg>
                </span>
                <h3>No students yet</h3>
                <p>Get started by adding your first student record. You will be able to view, edit, and manage them here.</p>
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Add New Student
                </a>
            </div>
        </div>
    @else
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3>All Students</h3>
                    <p>Search by name, email, phone, or address</p>
                </div>
                <div class="panel-toolbar">
                    <div class="search-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input type="search" placeholder="Search students..." data-student-search aria-label="Search students">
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
                    <tbody>
                        @foreach($students as $student)
                            <tr data-student-row data-search="{{ \Illuminate\Support\Str::lower($student->name . ' ' . $student->email . ' ' . $student->phone . ' ' . $student->address) }}">
                                <td>
                                    <div class="person">
                                        <x-initial-avatar :name="$student->name" />
                                        <div>
                                            <strong>{{ $student->name }}</strong>
                                            <small>{{ $student->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $student->phone }}</td>
                                <td>
                                    @if($student->address)
                                        {{ \Illuminate\Support\Str::limit($student->address, 46) }}
                                    @else
                                        <span class="muted">Not provided</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->date_of_birth)
                                        {{ \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('M d, Y') }}
                                    @else
                                        <span class="muted">Not provided</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('students.show', $student) }}" class="btn btn-outline btn-sm" title="View student">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            View
                                        </a>
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary btn-sm" title="Edit student">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="empty-state" id="students-search-empty" style="display: none;">
                <span class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                </span>
                <h3>No matching students</h3>
                <p>Try a different name, email, phone number, or address.</p>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (function () {
            var input = document.querySelector('[data-student-search]');
            if (!input) return;

            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-student-row]'));
            var empty = document.getElementById('students-search-empty');

            input.addEventListener('input', function () {
                var term = this.value.trim().toLowerCase();
                var visible = 0;

                rows.forEach(function (row) {
                    var matches = row.dataset.search.indexOf(term) !== -1;
                    row.style.display = matches ? '' : 'none';
                    if (matches) visible++;
                });

                if (empty) {
                    empty.style.display = visible === 0 ? '' : 'none';
                }
            });
        })();
    </script>
@endpush
