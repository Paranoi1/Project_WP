<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Workspace - LMS</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Teacher Workspace ({{ $teacher->name }})</h1>
        <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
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

    <section id="courses">
        <h2>My Courses (Student Groups)</h2>
        <p>Select a course to access its subjects, publish lectures/materials, and manage assignments.</p>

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
                <a href="{{ route('teacher.courses.show', $course->crs_ID) }}" class="btn-blue">Open Course &rarr;</a>
            </div>
        @empty
            <p>No courses are available yet.</p>
        @endforelse
    </section>

    <hr>

    <section id="forums">
        <h2>Group Forums (Separate by Student Group)</h2>
        <p>Create a forum for a specific student group (e.g., СИТ 3 курс) and post announcements.</p>

        <div class="card">
            <h3>Create Forum for Student Group</h3>
            <form action="{{ route('teacher.forums.store') }}" method="POST">
                @csrf
                <label>Student Group (Course):</label><br>
                <select name="frm_course" required>
                    @foreach ($courses as $course)
                        <option value="{{ $course->crs_ID }}">{{ $course->crs_title }}</option>
                    @endforeach
                </select><br><br>

                <label>Forum Title:</label><br>
                <input type="text" name="frm_title" maxlength="100" required><br><br>

                <label>Forum Description:</label><br>
                <input type="text" name="frm_desc" maxlength="200" required><br><br>

                <button type="submit" class="btn-blue">Create Group Forum</button>
            </form>
        </div>

        <div class="card">
            <h3>Post Message to Forum</h3>
            <form action="{{ route('teacher.publications.store') }}" method="POST">
                @csrf
                <label>Select Group Forum:</label><br>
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

                <label>Post Title:</label><br>
                <input type="text" name="pbl_title" maxlength="100" required><br><br>

                <label>Content:</label><br>
                <textarea name="pbl_content" rows="3" maxlength="200" required></textarea><br><br>

                <button type="submit" class="btn-blue">Publish Post</button>
            </form>
        </div>

        <h3>Existing Group Forums</h3>
        @foreach ($courses as $course)
            @foreach ($course->forums as $forum)
                <div class="card">
                    <strong>[{{ $course->crs_title }}] {{ $forum->frm_title }}</strong>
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
    </section>
</body>
</html>