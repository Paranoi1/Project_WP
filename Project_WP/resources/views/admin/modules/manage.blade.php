<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit / Delete Subjects - {{ $course->crs_title }}</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Edit / Delete Subjects: {{ $course->crs_title }}</h1>
        <a href="{{ route('admin.classes.modules.index', $course->crs_ID) }}" class="btn-gray">&larr; Back to Subjects</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <section>
        @forelse ($course->modules as $module)
            <div class="card">
                <form method="POST"
                      action="{{ route('admin.classes.modules.update', [$course->crs_ID, $module->mod_ID]) }}">
                    @csrf
                    @method('PUT')
                    <label>Subject #{{ $module->mod_ID }}:</label><br>
                    <div class="btn-group">
                        <input type="text" name="mod_title" value="{{ $module->mod_title }}" maxlength="30" class="input-inline" required>
                        <button type="submit" class="btn-blue">Save Changes</button>
                    </div>
                    @error('mod_title')
                        <p class="status-bad">{{ $message }}</p>
                    @enderror
                </form>

                <form method="POST"
                      action="{{ route('admin.classes.modules.destroy', [$course->crs_ID, $module->mod_ID]) }}"
                      onsubmit="return confirm('Are you sure you want to delete this subject?')"
                      style="margin-top: 10px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-red">Delete Subject</button>
                </form>
            </div>
        @empty
            <p>This course doesn't have any subjects yet.</p>
        @endforelse
    </section>
</body>
</html>