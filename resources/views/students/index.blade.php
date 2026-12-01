
<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="container">

    <h1>Student Management System</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('students.create') }}" class="btn-add">
        + Add Student
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($students as $student)

            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>

                <td>
                    <a href="{{ route('students.show', $student->id) }}">
                        View
                    </a>

                    <a href="{{ route('students.edit', $student->id) }}"
                       class="btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('students.destroy', $student->id) }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="5">No students found.</td>
            </tr>

            @endforelse

        </tbody>
    </table>

</div>

</body>
</html>
