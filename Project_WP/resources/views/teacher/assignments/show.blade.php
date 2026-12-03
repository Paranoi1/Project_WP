<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment Details - {{ $module->mod_title }}</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <a href="{{ route('teacher.subjects.assignments', [$course->crs_ID, $module->mod_ID]) }}" class="btn-gray">
            &larr; Back to Subject Assignments
        </a>
        <h1>Assignment Details</h1>
    </div>

    <section>
        <div class="card">
            <p><strong>Course / Group:</strong> {{ $course->crs_title }} &mdash; <strong>Subject:</strong> {{ $module->mod_title }}</p>
            <p><strong>Task Description:</strong> {{ $assignment->sgn_desc }}</p>
            @if ($assignment->sgn_file_path)
                <p>
                    <strong>Task Attachment:</strong> {{ $assignment->sgn_file_name }} &mdash;
                    <a href="{{ route('teacher.assignments.file', $assignment->sgn_ID) }}" target="_blank">View File</a> |
                    <a href="{{ route('teacher.assignments.file', ['assignment' => $assignment->sgn_ID, 'download' => 1]) }}">Download</a>
                </p>
            @endif
            <p>
                <strong>Deadline:</strong> {{ $assignment->sgn_deadline?->format('d.m.Y') ?? 'No deadline' }} |
                <strong>Max Score:</strong> {{ $assignment->sgn_maxScore }}
            </p>
        </div>
    </section>

    <hr>

    <section>
        <h2>Student Submissions Status ({{ $studentStatuses->count() }} students)</h2>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Submitted At</th>
                    <th>Grade</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($studentStatuses as $row)
                    @php
                        $student = $row['student'];
                        $sub = $row['submission'];
                    @endphp
                    <tr>
                        <td><strong>{{ $student->name }}</strong></td>
                        <td>{{ $student->email }}</td>
                        <td>
                            @if ($row['submitted'])
                                <span class="status-ok">Submitted</span>
                            @else
                                <span class="status-bad">Not submitted</span>
                            @endif
                        </td>
                        <td>{{ $sub?->sbm_date?->format('d.m.Y H:i') ?? '—' }}</td>
                        <td>
                            @if ($sub && $sub->sbm_score !== null)
                                <strong>{{ $sub->sbm_score }} / {{ $assignment->sgn_maxScore }}</strong>
                            @elseif ($row['submitted'])
                                <em>Not graded yet</em>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if ($row['submitted'])
                                <a href="{{ route('teacher.assignments.student', [$assignment->sgn_ID, $student->id]) }}" class="btn-blue">
                                    Open Student Work &amp; Grade &rarr;
                                </a>
                            @else
                                <small>Waiting for submission</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No students enrolled in this course.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</body>
</html>