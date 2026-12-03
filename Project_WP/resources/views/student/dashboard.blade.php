<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Courses - Student Portal</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Student Portal ({{ $user->name }})</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
            <a href="{{ route('student.dashboard') }}" class="btn-blue">My Courses</a>
            <a href="{{ route('student.assignments.index') }}" class="btn-gray">My Assignments</a>
            <a href="{{ route('student.schedule') }}" class="btn-gray">Schedule &amp; Deadlines</a>
            <a href="{{ route('student.calendar') }}" class="btn-gray">My Calendar &rarr;</a>
        </div>
    </div>

    <section>
        <h2>My Enrolled Courses ({{ $courses->count() }})</h2>
        @forelse ($courses as $course)
            <div class="card">
                <h3>{{ $course->crs_title }}</h3>
                @if ($course->crs_description)
                    <p>{{ $course->crs_description }}</p>
                @endif
                <p>
                    <small>
                        <strong>Subjects:</strong> {{ $course->modules->count() }} |
                        <strong>Forums:</strong> {{ $course->forums->count() }}
                        @if ($course->pivot?->enr_date)
                            | <strong>Enrolled:</strong> {{ \Carbon\Carbon::parse($course->pivot->enr_date)->format('d.m.Y') }}
                        @endif
                    </small>
                </p>
                <a href="{{ route('student.courses.show', $course->crs_ID) }}" class="btn-blue">Open Course &rarr;</a>
            </div>
        @empty
            <p>You are not enrolled in any courses yet.</p>
        @endforelse
    </section>
</body>
</html>