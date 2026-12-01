 
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Edit Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }
        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #ddd;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Student</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name"
            value="{{ old('name', $student->name) }}" required>

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email', $student->email) }}" required>

        <label>Phone</label>
        <input type="text" name="phone"
            value="{{ old('phone', $student->phone) }}" required>

        <label>Address</label>
        <textarea name="address">{{ old('address', $student->address) }}</textarea>

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth"
            value="{{ old('date_of_birth', $student->date_of_birth) }}">

        <button type="submit">Update Student</button>
    </form>

    <br><br>
    <a href="{{ route('students.index') }}">← Back to Students</a>
</div>
</body>
</html>
