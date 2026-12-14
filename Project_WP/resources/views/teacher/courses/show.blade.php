<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $course->crs_title }} Course</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <a href="{{ route('teacher.dashboard') }}" class="btn-gray">&larr; Courses</a>
        <h1>Course: {{ $course->crs_title }}</h1>
        @if ($course->crs_description)
            <p>{{ $course->crs_description }}</p>
        @endif
    </div>

    <section>
        <h2>Modules</h2>

        @forelse ($course->modules as $module)
            <div class="card">
                <h3>{{ $module->mod_title }}</h3>
                <p>
                    <small>
                        <strong>Lectures</strong> {{ $module->lectures->count() }} |
                        <strong>Assignments:</strong> {{ $module->assignments->count() }}
                    </small>
                </p>
                <div class="btn-group">
                    <a href="{{ route('teacher.subjects.show', [$course->crs_ID, $module->mod_ID]) }}" class="btn-blue">
                        Manage content
                    </a>
                    <a href="{{ route('teacher.subjects.assignments', [$course->crs_ID, $module->mod_ID]) }}" class="btn-gray">
                        Manage Assignments ({{ $module->assignments->count() }})
                    </a>
                </div>
            </div>
        @empty
            <p>No modules have been added to this course yet</p>
        @endforelse
    </section>
</body>
</html>