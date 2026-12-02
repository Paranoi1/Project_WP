<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Workspace - LMS</title>
</head>
<body>
    <nav>
        <h2>Teacher Workspace ({{ $teacher->name }})</h2>
        <a href="{{ route('dashboard') }}"><button>← Back to Dashboard</button></a>
        <ul>
            <li><button onclick="switchTeacherTab('lectures')">Subject Lectures</button></li>
            <li><button onclick="switchTeacherTab('assignments')">Subject Assignments</button></li>
            <li><button onclick="switchTeacherTab('forums')">Course Forums &amp; Posts</button></li>
            <li><button onclick="switchTeacherTab('submissions')">Grade Submissions</button></li>
            <li><button onclick="switchTeacherTab('attendance')">Track Attendance</button></li>
        </ul>
    </nav>
    <hr>

    @if (session('success'))
        <div style="padding: 10px; background: #e6ffed; border: 1px solid #34d058; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding: 10px; background: #ffeef0; border: 1px solid #d73a49; margin-bottom: 16px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <main>
        <section id="teacher-tab-lectures">
            <h1>Add Lecture to Subject (Module)</h1>
            <form action="{{ route('teacher.lectures.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label>Course / Subject:</label><br>
                <select name="lct_module" required>
                    @foreach ($courses as $course)
                        <optgroup label="{{ $course->crs_title }}">
                            @foreach ($course->modules as $module)
                                <option value="{{ $module->mod_ID }}">{{ $module->mod_title }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select><br><br>

                <label>Lecture Title (max 100 chars):</label><br>
                <input type="text" name="lct_title" maxlength="100" required><br><br>

                <label>Description / Material Notes (optional if file attached):</label><br>
                <textarea name="lct_description" rows="3" cols="50" maxlength="2000"></textarea><br><br>

                <label>Attach Lecture File (PDF, DOCX, slides, etc., max 20 MB):</label><br>
                <input type="file" name="lct_file"><br><br>

                <label>Date:</label><br>
                <input type="date" name="lct_date" required><br><br>

                <button type="submit">Add Lecture</button>
            </form>

            <hr>
            <h3>Existing Subject Lectures</h3>
            @foreach ($courses as $course)
                @foreach ($course->modules as $module)
                    @foreach ($module->lectures as $lecture)
                        <div style="border-bottom: 1px solid #ddd; padding: 8px 0;">
                            <strong>[{{ $course->crs_title }} — {{ $module->mod_title }}] {{ $lecture->lct_title }}</strong>
                            ({{ $lecture->lct_date?->format('d.m.Y') }})
                            @if ($lecture->lct_description)
                                <p>{{ $lecture->lct_description }}</p>
                            @endif
                            @if ($lecture->lct_file_path)
                                <p>
                                    <strong>File:</strong> {{ $lecture->lct_file_name }} —
                                    <a href="{{ route('teacher.lectures.file', $lecture->lct_ID) }}" target="_blank">View File</a> |
                                    <a href="{{ route('teacher.lectures.file', ['lecture' => $lecture->lct_ID, 'download' => 1]) }}">Download</a>
                                </p>
                            @endif
                        </div>
                    @endforeach
                @endforeach
            @endforeach
        </section>
        
        <section id="teacher-tab-assignments" style="display: none;">
            <h1>Create Assignment in Subject (Module)</h1>
            <form action="{{ route('teacher.assignments.store') }}" method="POST">
                @csrf
                <label>Course / Subject:</label><br>
                <select name="sgn_module" required>
                    @foreach ($courses as $course)
                        <optgroup label="{{ $course->crs_title }}">
                            @foreach ($course->modules as $module)
                                <option value="{{ $module->mod_ID }}">{{ $module->mod_title }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select><br><br>

                <label>Assignment Description:</label><br>
                <textarea name="sgn_desc" rows="3" cols="50" maxlength="200" required></textarea><br><br>

                <label>Deadline:</label><br>
                <input type="date" name="sgn_deadline" required><br><br>

                <label>Max Score:</label><br>
                <input type="number" name="sgn_maxScore" value="100" min="1" max="1000" required><br><br>

                <button type="submit">Publish Assignment</button>
            </form>
        </section>

        <section id="teacher-tab-forums" style="display: none;">
            <h1>Course Forums &amp; Publications</h1>

            <h3>Create Forum for a Course</h3>
            <form action="{{ route('teacher.forums.store') }}" method="POST">
                @csrf
                <label>Select Course:</label><br>
                <select name="frm_course" required>
                    @foreach ($courses as $course)
                        <option value="{{ $course->crs_ID }}">{{ $course->crs_title }}</option>
                    @endforeach
                </select><br><br>

                <label>Forum Title:</label><br>
                <input type="text" name="frm_title" maxlength="100" required><br><br>

                <label>Forum Description:</label><br>
                <input type="text" name="frm_desc" maxlength="200" required><br><br>

                <button type="submit">Create Course Forum</button>
            </form>

            <hr>
            <h3>Post Publication to Course Forum</h3>
            <form action="{{ route('teacher.publications.store') }}" method="POST">
                @csrf
                <label>Course Forum:</label><br>
                <select name="pbl_forum" required>
                    @foreach ($courses as $course)
                        <optgroup label="{{ $course->crs_title }}">
                            @foreach ($course->forums as $forum)
                                <option value="{{ $forum->frm_ID }}">{{ $forum->frm_title }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select><br><br>

                <label>Post Title:</label><br>
                <input type="text" name="pbl_title" maxlength="100" required><br><br>

                <label>Content:</label><br>
                <textarea name="pbl_content" rows="3" cols="50" maxlength="200" required></textarea><br><br>

                <button type="submit">Publish Post</button>
            </form>

            <hr>
            <h3>Existing Course Forums</h3>
            @foreach ($courses as $course)
                @foreach ($course->forums as $forum)
                    <div style="border-left: 3px solid #666; padding-left: 10px; margin-bottom: 12px;">
                        <strong>[{{ $course->crs_title }}] {{ $forum->frm_title }}</strong>
                        <p><small>{{ $forum->frm_desc }}</small></p>
                        <ul>
                            @forelse ($forum->publications as $pub)
                                <li><strong>{{ $pub->pbl_title }}</strong>: {{ $pub->pbl_content }} <em>(by {{ $pub->user->name ?? 'User' }})</em></li>
                            @empty
                                <li>No posts yet.</li>
                            @endforelse
                        </ul>
                    </div>
                @endforeach
            @endforeach
        </section>

        <section id="teacher-tab-submissions" style="display: none;">
            <h1>Grade Student Submissions</h1>
            @foreach ($courses as $course)
                @foreach ($course->modules as $module)
                    @foreach ($module->assignments as $assignment)
                        <div style="border: 1px solid #bbb; padding: 12px; margin-bottom: 14px;">
                            <h3>[{{ $course->crs_title }} — {{ $module->mod_title }}] {{ $assignment->sgn_desc }}</h3>
                            <p>Deadline: {{ $assignment->sgn_deadline?->format('d.m.Y') }} | Max Score: {{ $assignment->sgn_maxScore }}</p>

                            @foreach ($assignment->studentassignments as $stAssign)
                                @foreach ($stAssign->submissions->sortByDesc('sbm_ID') as $sub)
                                    <div style="background: #f6f6f6; padding: 10px; margin-bottom: 8px;">
                                        <p><strong>Student:</strong> {{ $stAssign->user->name ?? 'ID ' . $stAssign->stSgn_student }} | <strong>Submitted:</strong> {{ $sub->sbm_date?->format('d.m.Y') }}</p>
                                        <p><strong>Answer:</strong> {{ $sub->sbm_content ?: 'No text provided' }}</p>

                                        @if ($sub->sbm_file_path)
                                            <p>
                                                <strong>Attached File:</strong> {{ $sub->sbm_file_name }} —
                                                <a href="{{ route('teacher.submissions.file', $sub->sbm_ID) }}" target="_blank">View File</a> |
                                                <a href="{{ route('teacher.submissions.file', ['submission' => $sub->sbm_ID, 'download' => 1]) }}">Download</a>
                                            </p>
                                        @endif

                                        <form action="{{ route('teacher.submissions.grade', $sub->sbm_ID) }}" method="POST">
                                            @csrf
                                            <label>Score (0–{{ $assignment->sgn_maxScore }}):</label>
                                            <input type="number" name="sbm_score" step="0.5" min="0" max="{{ $assignment->sgn_maxScore }}" value="{{ $sub->sbm_score }}" required style="width: 80px;">
                                            <label>Feedback:</label>
                                            <input type="text" name="sbm_feedback" maxlength="200" value="{{ $sub->sbm_feedback }}" style="width: 260px;">
                                            <button type="submit">Save Grade</button>
                                        </form>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    @endforeach
                @endforeach
            @endforeach
        </section>

        <section id="teacher-tab-attendance" style="display: none;">
            <h1>Lecture Attendance</h1>
            @foreach ($courses as $course)
                @php
                    $students = $course->users->filter(fn($u) => $u->role?->rl_name === 'Student');
                @endphp
                @foreach ($course->modules as $module)
                    @foreach ($module->lectures as $lecture)
                        @php $attMap = $lecture->attendances->keyBy('atd_student'); @endphp
                        <div style="border: 1px solid #bbb; padding: 12px; margin-bottom: 14px;">
                            <h3>[{{ $course->crs_title }} — {{ $module->mod_title }}] {{ $lecture->lct_title }} ({{ $lecture->lct_date?->format('d.m.Y') }})</h3>
                            <table border="1" cellpadding="6" cellspacing="0">
                                <tr><th>Student</th><th>Status</th><th>Action</th></tr>
                                @forelse ($students as $student)
                                    @php $rec = $attMap->get($student->id); @endphp
                                    <tr>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $rec ? 'Present (' . \Carbon\Carbon::parse($rec->atd_enteredAt)->format('H:i') . ')' : 'Absent' }}</td>
                                        <td>
                                            @if ($rec)
                                                <form action="{{ route('teacher.attendances.destroy', $rec->atd_ID) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit">Remove</button>
                                                </form>
                                            @else
                                                <form action="{{ route('teacher.attendances.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="atd_lecture" value="{{ $lecture->lct_ID }}">
                                                    <input type="hidden" name="atd_student" value="{{ $student->id }}">
                                                    <input type="time" name="atd_enteredAt" value="{{ now()->format('H:i') }}" required>
                                                    <button type="submit">Mark Present</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3">No students enrolled in this course.</td></tr>
                                @endforelse
                            </table>
                        </div>
                    @endforeach
                @endforeach
            @endforeach
        </section>
    </main>

    <script>
        function switchTeacherTab(tab) {
            const tabs = ['lectures', 'assignments', 'forums', 'submissions', 'attendance'];
            if (!tabs.includes(tab)) tab = 'lectures';

            tabs.forEach(id => {
                document.getElementById('teacher-tab-' + id).style.display = (id === tab) ? 'block' : 'none';
            });
        }

        const initialTab = new URLSearchParams(window.location.search).get('tab');
        if (initialTab) {
            switchTeacherTab(initialTab);
        }
    </script>
</body>
</html>