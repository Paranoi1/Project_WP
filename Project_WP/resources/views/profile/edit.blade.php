<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - LMS</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="top-nav">
        <h1>Profile Settings</h1>
        <a href="{{ route('dashboard') }}" class="btn-gray">&larr; Back to Dashboard</a>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert-success">Profile information updated.</div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="alert-success">Password updated successfully.</div>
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
        <h2>Profile Information</h2>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required><br><br>

            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required><br><br>

            <button type="submit" class="btn-blue">Save Profile</button>
        </form>
    </section>

    <section>
        <h2>Update Password</h2>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <label for="current_password">Current Password:</label><br>
            <input type="password" id="current_password" name="current_password" required><br><br>

            <label for="password">New Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>

            <label for="password_confirmation">Confirm New Password:</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required><br><br>

            <button type="submit" class="btn-blue">Update Password</button>
        </form>
    </section>

    <section>
        <h2>Delete Account</h2>
        <p>Once your account is deleted, all of its resources and data will be permanently removed.</p>
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')

            <label for="delete_password">Confirm Password to Delete:</label><br>
            <input type="password" id="delete_password" name="password" required><br><br>

            <button type="submit" class="btn-red">Delete Account</button>
        </form>
    </section>
</body>
</html>