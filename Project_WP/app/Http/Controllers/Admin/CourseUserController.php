<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseUserController extends Controller
{
    public function index(int $courseId): View
    {
        $course = Course::findOrFail($courseId);

        $enrolledUsers = $course->users()
            ->orderBy('name')
            ->get();

        $enrolledIds = $enrolledUsers->modelKeys();

        $availableUsers = User::whereNotIn('id', $enrolledIds)
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact(
            'course',
            'enrolledUsers',
            'availableUsers'
        ));
    }

    public function store(Request $request, int $courseId): RedirectResponse
    {
        $course = Course::findOrFail($courseId);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        // Avoid duplicate enrollments.
        if ($course->users()->where('users.id', $validated['user_id'])->exists()) {
            return back()->with('error', 'This user is already enrolled.');
        }

        $course->users()->attach($validated['user_id'], [
            'enr_date' => now(),
        ]);

        return back()->with('success', 'User added to the course successfully!');
    }

    public function destroy(int $courseId, int $userId): RedirectResponse
    {
        $course = Course::findOrFail($courseId);

        $course->users()->detach($userId);

        return back()->with('success', 'User removed from the course successfully!');
    }
}
