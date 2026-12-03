<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $course->crs_title }} - Student Portal</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <div class="btn-group">
            <a href="{{ route('student.dashboard') }}" class="btn-gray">&larr; Back to My Courses</a>
            <a href="{{ route('student.assignments.index') }}" class="btn-gray">All My Assignments</a>
        </div>
        <h1>Course: {{ $course->crs_title }}</h1>
        @if ($course->crs_description)
            <p>{{ $course->crs_description }}</p>
        @endif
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
        <h2>Course Forums</h2>
        @forelse ($course->forums as $forum)
            <div class="card">
                <h3>{{ $forum->frm_title }}</h3>
                <p><small>{{ $forum->frm_desc }}</small></p>
                <ul>
                    @forelse ($forum->publications as $pub)
                        <li>
                            <strong>{{ $pub->pbl_title }}</strong>: {{ $pub->pbl_content }}
                            <small>(by {{ $pub->user->name ?? 'User' }})</small>
                        </li>
                    @empty
                        <li>No posts yet.</li>
                    @endforelse
                </ul>

                <form method="POST" action="{{ route('student.publications.store', $forum->frm_ID) }}" class="btn-group">
                    @csrf
                    <input type="text" name="pbl_title" placeholder="Topic" maxlength="100" class="input-inline" required>
                    <input type="text" name="pbl_content" placeholder="Write a message..." maxlength="200" class="input-inline" required>
                    <button type="submit" class="btn-blue">Post</button>
                </form>
            </div>
        @empty
            <p>No forums have been created for this course yet.</p>
        @endforelse
    </section>

    <hr>

    <section>
        <h2>Subjects (Modules)</h2>
        @forelse ($course->modules as $module)
            <div class="card">
                <h3>Subject: {{ $module->mod_title }}</h3>

                <h4>Lectures &amp; Materials</h4>
                <ul>
                    @forelse ($module->lectures as $lecture)
                        @php $attendance = $lecture->attendances->first(); @endphp
                        <li>
                            <strong>{{ $lecture->lct_title }}</strong> ({{ $lecture->lct_date?->format('d.m.Y') }})
                            @if ($lecture->lct_description)
                                &mdash; {{ $lecture->lct_description }}
                            @endif
                            @if ($lecture->lct_file_path)
                                | File:
                                <a href="{{ route('student.lectures.file', $lecture->lct_ID) }}" target="_blank">View ({{ $lecture->lct_file_name }})</a> /
                                <a href="{{ route('student.lectures.file', ['lecture' => $lecture->lct_ID, 'download' => 1]) }}">Download</a>
                            @endif
                            <small>
                                [{{ $attendance ? 'Present at ' . \Carbon\Carbon::parse($attendance->atd_enteredAt)->format('H:i') : 'Not marked' }}]
                            </small>
                        </li>
                    @empty
                        <li>No lectures or materials in this subject yet.</li>
                    @endforelse
                </ul>

                <h4>Assignments</h4>
                <ul>
                    @forelse ($module->assignments as $assignment)
                        @php
                            $stAssign = $assignment->studentassignments->first();
                            $latestSub = $stAssign?->submissions->first();
                        @endphp
                        <li>
                            <strong>{{ $assignment->sgn_desc }}</strong>
                            (Deadline: {{ $assignment->sgn_deadline?->format('d.m.Y') ?? 'No deadline' }}) &mdash;
                            @if ($latestSub && $latestSub->sbm_score !== null)
                                <span class="status-ok">Graded: {{ $latestSub->sbm_score }} / {{ $assignment->sgn_maxScore }}</span>
                            @elseif ($latestSub)
                                <span class="status-ok">Submitted</span>
                            @else
                                <span class="status-bad">Not submitted</span>
                            @endif
                            <a href="{{ route('student.assignments.show', $assignment->sgn_ID) }}" class="btn-blue" style="margin-left: 8px; padding: 5px 12px;">
                                Open Assignment &rarr;
                            </a>
                        </li>
                    @empty
                        <li>No assignments in this subject yet.</li>
                    @endforelse
                </ul>
            </div>
        @empty
            <p>No subjects have been added to this course yet.</p>
        @endforelse
    </section>
</body>
</html>