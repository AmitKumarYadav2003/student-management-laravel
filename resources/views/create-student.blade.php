@extends('layout')

@section('content')
    <h1>Add New Student</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/create-student" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name">
        <br>
        <label>Course:</label>
        <input type="text" name="course">
        <br>
        <button type="submit">Add Student</button>
    </form>
@endsection
// Blade view means showing the HTML form to the user. The form will send a POST request to the /create-student route when submitted. The @csrf directive is used to include a CSRF token for security purposes.