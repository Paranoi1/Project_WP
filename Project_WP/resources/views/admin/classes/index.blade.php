<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses &amp; Subjects - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Manage Courses &amp; Subjects</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="btn-gray">Go to Users &amp; Enrollments &rarr;</a>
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
        <h2>Create New Course (Academic Group / Stream)</h2>
        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf
            <label for="crs_title">Course Name (e.g., СИТ 3 курс):</label><br>
            <input type="text" name="crs_title" id="crs_title" value="{{ old('crs_title') }}" maxlength="100" required><br><br>

            <label for="crs_description">Description:</label><br>
            <textarea name="crs_description" id="crs_description" rows="3" maxlength="255">{{ old('crs_description') }}</textarea><br><br>

            <button type="submit" class="btn-blue">Create Course</button>
        </form>
    </section>

    <hr>

    <section>
        <h2>Existing Courses</h2>
        @forelse ($courses as $course)
            <div class="card">
                <h3>{{ $course->crs_title }}</h3>
                @if ($course->crs_description)
                    <p>{{ $course->crs_description }}</p>
                @endif
                <p><small><strong>Subjects:</strong> {{ $course->modules->pluck('mod_title')->join(', ') ?: 'None' }}</small></p>
                <p><small><strong>Enrolled:</strong> {{ $course->users->pluck('name')->join(', ') ?: 'No users enrolled' }}</small></p>
                <div class="btn-group">
                    <a href="{{ route('admin.classes.modules.index', $course->crs_ID) }}" class="btn-blue">Manage Subjects (Modules)</a>
                    <a href="{{ route('admin.classes.users.index', $course->crs_ID) }}" class="btn-gray">Manage Course Members</a>
                </div>
            </div>
        @empty
            <p>No courses have been created yet.</p>
        @endforelse
    </section>
</body>
</html>