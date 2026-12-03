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
        <h2>Your Workspace</h2>

        @if ($user->role?->rl_name === 'Admin')
            <p>Manage courses (academic streams), subjects (modules), user accounts, and enrollments.</p>
            <div class="btn-group">
                <a href="{{ route('admin.classes.index') }}" class="btn-blue">Manage Courses &amp; Subjects</a>
                <a href="{{ route('admin.users.index') }}" class="btn-blue">Manage Users &amp; Enrollments</a>
            </div>
        @elseif ($user->role?->rl_name === 'Teacher')
            <p>Access your courses and subjects, publish lectures and assignments, grade student work, and manage group forums.</p>
            <div class="btn-group">
                <a href="{{ route('teacher.dashboard') }}" class="btn-blue">My Courses &amp; Subjects</a>
                <a href="{{ route('teacher.dashboard') }}#forums" class="btn-gray">Group Forums</a>
            </div>
        @elseif ($user->role?->rl_name === 'Student')
            <p>Access your course forums, subject lectures, and submit assignments.</p>
            <div class="btn-group">
                <a href="{{ route('student.dashboard') }}?tab=courses" class="btn-blue">My Courses &amp; Subjects</a>
                <a href="{{ route('student.dashboard') }}?tab=assignments" class="btn-blue">My Assignments</a>
                <a href="{{ route('student.dashboard') }}?tab=calendar" class="btn-gray">Schedule &amp; Deadlines</a>
                <a href="{{ route('student.calendar') }}" class="btn-gray">My Calendar</a>
            </div>
        @else
            <p>No actions are available for your current role.</p>
        @endif
    </section>

    <hr>

    <div class="btn-group">
        <a href="{{ route('profile.edit') }}" class="btn-gray">Edit Profile</a>

        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-red">Log Out</button>
        </form>
    </div>
</body>
</html>