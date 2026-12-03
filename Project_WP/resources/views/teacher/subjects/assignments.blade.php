<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignments - {{ $module->mod_title }}</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <a href="{{ route('teacher.subjects.show', [$course->crs_ID, $module->mod_ID]) }}" class="btn-gray">
            &larr; Back to Subject ({{ $module->mod_title }})
        </a>
        <h1>Assignments: {{ $module->mod_title }}</h1>
        <p><strong>Course / Group:</strong> {{ $course->crs_title }}</p>
    </div>

    <section>
        @forelse ($module->assignments as $assignment)
            @php
                $submittedCount = $assignment->studentassignments
                    ->filter(fn($sa) => $sa->submissions->isNotEmpty())
                    ->count();
            @endphp
            <div class="card">
            <h3>{{ $assignment->sgn_desc }}</h3>
            @if ($assignment->sgn_file_path)
                <p>
                    <strong>Task File:</strong> {{ $assignment->sgn_file_name }} &mdash;
                    <a href="{{ route('teacher.assignments.file', $assignment->sgn_ID) }}" target="_blank">View File</a> |
                    <a href="{{ route('teacher.assignments.file', ['assignment' => $assignment->sgn_ID, 'download' => 1]) }}">Download</a>
                </p>
            @endif
            <p>
                <strong>Deadline:</strong> {{ $assignment->sgn_deadline?->format('d.m.Y') ?? 'No deadline' }} |
                <strong>Max Score:</strong> {{ $assignment->sgn_maxScore }} |
                <strong>Submitted:</strong> {{ $submittedCount }} / {{ $totalStudents }} students
            </p>
            <a href="{{ route('teacher.assignments.show', $assignment->sgn_ID) }}" class="btn-blue">
                Open Assignment &rarr;
            </a>
        </div>
        @empty
            <p>No assignments have been created for this subject yet.</p>
        @endforelse
    </section>
</body>
</html>