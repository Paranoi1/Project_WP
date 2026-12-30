<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LMS - Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Welcome, {{ $user->name }}!</h1>
        <p><strong>Email:</strong> {{ $user->email }} | <strong>Role:</strong> {{ $user->role->rl_name ?? 'Unassigned' }}</p>
    </div>

    <section>
        <h2>Navigation</h2>

        @if ($user->role?->rl_name === 'Admin')
            <div class="btn-group">
                <a href="{{ route('admin.classes.index') }}" class="btn-gray">Manage Courses</a>
                <a href="{{ route('admin.users.index') }}" class="btn-gray">Manage Users</a>
                <a href="{{ route('admin.enquiries.index') }}" class="btn-gray">Inquiries</a>
            </div>
        @elseif ($user->role?->rl_name === 'Teacher')
            <p>Manage courses and modules; Publish lectures and assignments; Grade assignments; Manage forums</p>
            <div class="btn-group">
                <a href="{{ route('teacher.dashboard') }}" class="btn-gray">Courses and Modules</a>
                <a href="{{ route('teacher.forums.index') }}" class="btn-gray">Forums</a>
            </div>
        @elseif ($user->role?->rl_name === 'Student')
            <p>Access forums, lectures and submit assignments.</p>
            <div class="btn-group">
                <a href="{{ route('student.dashboard') }}" class="btn-gray">Courses and Modules</a>
                <a href="{{ route('student.assignments.index') }}" class="btn-gray">Assignments</a>
                <a href="{{ route('student.schedule') }}" class="btn-gray">Schedule and Deadlines</a>
                <a href="{{ route('student.calendar') }}" class="btn-gray">Calendar</a>
            </div>
        @else
            <p>No actions are available for your current role.</p>
        @endif
    </section>

    <hr>

    <div class="btn-group">
        <a href="{{ route('profile.edit') }}" class="btn-blue">Edit Profile</a>

        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-red">Log Out</button>
        </form>
    </div>
</body>
</html>