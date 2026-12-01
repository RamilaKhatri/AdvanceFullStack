
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <title>Add Student</title>
</head>
<body>
    <h1>Add New Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <p>Name:</p>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <p>Email:</p>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <p>Phone:</p>
        <input type="text" name="phone" value="{{ old('phone') }}" required>
        @error('phone') <p>{{ $message }}</p> @enderror

        <p>Address:</p>
        <textarea name="address">{{ old('address') }}</textarea>

        <p>Date of Birth:</p>
        <input type="date" name="date_of_birth">

        <br><br>
        <button type="submit" class="btn-add">Save Student</button>
<a href="{{ route('students.index') }}">Back</a>
    </form>

    <!-- <br>
    <a href="{{ route('students.index') }}">Back</a> -->
</body>
</html>
