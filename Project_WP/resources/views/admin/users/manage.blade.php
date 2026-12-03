<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users &amp; Enrollments - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Manage Users &amp; Enrollments</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
            <a href="{{ route('admin.classes.index') }}" class="btn-gray">Go to Courses &amp; Subjects &rarr;</a>
        </div>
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
        <h2>Create New User</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="btn-group">
                <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" class="input-inline" required>
                <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" class="input-inline" required>
                <input type="password" name="password" placeholder="Password (min 6 chars)" class="input-inline" required>
                <select name="rl_ID" class="input-inline" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->rl_ID }}">{{ $role->rl_name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-blue">Create User</button>
            </div>
        </form>
    </section>

    <section>
        <h2>Enroll User in Course</h2>
        <form method="POST" action="{{ route('admin.enrollments.store') }}">
            @csrf
            <div class="btn-group">
                <label>User:</label>
                <select name="enr_user" class="input-inline" required>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role->rl_name ?? 'No role' }})</option>
                    @endforeach
                </select>

                <label>Course:</label>
                <select name="enr_course" class="input-inline" required>
                    @foreach ($courses as $c)
                        <option value="{{ $c->crs_ID }}">{{ $c->crs_title }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn-blue">Enroll User</button>
            </div>
        </form>
    </section>

    <hr>

    <section>
        <h2>Registered Users ({{ $users->count() }})</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Enrolled Courses</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $u->id }}</td>
                        <td><strong>{{ $u->name }}</strong></td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->role->rl_name ?? 'Unassigned' }}</td>
                        <td>{{ $u->courses->pluck('crs_title')->join(', ') ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</body>
</html>