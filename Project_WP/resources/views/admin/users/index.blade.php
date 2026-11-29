<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Manage Users - {{ $course->crs_title }}
    </h2>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Add a user --}}
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Add User to Course</h3>

                @if ($availableUsers->isNotEmpty())
                    <form method="POST"
                          action="{{ route('admin.classes.users.store', $course->crs_ID) }}"
                          class="flex flex-col sm:flex-row gap-3">
                        @csrf

                        <select name="user_id"
                                required
                                class="border-gray-300 rounded-md flex-1">
                                
                            @foreach ($availableUsers as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} ({{ $user->email }}) - {{ $user->role->rl_name}}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                            Add User
                        </button>
                    </form>
                @else
                    <p class="text-gray-600">
                        All existing users are already enrolled in this course.
                    </p>
                @endif
            </div>

            {{-- Enrolled users --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">
                    Enrolled Users ({{ $enrolledUsers->count() }})
                </h3>

                @forelse ($enrolledUsers as $user)
                    <div class="flex flex-col sm:flex-row sm:items-center
                                justify-between border-b py-4 gap-3">

                        <div>
                            <p class="font-medium">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.classes.users.destroy', [$course->crs_ID, $user->id]) }}"
                              onsubmit="return confirm('Remove this user from the course?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                Remove
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-600">
                        No users are enrolled in this course yet.
                    </p>
                @endforelse
            </div>

            <div class="mt-6">
                <a href="{{ route('admin.classes.index') }}"
                   class="text-blue-600 hover:underline">
                    &larr; Back to Courses
                </a>
            </div>

        </div>
    </div>
</body>