<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $module->mod_title }} ({{ $course->crs_title }}) - Teacher</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <div class="btn-group">
            <a href="{{ route('teacher.courses.show', $course->crs_ID) }}" class="btn-gray">
                &larr; Back to Course ({{ $course->crs_title }})
            </a>
            <a href="{{ route('teacher.subjects.assignments', [$course->crs_ID, $module->mod_ID]) }}" class="btn-blue">
                Go to Subject Assignments ({{ $module->assignments->count() }}) &rarr;
            </a>
        </div>
        <h1>Subject: {{ $module->mod_title }}</h1>
        <p><strong>Course / Group:</strong> {{ $course->crs_title }}</p>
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
        <h2>Add Lecture / Material to "{{ $module->mod_title }}"</h2>
        <form action="{{ route('teacher.lectures.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="lct_module" value="{{ $module->mod_ID }}">

            <label>Title (max 100 chars):</label><br>
            <input type="text" name="lct_title" value="{{ old('lct_title') }}" maxlength="100" required><br><br>

            <label>Description / Material Notes (optional if file attached):</label><br>
            <textarea name="lct_description" rows="3" maxlength="2000">{{ old('lct_description') }}</textarea><br><br>

            <label>Attach Material File (PDF, DOCX, slides, etc., max 20 MB):</label><br>
            <input type="file" name="lct_file"><br><br>

            <label>Date (today or future):</label><br>
            <input type="date" name="lct_date" value="{{ old('lct_date', now()->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" required><br><br>

            <button type="submit" class="btn-blue">Add Lecture / Material</button>
        </form>
    </section>

    <section>
        <h2>Create Assignment in "{{ $module->mod_title }}"</h2>
        <form action="{{ route('teacher.assignments.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="sgn_module" value="{{ $module->mod_ID }}">

            <label>Assignment Title / Description:</label><br>
            <textarea name="sgn_desc" rows="3" maxlength="200" required>{{ old('sgn_desc') }}</textarea><br><br>

            <label>Attach Task File (optional, PDF, DOCX, ZIP, etc., max 20 MB):</label><br>
            <input type="file" name="sgn_file"><br><br>

            <label>Deadline (today or future):</label><br>
            <input type="date" name="sgn_deadline" value="{{ old('sgn_deadline') }}" min="{{ now()->format('Y-m-d') }}" required><br><br>

            <label>Max Score:</label><br>
            <input type="number" name="sgn_maxScore" value="{{ old('sgn_maxScore', 100) }}" min="1" max="1000" required><br><br>

            <button type="submit" class="btn-blue">Publish Assignment</button>
        </form>
    </section>

    <hr>

    <section>
        <h2>Lectures &amp; Materials in "{{ $module->mod_title }}"</h2>
        @forelse ($module->lectures as $lecture)
            @php $attMap = $lecture->attendances->keyBy('atd_student'); @endphp
            <div class="card">
                <h3>{{ $lecture->lct_title }} ({{ $lecture->lct_date?->format('d.m.Y') }})</h3>
                @if ($lecture->lct_description)
                    <p>{{ $lecture->lct_description }}</p>
                @endif
                @if ($lecture->lct_file_path)
                    <p>
                        <strong>Attached File:</strong> {{ $lecture->lct_file_name }} &mdash;
                        <a href="{{ route('teacher.lectures.file', $lecture->lct_ID) }}" target="_blank">View File</a> |
                        <a href="{{ route('teacher.lectures.file', ['lecture' => $lecture->lct_ID, 'download' => 1]) }}">Download</a>
                    </p>
                @endif

                <details>
                    <summary>Attendance ({{ $lecture->attendances->count() }} / {{ $students->count() }} present)</summary>
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                @php $rec = $attMap->get($student->id); @endphp
                                <tr>
                                    <td><strong>{{ $student->name }}</strong></td>
                                    <td>
                                        @if ($rec)
                                            <span class="status-ok">Present ({{ \Carbon\Carbon::parse($rec->atd_enteredAt)->format('H:i') }})</span>
                                        @else
                                            <span class="status-bad">Absent</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($rec)
                                            <form action="{{ route('teacher.attendances.destroy', $rec->atd_ID) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-red">Remove</button>
                                            </form>
                                        @else
                                            <form action="{{ route('teacher.attendances.store') }}" method="POST" class="btn-group">
                                                @csrf
                                                <input type="hidden" name="atd_lecture" value="{{ $lecture->lct_ID }}">
                                                <input type="hidden" name="atd_student" value="{{ $student->id }}">
                                                <input type="time" name="atd_enteredAt" value="{{ now()->format('H:i') }}" class="input-inline" required>
                                                <button type="submit" class="btn-blue">Mark Present</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">No students enrolled in this course.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </details>
            </div>
        @empty
            <p>No lectures or materials added to this subject yet.</p>
        @endforelse
    </section>
</body>
</html>