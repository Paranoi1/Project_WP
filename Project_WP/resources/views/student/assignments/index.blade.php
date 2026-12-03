<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Assignments - Student Portal</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>My Assignments ({{ $assignments->count() }})</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
            <a href="{{ route('student.dashboard') }}" class="btn-gray">My Courses</a>
            <a href="{{ route('student.assignments.index') }}" class="btn-blue">My Assignments</a>
            <a href="{{ route('student.schedule') }}" class="btn-gray">Schedule &amp; Deadlines</a>
            <a href="{{ route('student.calendar') }}" class="btn-gray">My Calendar &rarr;</a>
        </div>
    </div>

    <section>
        @forelse ($assignments as $item)
            @php
                $assignment = $item['assignment'];
                $course = $item['course'];
                $module = $item['module'];
                $sub = $item['submission'];
            @endphp
            <div class="card">
                <h3>{{ $course->crs_title }} &mdash; {{ $module->mod_title }}</h3>
                <p>{{ $assignment->sgn_desc }}</p>
                <p>
                    <strong>Deadline:</strong> {{ $assignment->sgn_deadline?->format('d.m.Y') ?? 'No deadline' }} |
                    <strong>Max Score:</strong> {{ $assignment->sgn_maxScore }} |
                    <strong>Status:</strong>
                    @if ($sub && $sub->sbm_score !== null)
                        <span class="status-ok">Graded ({{ $sub->sbm_score }} / {{ $assignment->sgn_maxScore }})</span>
                    @elseif ($item['submitted'])
                        <span class="status-ok">Submitted</span>
                    @else
                        <span class="status-bad">Not submitted</span>
                    @endif
                </p>
                <a href="{{ route('student.assignments.show', $assignment->sgn_ID) }}" class="btn-blue">
                    Open Assignment &rarr;
                </a>
            </div>
        @empty
            <p>You have no assignments yet.</p>
        @endforelse
    </section>
</body>
</html>