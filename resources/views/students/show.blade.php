<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
</head>
<body>
    <div>
        <h1>Student Details</h1>
        
        @if($student->image)
            <img src="{{ asset('images/' . $student->image) }}" alt="{{ $student->name }}" width="200" height="200">
        @endif
        
        <div>
            <h3>Name</h3>
            <p>{{ $student->name }}</p>
        </div>
        
        <div>
            <h3>Student ID</h3>
            <p>{{ $student->id_number }}</p>
        </div>
        
        <div>
            <h3>Birthdate</h3>
            <p>{{ $student->birthdate }}</p>
        </div>
        
        <div>
            <h3>Email Address</h3>
            <p>{{ $student->email }}</p>
        </div>
        
        <div>
            <a href="{{ route('students.edit', $student->id) }}">Edit</a>
            <a href="{{ route('students.index') }}">Back to List</a>
        </div>
    </div>
</body>
</html>
