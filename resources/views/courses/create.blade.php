
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

<h1>Add New Course</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <label>Course Name</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required>
    <br><br>

    <label>Description</label><br>
    <textarea name="description">{{ old('description') }}</textarea>
    <br><br>

    <label>Duration (Weeks)</label><br>
    <input type="number" name="duration" value="{{ old('duration') }}" required>
    <br><br>

    <label>Fee</label><br>
    <input type="number" step="0.01" name="fee" value="{{ old('fee') }}" required>
    <br><br>

    <label>Difficulty</label><br>
    <select name="difficulty" required>
        <option value="Easy">Easy</option>
        <option value="Medium">Medium</option>
        <option value="Hard">Hard</option>
    </select>
    <br><br>

    <label>Status</label><br>
    <select name="is_active" required>
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
    <br><br>

    <button type="submit">Save Course</button>
    <a href="{{ route('courses.index') }}">Back</a>
</form>

</body>
</html>
