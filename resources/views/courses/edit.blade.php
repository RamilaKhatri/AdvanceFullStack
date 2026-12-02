
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

<h1>Edit Course</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('courses.update', $course->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Course Name</label><br>
    <input type="text" name="name"
        value="{{ old('name', $course->name) }}" required>
    <br><br>

    <label>Description</label><br>
    <textarea name="description">{{ old('description', $course->description) }}</textarea>
    <br><br>

    <label>Duration (Weeks)</label><br>
    <input type="number" name="duration"
        value="{{ old('duration', $course->duration) }}" required>
    <br><br>

    <label>Fee</label><br>
    <input type="number" step="0.01" name="fee"
        value="{{ old('fee', $course->fee) }}" required>
    <br><br>

    <label>Difficulty</label><br>
    <select name="difficulty" required>
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}"
                {{ old('difficulty', $course->difficulty) == $level ? 'selected' : '' }}>
                {{ $level }}
            </option>
        @endforeach
    </select>
    <br><br>

    <label>Status</label><br>
    <select name="is_active" required>
        <option value="1" {{ old('is_active', $course->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ old('is_active', $course->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Inactive</option>
    </select>
    <br><br>

    <button type="submit">Update Course</button>
    <a href="{{ route('courses.index') }}">Back</a>
</form>

</body>
</html>
