<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forums</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Forums ({{ $teacher->name }})</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Dashboard</a>
            <a href="{{ route('teacher.dashboard') }}" class="btn-gray">Courses and Modules &rarr;</a>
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
        <h2>Create Forum</h2>
        <form action="{{ route('teacher.forums.store') }}" method="POST">
            @csrf
            <label>Course:</label><br>
            <select name="frm_course" required>
                @foreach ($courses as $course)
                    <option value="{{ $course->crs_ID }}">{{ $course->crs_title }}</option>
                @endforeach
            </select><br><br>

            <label>Title:</label><br>
            <input type="text" name="frm_title" maxlength="100" required><br><br>

            <label>Description:</label><br>
            <input type="text" name="frm_desc" maxlength="200" required><br><br>

            <button type="submit" class="btn-blue">Create Forum</button>
        </form>
    </section>

    <section>
        <h2>Post Message to a Forum</h2>
        <form action="{{ route('teacher.publications.store') }}" method="POST">
            @csrf
            <label>Forum:</label><br>
            <select name="pbl_forum" required>
                @foreach ($courses as $course)
                    @if ($course->forums->isNotEmpty())
                        <optgroup label="{{ $course->crs_title }}">
                            @foreach ($course->forums as $forum)
                                <option value="{{ $forum->frm_ID }}">{{ $forum->frm_title }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select><br><br>

            <label>Title:</label><br>
            <input type="text" name="pbl_title" maxlength="100" required><br><br>

            <label>Content:</label><br>
            <textarea name="pbl_content" rows="3" maxlength="200" required></textarea><br><br>

            <button type="submit" class="btn-blue">Publish Post</button>
        </form>
    </section>

    <hr>

    <section>
        <h2>Existing Forums</h2>
        @php $hasForums = false; @endphp
        @foreach ($courses as $course)
            @foreach ($course->forums as $forum)
                @php $hasForums = true; @endphp
                <div class="card">
                    <h3>[{{ $course->crs_title }}] {{ $forum->frm_title }}</h3>
                    <p><small>{{ $forum->frm_desc }}</small></p>
                    <ul>
                        @forelse ($forum->publications as $pub)
                            <li><strong>{{ $pub->pbl_title }}</strong>: {{ $pub->pbl_content }} <small>(by {{ $pub->user->name ?? 'User' }})</small></li>
                        @empty
                            <li>No posts yet.</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        @endforeach

        @if (!$hasForums)
            <p>No group forums have been created yet.</p>
        @endif
    </section>
</body>
</html>