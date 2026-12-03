<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Course Members - {{ $course->crs_title }}</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Manage Members: {{ $course->crs_title }}</h1>
        <a href="{{ route('admin.classes.index') }}" class="btn-gray">&larr; Back to Courses</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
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
        <h2>Add User to Course</h2>
        @if ($availableUsers->isNotEmpty())
            <form method="POST" action="{{ route('admin.classes.users.store', $course->crs_ID) }}">
                @csrf
                <div class="btn-group">
                    <select name="user_id" class="input-inline" required>
                        @foreach ($availableUsers as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} ({{ $user->email }}) - {{ $user->role->rl_name ?? 'No role' }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-blue">Add User</button>
                </div>
            </form>
        @else
            <p>All existing users are already enrolled in this course.</p>
        @endif
    </section>

    <hr>

    <section>
        <h2>Enrolled Users ({{ $enrolledUsers->count() }})</h2>
        @forelse ($enrolledUsers as $user)
            <div class="card" style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                <div>
                    <strong>{{ $user->name }}</strong> ({{ $user->role->rl_name ?? 'No role' }})<br>
                    <small>{{ $user->email }}</small>
                </div>

                <form method="POST"
                      action="{{ route('admin.classes.users.destroy', [$course->crs_ID, $user->id]) }}"
                      onsubmit="return confirm('Remove this user from the course?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-red">Remove</button>
                </form>
            </div>
        @empty
            <p>No users are enrolled in this course yet.</p>
        @endforelse
    </section>
</body>
</html>