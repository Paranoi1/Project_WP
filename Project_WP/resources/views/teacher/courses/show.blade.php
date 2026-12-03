<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $course->crs_title }} - Teacher</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <a href="{{ route('teacher.dashboard') }}" class="btn-gray">&larr; Back to My Courses</a>
        <h1>Course: {{ $course->crs_title }}</h1>
        @if ($course->crs_description)
            <p>{{ $course->crs_description }}</p>
        @endif
    </div>

    <section>
        <h2>Subjects (Modules) in This Course</h2>
        <p>Open a subject to add lectures, materials, and assignments.</p>

        @forelse ($course->modules as $module)
            <div class="card">
                <h3>{{ $module->mod_title }}</h3>
                <p>
                    <small>
                        <strong>Lectures &amp; Materials:</strong> {{ $module->lectures->count() }} |
                        <strong>Assignments:</strong> {{ $module->assignments->count() }}
                    </small>
                </p>
                <div class="btn-group">
                    <a href="{{ route('teacher.subjects.show', [$course->crs_ID, $module->mod_ID]) }}" class="btn-blue">
                        Open Subject (Lectures &amp; Materials)
                    </a>
                    <a href="{{ route('teacher.subjects.assignments', [$course->crs_ID, $module->mod_ID]) }}" class="btn-gray">
                        Subject Assignments ({{ $module->assignments->count() }})
                    </a>
                </div>
            </div>
        @empty
            <p>No subjects have been added to this course yet. Ask an Admin to add subjects to this course.</p>
        @endforelse
    </section>
</body>
</html>