<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - LMS</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <section style="max-width: 520px; margin: 60px auto; text-align: center;">
        <h1>Learning Management System</h1>
        <p>University portal for courses, lectures, assignments, and group discussions.</p>
        <hr>
        <div class="btn-group" style="justify-content: center;">
            <a href="{{ route('login') }}" class="btn-blue">Log in</a>
            <a href="{{ route('register') }}" class="btn-gray">Register</a>
        </div>
    </section>
</body>
</html>