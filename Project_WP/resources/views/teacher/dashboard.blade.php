<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Courses and modules ({{ $teacher->name }})</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Dashboard</a>
            <a href="{{ route('teacher.forums.index') }}" class="btn-gray">Forums &rarr;</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section>
        <h2>Courses</h2>

        @forelse ($courses as $course)
            <div class="card">
                <h3>{{ $course->crs_title }}</h3>
                @if ($course->crs_description)
                    <p>{{ $course->crs_description }}</p>
                @endif
                <p>
                    <small>
                        <strong>Subjects:</strong> {{ $course->modules->count() }} |
                        <strong>Students:</strong> {{ $course->users->filter(fn($u) => $u->role?->rl_name === 'Student')->count() }}
                    </small>
                </p>
                <a href="{{ route('teacher.courses.show', $course->crs_ID) }}" class="btn-blue">Open &rarr;</a>
            </div>
        @empty
            <p>No courses are available yet.</p>
        @endforelse
    </section>
</body>
</html>