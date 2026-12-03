<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $student->name }} - Submission Review</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <a href="{{ route('teacher.assignments.show', $assignment->sgn_ID) }}" class="btn-gray">
            &larr; Back to Assignment
        </a>
        <h1>Student Work Review</h1>
        <p>
            <strong>Student:</strong> {{ $student->name }} ({{ $student->email }})<br>
            <strong>Course / Subject:</strong> {{ $course->crs_title }} &mdash; {{ $module->mod_title }}<br>
            <strong>Assignment:</strong> {{ $assignment->sgn_desc }} (Max Score: {{ $assignment->sgn_maxScore }})
        </p>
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
        @forelse ($submissions as $index => $sub)
            <div class="card">
                <h3>
                    {{ $index === 0 ? 'Latest Submission' : 'Previous Attempt' }}
                    ({{ $sub->sbm_date?->format('d.m.Y H:i') }})
                </h3>

                <p><strong>Written Answer:</strong></p>
                <div class="card-inner">
                    {{ $sub->sbm_content ?: 'No text answer provided.' }}
                </div>

                <p>
                    <strong>Attached File:</strong>
                    @if ($sub->sbm_file_path)
                        {{ $sub->sbm_file_name }} &mdash;
                        <a href="{{ route('teacher.submissions.file', $sub->sbm_ID) }}" target="_blank">View File</a> |
                        <a href="{{ route('teacher.submissions.file', ['submission' => $sub->sbm_ID, 'download' => 1]) }}">Download</a>
                    @else
                        No file attached.
                    @endif
                </p>

                @if ($sub->sbm_score !== null)
                    <p>
                        <strong>Current Grade:</strong> <span class="status-ok">{{ $sub->sbm_score }} / {{ $assignment->sgn_maxScore }}</span>
                        @if ($sub->user)
                            <small>(reviewed by {{ $sub->user->name }})</small>
                        @endif
                    </p>
                @endif

                <hr>
                <form action="{{ route('teacher.submissions.grade', $sub->sbm_ID) }}" method="POST">
                    @csrf
                    <label>Grade (0 &ndash; {{ $assignment->sgn_maxScore }}):</label><br>
                    <input type="number" name="sbm_score" step="0.5" min="0" max="{{ $assignment->sgn_maxScore }}" value="{{ $sub->sbm_score }}" class="input-inline" required><br><br>

                    <label>Teacher Feedback:</label><br>
                    <textarea name="sbm_feedback" rows="3" maxlength="200" placeholder="Optional comment for student...">{{ $sub->sbm_feedback }}</textarea><br><br>

                    <button type="submit" class="btn-blue">Save Grade</button>
                </form>
            </div>
        @empty
            <p>This student has not submitted any work for this assignment yet.</p>
        @endforelse
    </section>
</body>
</html>