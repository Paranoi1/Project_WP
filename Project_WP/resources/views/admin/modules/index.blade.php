<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Subjects - LMS</title>
</head>
<body>
    <div>
        <h1>Manage Subjects (Modules)</h1>
        <h2>Course: {{ $course->crs_title }}</h2>

        @if (session('success'))
            <div style="padding: 8px; background: #e6ffed; border: 1px solid #34d058; margin-bottom: 12px;">
                {{ session('success') }}
            </div>
        @endif

        <h3>Add New Subject</h3>
        <form method="POST" action="{{ route('admin.classes.modules.store', $course->crs_ID) }}">
            @csrf
            <div>
                <label for="mod_title">Subject Title (max 30 chars):</label><br>
                <input type="text" name="mod_title" id="mod_title" value="{{ old('mod_title') }}" maxlength="30" required>
                @error('mod_title')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>
            <br>
            <button type="submit">Add Subject</button>
        </form>

        <hr>

        <h3>Existing Subjects in {{ $course->crs_title }}</h3>
        @forelse ($course->modules as $module)
            <div style="border-bottom: 1px solid #eee; padding: 6px 0;">
                <strong>{{ $module->mod_title }}</strong> <small>(ID: {{ $module->mod_ID }})</small>
            </div>
        @empty
            <p>No subjects have been added to this course yet.</p>
        @endforelse

        <br>
        <a href="{{ route('admin.classes.index') }}"><button>← Back to Courses</button></a>
    </div>
</body>
</html>