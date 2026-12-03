<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal - LMS</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <nav>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <h2 style="margin: 0;">Student Portal ({{ $user->name }})</h2>
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
        </div>
        <ul class="nav-tabs">
            <li><button onclick="switchTab('courses')" class="btn-blue">My Courses &amp; Subjects ({{ $courses->count() }})</button></li>
            <li><button onclick="switchTab('assignments')" class="btn-gray">My Assignments ({{ $allAssignments->count() }})</button></li>
            <li><button onclick="switchTab('calendar')" class="btn-gray">Schedule &amp; Deadlines</button></li>
            <li><a href="{{ route('student.calendar') }}" class="btn-gray">Visual Calendar &rarr;</a></li>
        </ul>
    </nav>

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

    <main>
        <section id="tab-courses">
            <h1>My Courses</h1>
            @forelse ($courses as $course)
                <div class="card">
                    <h3>{{ $course->crs_title }}</h3>
                    @if ($course->crs_description)
                        <p>{{ $course->crs_description }}</p>
                    @endif
                    @if ($course->pivot?->enr_date)
                        <p><small>Enrolled: {{ \Carbon\Carbon::parse($course->pivot->enr_date)->format('d.m.Y') }}</small></p>
                    @endif
                    <button onclick="openCourse({{ $course->crs_ID }})" class="btn-blue">Open Course &rarr;</button>
                </div>
            @empty
                <p>You are not enrolled in any courses yet.</p>
            @endforelse
        </section>

        <section id="course-details" style="display: none;">
            <button onclick="switchTab('courses')" class="btn-gray">&larr; Back to Courses</button>
            <h1 id="course-title"></h1>
            <p id="course-description"></p>

            <h2>Course Forums (Shared)</h2>
            <div id="course-forums-container"></div>

            <hr>

            <h2>Subjects (Modules)</h2>
            <div id="course-modules-container"></div>
        </section>

        <section id="tab-assignments" style="display: none;">
            <h1>My Assignments</h1>
            @forelse ($allAssignments as $item)
                <div class="card">
                    <h3>{{ $item['course_title'] }} &mdash; {{ $item['module'] }}</h3>
                    <p>{{ $item['desc'] }}</p>
                    <p>
                        <strong>Deadline:</strong> {{ $item['deadline'] }} |
                        <strong>Status:</strong>
                        @if ($item['status'] === 'submitted')
                            <span class="status-ok">Submitted</span>
                        @else
                            <span class="status-bad">Not submitted</span>
                        @endif
                    </p>
                    <button onclick="openAssignmentModalById({{ $item['id'] }})" class="btn-blue">Open Assignment</button>
                </div>
            @empty
                <p>No assignments available.</p>
            @endforelse
        </section>

        <section id="tab-calendar" style="display: none;">
            <h1>Schedule &amp; Deadlines</h1>
            <ul>
                @forelse ($calendarItems as $cal)
                    <li><strong>{{ $cal['date'] }}</strong> &mdash; {{ $cal['text'] }}</li>
                @empty
                    <li>No scheduled lectures or deadlines.</li>
                @endforelse
            </ul>
        </section>
    </main>

    <dialog id="assignment-modal">
        <h2 id="modal-title">Assignment</h2>
        <div class="card">
            <p><strong>Course / Subject:</strong> <span id="modal-course"></span></p>
            <p><strong>Deadline:</strong> <span id="modal-deadline"></span></p>
            <p><strong>Max Score:</strong> <span id="modal-max-score"></span></p>
            <p><strong>Status:</strong> <span id="modal-status"></span></p>
            <p id="modal-submitted-row" style="display: none;"><strong>Your Answer:</strong> <span id="modal-submitted-content"></span></p>
            <p id="modal-task-file-row" style="display: none;">
                <strong>Assignment File:</strong>
                <a id="modal-task-file-view" href="#" target="_blank">View File</a> |
                <a id="modal-task-file-download" href="#">Download</a>
            </p>
            <p id="modal-feedback-row" style="display: none;"><strong>Teacher Feedback:</strong> <span id="modal-feedback"></span></p>
        </div>

        <form id="modal-upload-form" method="POST" action="" enctype="multipart/form-data">
            @csrf
            <label>Your Solution / Comment:</label><br>
            <textarea name="sbm_content" rows="3" maxlength="2000" placeholder="Write your answer or notes..."></textarea><br><br>

            <label>Attach File (optional, max 10 MB):</label><br>
            <input type="file" name="sbm_file"><br><br>

            <button type="submit" class="btn-blue">Submit Work</button>
        </form>
        <br>
        <button onclick="document.getElementById('assignment-modal').close()" class="btn-gray">Close</button>
    </dialog>

    <script>
        const coursesData = @json($coursesPayload);
        const allAssignmentsList = @json($allAssignments->values());
        const csrfToken = '{{ csrf_token() }}';

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.innerText = text;
            return div.innerHTML;
        }

        function switchTab(tab) {
            const tabs = ['courses', 'assignments', 'calendar'];
            if (!tabs.includes(tab)) tab = 'courses';

            tabs.forEach(id => {
                document.getElementById('tab-' + id).style.display = (id === tab) ? 'block' : 'none';
            });
            document.getElementById('course-details').style.display = 'none';
        }

        function openCourse(courseId) {
            const course = coursesData[courseId];
            if (!course) return;

            document.getElementById('tab-courses').style.display = 'none';
            document.getElementById('course-details').style.display = 'block';
            document.getElementById('course-title').innerText = course.title;
            document.getElementById('course-description').innerText = course.description || '';

            const forumsContainer = document.getElementById('course-forums-container');
            if (course.forums.length === 0) {
                forumsContainer.innerHTML = '<p>No forums have been created for this course yet.</p>';
            } else {
                forumsContainer.innerHTML = course.forums.map(f => {
                    const postsHtml = f.publications.length
                        ? f.publications.map(p => `<li><strong>${escapeHtml(p.title)}</strong>: ${escapeHtml(p.content)} <small>(by ${escapeHtml(p.author)})</small></li>`).join('')
                        : '<li>No posts yet.</li>';

                    return `<div class="card">
                        <strong>${escapeHtml(f.title)}</strong> &mdash; <small>${escapeHtml(f.desc)}</small>
                        <ul>${postsHtml}</ul>
                        <form method="POST" action="/student/forums/${f.id}/publications" class="btn-group">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="text" name="pbl_title" placeholder="Topic" maxlength="100" class="input-inline" required>
                            <input type="text" name="pbl_content" placeholder="Write a message..." maxlength="200" class="input-inline" required>
                            <button type="submit" class="btn-blue">Post</button>
                        </form>
                    </div>`;
                }).join('');
            }

            const modulesContainer = document.getElementById('course-modules-container');
            if (course.modules.length === 0) {
                modulesContainer.innerHTML = '<p>No subjects have been added to this course yet.</p>';
                return;
            }

            modulesContainer.innerHTML = course.modules.map(m => {
                const lecturesHtml = m.lectures.length
                    ? m.lectures.map(l => {
                        const descPart = l.description ? ` &mdash; ${escapeHtml(l.description)}` : '';
                        const filePart = l.file_url
                            ? ` | File: <a href="${l.file_url}" target="_blank">View (${escapeHtml(l.file_name)})</a> / <a href="${l.file_url}?download=1">Download</a>`
                            : '';

                        return `<li>
                            <strong>${escapeHtml(l.title)}</strong> (${escapeHtml(l.date)})${descPart}${filePart}
                            <small>[${l.attended ? 'Present at ' + l.entered_at : 'Not marked'}]</small>
                        </li>`;
                    }).join('')
                    : '<li>No lectures in this subject.</li>';

                const assignmentsHtml = m.assignments.length
                    ? m.assignments.map(a => `<li>
                        <strong>${escapeHtml(a.desc)}</strong> (Deadline: ${escapeHtml(a.deadline)}) &mdash;
                        <span class="${a.status === 'submitted' ? 'status-ok' : 'status-bad'}">${a.status === 'submitted' ? 'Submitted' : 'Not submitted'}</span>
                        <button onclick="openAssignmentModalById(${a.id})" class="btn-blue" style="margin-left: 8px; padding: 5px 10px;">Open</button>
                    </li>`).join('')
                    : '<li>No assignments in this subject.</li>';

                return `<div class="card">
                    <h3>Subject: ${escapeHtml(m.title)}</h3>
                    <h4>Lectures &amp; Materials</h4><ul>${lecturesHtml}</ul>
                    <h4>Assignments</h4><ul>${assignmentsHtml}</ul>
                </div>`;
            }).join('');
        }

        function openAssignmentModalById(assignmentId) {
            const item = allAssignmentsList.find(a => a.id === assignmentId);
            if (!item) return;

            document.getElementById('modal-title').innerText = item.desc;
            document.getElementById('modal-course').innerText = `${item.course_title} — ${item.module}`;
            document.getElementById('modal-deadline').innerText = item.deadline;
            document.getElementById('modal-max-score').innerText = item.max_score;

            let statusText = item.status === 'submitted' ? 'Submitted for review' : 'Not submitted';
            if (item.score !== null && item.score !== undefined) {
                statusText = `Graded: ${item.score} / ${item.max_score}`;
            }
            document.getElementById('modal-status').innerText = statusText;

            const subRow = document.getElementById('modal-submitted-row');
            if (item.submitted_content) {
                document.getElementById('modal-submitted-content').innerText = item.submitted_content;
                subRow.style.display = 'block';
            } else {
                subRow.style.display = 'none';
            }

            const fileRow = document.getElementById('modal-file-row');
            if (item.file_url) {
                const viewLink = document.getElementById('modal-file-view');
                const downloadLink = document.getElementById('modal-file-download');
                viewLink.innerText = `View (${item.file_name})`;
                viewLink.href = item.file_url;
                downloadLink.href = `${item.file_url}?download=1`;
                fileRow.style.display = 'block';
            } else {
                fileRow.style.display = 'none';
            }

            const fbRow = document.getElementById('modal-feedback-row');
            if (item.feedback) {
                document.getElementById('modal-feedback').innerText = item.feedback;
                fbRow.style.display = 'block';
            } else {
                fbRow.style.display = 'none';
            }

            const taskFileRow = document.getElementById('modal-task-file-row');
            if (item.task_file_url) {
                const taskView = document.getElementById('modal-task-file-view');
                const taskDownload = document.getElementById('modal-task-file-download');
                taskView.innerText = `View (${item.task_file_name})`;
                taskView.href = item.task_file_url;
                taskDownload.href = `${item.task_file_url}?download=1`;
                taskFileRow.style.display = 'block';
            } else {
                taskFileRow.style.display = 'none';
            }

            const form = document.getElementById('modal-upload-form');
            form.reset();
            form.action = `/student/assignments/${item.id}/submit`;
            form.style.display = item.status === 'submitted' ? 'none' : 'block';

            document.getElementById('assignment-modal').showModal();
        }

        const initialTab = new URLSearchParams(window.location.search).get('tab');
        if (initialTab) {
            switchTab(initialTab);
        }
    </script>
</body>
</html>