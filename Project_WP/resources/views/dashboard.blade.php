<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LMS - Dashboard</title>
</head>
<body>
    <h1>Welcome, {{ $user->name }}!</h1>
    <p>Email: {{ $user->email }} | Role: <strong>{{ $user->role->rl_name ?? 'Unassigned' }}</strong></p>
    <hr>

    <h2>Your Workspace</h2>

    @if ($user->role?->rl_name === 'Admin')
        <p>Manage courses (academic streams), subjects (modules), user accounts, and enrollments.</p>
        <a href="{{ route('admin.classes.index') }}#courses">
            <button>Manage Courses &amp; Subjects</button>
        </a>
        <a href="{{ route('admin.classes.index') }}#users">
            <button>Manage Users &amp; Enrollments</button>
        </a>
    @elseif ($user->role?->rl_name === 'Teacher')
        <p>Manage subject lectures and assignments, course-wide forums, grading, and attendance.</p>
        <a href="{{ route('teacher.dashboard') }}?tab=lectures">
            <button>Manage Subjects &amp; Forums</button>
        </a>
        <a href="{{ route('teacher.dashboard') }}?tab=submissions">
            <button>Grade Submissions</button>
        </a>
        <a href="{{ route('teacher.dashboard') }}?tab=attendance">
            <button>Track Attendance</button>
        </a>
    @elseif ($user->role?->rl_name === 'Student')
        <p>Access your course forums, subject lectures, and submit assignments.</p>
        <a href="{{ route('student.dashboard') }}?tab=courses">
            <button>My Courses &amp; Subjects</button>
        </a>
        <a href="{{ route('student.dashboard') }}?tab=assignments">
            <button>My Assignments</button>
        </a>
        <a href="{{ route('student.dashboard') }}?tab=calendar">
            <button>Schedule &amp; Calendar</button>
        </a>
        <a href="{{ route('student.calendar') }}">
        <button>My Calendar</button>
        </a>
    @else
        <p>No actions are available for your current role.</p>
    @endif

    <hr>

    <a href="{{ route('profile.edit') }}">
        <button>Edit Profile</button>
    </a>

    <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 8px;">
        @csrf
        <button type="submit">Log Out</button>
    </form>
</body>
</html>