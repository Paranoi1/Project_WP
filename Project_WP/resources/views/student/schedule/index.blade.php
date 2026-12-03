<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedule &amp; Deadlines - Student Portal</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Schedule &amp; Deadlines ({{ $user->name }})</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
            <a href="{{ route('student.dashboard') }}" class="btn-gray">My Courses</a>
            <a href="{{ route('student.assignments.index') }}" class="btn-gray">My Assignments</a>
            <a href="{{ route('student.schedule') }}" class="btn-blue">Schedule &amp; Deadlines</a>
            <a href="{{ route('student.calendar') }}" class="btn-gray">My Calendar &rarr;</a>
        </div>
    </div>

    <section>
        @if ($scheduleItems->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Course / Subject</th>
                        <th>Title</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scheduleItems as $item)
                        <tr>
                            <td><strong>{{ $item['date'] }}</strong></td>
                            <td>
                                @if ($item['type'] === 'Deadline')
                                    <span class="status-bad">Deadline</span>
                                @else
                                    <span class="status-ok">Lecture</span>
                                @endif
                            </td>
                            <td>{{ $item['course']->crs_title }} &mdash; {{ $item['module']->mod_title }}</td>
                            <td>{{ $item['title'] }}</td>
                            <td>
                                <a href="{{ $item['url'] }}" class="btn-blue" style="padding: 5px 12px;">Open &rarr;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No scheduled lectures or deadlines.</p>
        @endif
    </section>
</body>
</html>