<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - LMS</title>
</head>
<body>
    <h1>Admin Panel</h1>
    <a href="{{ route('dashboard') }}"><button>← Back to Dashboard</button></a>
    <hr>

    @if (session('success'))
        <div style="padding: 8px; background: #e6ffed; border: 1px solid #34d058; margin-bottom: 12px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding: 8px; background: #ffeef0; border: 1px solid #d73a49; margin-bottom: 12px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section id="courses">
        <h2>Create New Course (Academic Stream)</h2>
        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf
            <label for="crs_title">Course Name (e.g., 3rd Year SIT):</label><br>
            <input type="text" name="crs_title" id="crs_title" value="{{ old('crs_title') }}" maxlength="100" required><br><br>

            <label for="crs_description">Description:</label><br>
            <textarea name="crs_description" id="crs_description" rows="3" cols="45" maxlength="255">{{ old('crs_description') }}</textarea><br><br>

            <button type="submit">Create Course</button>
        </form>

        <h2>Existing Courses</h2>
        @forelse ($courses as $course)
            <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
                <h3>{{ $course->crs_title }}</h3>
                <p>{{ $course->crs_description }}</p>
                <p><small>Enrolled: {{ $course->users->pluck('name')->join(', ') ?: 'No users enrolled' }}</small></p>
                <a href="{{ route('admin.classes.modules.index', $course->crs_ID) }}">
                    <button>Manage Subjects (Modules)</button>
                </a>
            </div>
        @empty
            <p>No courses have been created yet.</p>
        @endforelse
    </section>

    <hr>

    <section id="users">
        <h2>Enroll User in Course</h2>
        <form method="POST" action="{{ route('admin.enrollments.store') }}">
            @csrf
            <label>User:</label>
            <select name="enr_user" required>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role->rl_name ?? 'No role' }})</option>
                @endforeach
            </select>

            <label style="margin-left: 10px;">Course:</label>
            <select name="enr_course" required>
                @foreach ($courses as $c)
                    <option value="{{ $c->crs_ID }}">{{ $c->crs_title }}</option>
                @endforeach
            </select>

            <button type="submit" style="margin-left: 10px;">Enroll User</button>
        </form>

        <h2>Create New User</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password (min 6 chars)" required>
            <select name="rl_ID" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->rl_ID }}">{{ $role->rl_name }}</option>
                @endforeach
            </select>
            <button type="submit">Create User</button>
        </form>
    </section>
</body>
</html>