<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <form action="/student/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>Name:</label>
        <input type="text" name="name" value="{{ $student->name }}">
        <br>
        <label>Course:</label>
        <input type="text" name="course" value="{{ $student->course }}">
        <br>
        <button type="submit">Update Student</button>
    </form>
</body>
</html>