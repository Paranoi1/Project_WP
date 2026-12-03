<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(): View
    {
        $courses = Course::with(['users', 'modules'])->orderBy('crs_ID', 'desc')->get();

        return view('admin.classes.index', compact('courses'));
    }

    public function usersIndex(): View
    {
        $courses = Course::orderBy('crs_title')->get();
        $users = User::with(['role', 'courses'])->orderBy('id', 'desc')->get();
        $roles = Role::all();

        return view('admin.users.manage', compact('courses', 'users', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'crs_title'       => ['required', 'string', 'max:100'],
            'crs_description' => ['nullable', 'string', 'max:255'],
        ]);

        Course::create([
            'crs_title'       => $validated['crs_title'],
            'crs_description' => $validated['crs_description'] ?? '',
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Course created successfully.');
    }

    public function storeEnrollment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enr_user'   => ['required', 'exists:users,id'],
            'enr_course' => ['required', 'exists:course,crs_ID'],
        ]);

        Enrollment::firstOrCreate(
            [
                'enr_user'   => $validated['enr_user'],
                'enr_course' => $validated['enr_course'],
            ],
            [
                'enr_date' => now(),
            ]
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User enrolled in the course.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'rl_ID'    => ['required', 'exists:role,rl_ID'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'rl_ID'    => $validated['rl_ID'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }
}