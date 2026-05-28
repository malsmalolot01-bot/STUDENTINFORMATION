<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Form</title>
</head>
<body>
    <div>
        <h1>{{ isset($student) ? 'Edit Student' : 'Add Student' }}</h1>
        
        @if ($errors->any())
            <div>
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ isset($student) ? route('students.update', $student->id) : route('students.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($student))
                @method('PUT')
            @endif
            
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ isset($student) ? $student->name : old('name') }}" required>
            </div>
            
            <div>
                <label for="id_number">ID</label>
                <input type="text" id="id_number" name="id_number" value="{{ isset($student) ? $student->id_number : old('id_number') }}" required>
            </div>
            
            <div>
                <label for="birthdate">Birthdate</label>
                <input type="date" id="birthdate" name="birthdate" value="{{ isset($student) ? $student->birthdate : old('birthdate') }}" required>
            </div>
            
            <div>
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ isset($student) ? $student->email : old('email') }}" required>
            </div>
            
            <div>
                <label for="image">Profile Image</label>
                <input type="file" id="image" name="image" accept="image/*">
                @if(isset($student) && $student->image)
                    <p>Current image: {{ $student->image }}</p>
                @endif
            </div>
            
            <div>
                <button type="submit">{{ isset($student) ? 'Update' : 'Submit' }}</button>
                <a href="{{ route('students.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
