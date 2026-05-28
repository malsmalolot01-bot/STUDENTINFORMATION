<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
</head>
<body>
    <div>
        <h1>Student Information</h1>
        
        @if(session('success'))
            <div>
                {{ session('success') }}
            </div>
        @endif
        
        <a href="{{ route('students.create') }}">Add New Student</a>
        
        @if($students->isEmpty())
            <div>
                No students found. <a href="{{ route('students.create') }}">Add one now</a>
            </div>
        @else
            <table border="1">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Birthdate</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>
                                @if($student->image)
                                    <img src="{{ asset('images/' . $student->image) }}" alt="{{ $student->name }}" width="60" height="60">
                                @else
                                    <span>No image</span>
                                @endif
                            </td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->id_number }}</td>
                            <td>{{ $student->birthdate }}</td>
                            <td>{{ $student->email }}</td>
                            <td>
                                <div>
                                    <a href="{{ route('students.show', $student->id) }}">View</a>
                                    <a href="{{ route('students.edit', $student->id) }}">Edit</a>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>
