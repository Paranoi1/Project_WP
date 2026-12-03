<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment - {{ $module->mod_title }}</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <div class="btn-group">
            <a href="{{ route('student.courses.show', $course->crs_ID) }}" class="btn-gray">
                &larr; Back to Course ({{ $course->crs_title }})
            </a>
            <a href="{{ route('student.assignments.index') }}" class="btn-gray">
                All My Assignments
            </a>
        </div>
        <h1>Assignment Details</h1>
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
        <div class="card">
            <p><strong>Course / Subject:</strong> {{ $course->crs_title }} &mdash; {{ $module->mod_title }}</p>
            <p><strong>Task Description:</strong> {{ $assignment->sgn_desc }}</p>
            @if ($assignment->sgn_file_path)
                <p>
                    <strong>Task Attachment:</strong> {{ $assignment->sgn_file_name }} &mdash;
                    <a href="{{ route('student.assignments.file', $assignment->sgn_ID) }}" target="_blank">View File</a> |
                    <a href="{{ route('student.assignments.file', ['assignment' => $assignment->sgn_ID, 'download' => 1]) }}">Download</a>
                </p>
            @endif
            <p>
                <strong>Deadline:</strong> {{ $assignment->sgn_deadline?->format('d.m.Y') ?? 'No deadline' }} |
                <strong>Max Score:</strong> {{ $assignment->sgn_maxScore }}
            </p>
        </div>
    </section>

    @if ($submissions->isEmpty())
        <section>
            <h2>Submit Your Work</h2>
            <form method="POST" action="{{ route('student.assignments.submit', $assignment->sgn_ID) }}" enctype="multipart/form-data">
                @csrf
                <label>Your Solution / Comment:</label><br>
                <textarea name="sbm_content" rows="4" maxlength="2000" placeholder="Write your answer or notes...">{{ old('sbm_content') }}</textarea><br><br>

                <label>Attach File (optional, max 10 MB):</label><br>
                <input type="file" name="sbm_file"><br><br>

                <button type="submit" class="btn-blue">Submit Work</button>
            </form>
        </section>
    @endif

    <hr>

    <section>
        <h2>Your Submissions ({{ $submissions->count() }})</h2>
        @forelse ($submissions as $sub)
            <div class="card">
                <p><strong>Submitted At:</strong> {{ $sub->sbm_date?->format('d.m.Y H:i') }}</p>

                <p><strong>Your Answer:</strong></p>
                <div class="card-inner">
                    {{ $sub->sbm_content ?: 'No text answer provided.' }}
                </div>

                @if ($sub->sbm_file_path)
                    <p>
                        <strong>Attached File:</strong> {{ $sub->sbm_file_name }} &mdash;
                        <a href="{{ route('student.submissions.file', $sub->sbm_ID) }}" target="_blank">View File</a> |
                        <a href="{{ route('student.submissions.file', ['submission' => $sub->sbm_ID, 'download' => 1]) }}">Download</a>
                    </p>
                @endif

                <p>
                    <strong>Grade:</strong>
                    @if ($sub->sbm_score !== null)
                        <span class="status-ok">{{ $sub->sbm_score }} / {{ $assignment->sgn_maxScore }}</span>
                        @if ($sub->user)
                            <small>(reviewed by {{ $sub->user->name }})</small>
                        @endif
                    @else
                        <em>Submitted for review (not graded yet)</em>
                    @endif
                </p>

                @if ($sub->sbm_feedback)
                    <p><strong>Teacher Feedback:</strong> {{ $sub->sbm_feedback }}</p>
                @endif
            </div>
        @empty
            <p>You have not submitted any work for this assignment yet.</p>
        @endforelse
    </section>
</body>
</html>