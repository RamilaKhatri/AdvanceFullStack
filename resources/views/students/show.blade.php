<h1>Student Details</h1>

<p>Name: {{ $student->name }}</p>
<p>Email: {{ $student->email }}</p>
<p>Phone: {{ $student->phone }}</p>
<p>Address: {{ $student->address }}</p>
<p>Date of Birth: {{ $student->date_of_birth }}</p>

<a href="{{ route('students.index') }}">Back</a>
<a href="{{ route('students.edit', $student->id) }}">Edit</a>