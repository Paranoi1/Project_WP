<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Subjects - {{ $course->crs_title }}</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Subjects (Modules): {{ $course->crs_title }}</h1>
        <div class="btn-group">
            <a href="{{ route('admin.classes.index') }}" class="btn-gray">&larr; Back to Courses</a>
            <a href="{{ route('admin.classes.modules.manage', $course->crs_ID) }}" class="btn-gray">Edit / Delete Subjects</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <section>
        <h2>Add New Subject</h2>
        <form method="POST" action="{{ route('admin.classes.modules.store', $course->crs_ID) }}">
            @csrf
            <label for="mod_title">Subject Title (max 30 chars):</label><br>
            <input type="text" name="mod_title" id="mod_title" value="{{ old('mod_title') }}" maxlength="30" required>
            @error('mod_title')
                <p class="status-bad">{{ $message }}</p>
            @enderror
            <br><br>
            <button type="submit" class="btn-blue">Add Subject</button>
        </form>
    </section>

    <hr>

    <section>
        <h2>Existing Subjects in {{ $course->crs_title }}</h2>
        @forelse ($course->modules as $module)
            <div class="card">
                <strong>{{ $module->mod_title }}</strong> <small>(ID: {{ $module->mod_ID }})</small>
            </div>
        @empty
            <p>No subjects have been added to this course yet.</p>
        @endforelse
    </section>
</body>
</html>