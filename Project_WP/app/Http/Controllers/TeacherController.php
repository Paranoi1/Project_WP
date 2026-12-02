<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Forum;
use App\Models\Lecture;
use App\Models\Publication;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user()->load('role');

        $relations = [
            'users.role',
            'forums.publications.user',
            'modules.assignments.studentassignments.user',
            'modules.assignments.studentassignments.submissions.user',
            'modules.lectures.attendances.user',
        ];

        $assignedCourses = $teacher->courses()->with($relations)->get();
        $courses = $assignedCourses->isNotEmpty() ? $assignedCourses : Course::with($relations)->get();

        return view('teacher.dashboard', compact('teacher', 'courses'));
    }

    public function storeLecture(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lct_module'      => 'required|exists:module,mod_ID',
            'lct_title'       => 'required|string|max:30',
            'lct_description' => 'required|string|max:200',
            'lct_date'        => 'required|date',
        ]);

        $data['lct_lecturer'] = Auth::id();
        Lecture::create($data);

        return back()->with('success', 'Lecture added to the subject.');
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sgn_module'   => 'required|exists:module,mod_ID',
            'sgn_desc'     => 'required|string|max:200',
            'sgn_deadline' => 'required|date',
            'sgn_maxScore' => 'required|integer|min:1|max:1000',
        ]);

        $data['sgn_publisher'] = Auth::id();
        Assignment::create($data);

        return back()->with('success', 'Assignment published in the subject.');
    }

    public function storeForum(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'frm_course' => 'required|exists:course,crs_ID',
            'frm_title'  => 'required|string|max:100',
            'frm_desc'   => 'required|string|max:200',
        ]);

        Forum::create($data);

        return back()->with('success', 'Course forum created.');
    }

    public function storePublication(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pbl_forum'   => 'required|exists:forum,frm_ID',
            'pbl_title'   => 'required|string|max:100',
            'pbl_content' => 'required|string|max:200',
        ]);

        $data['pbl_publisher'] = Auth::id();
        Publication::create($data);

        return back()->with('success', 'Publication posted to the course forum.');
    }

    public function gradeSubmission(Request $request, int $submissionId): RedirectResponse
    {
        $submission = Submission::with('studentassignment.assignment')->findOrFail($submissionId);
        $maxScore = $submission->studentassignment->assignment->sgn_maxScore ?? 100;

        $data = $request->validate([
            'sbm_score'    => ['required', 'numeric', 'min:0', 'max:' . $maxScore],
            'sbm_feedback' => ['nullable', 'string', 'max:200'],
        ]);

        $submission->update([
            'sbm_score'      => $data['sbm_score'],
            'sbm_feedback'   => $data['sbm_feedback'] ?? '',
            'sbm_reviewedBy' => Auth::id(),
        ]);

        return back()->with('success', 'Submission graded.');
    }

    public function storeAttendance(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'atd_lecture'   => 'required|exists:lecture,lct_ID',
            'atd_student'   => 'required|exists:users,id',
            'atd_enteredAt' => 'nullable|date_format:H:i',
        ]);

        Attendance::updateOrCreate(
            [
                'atd_lecture' => $data['atd_lecture'],
                'atd_student' => $data['atd_student'],
            ],
            [
                'atd_enteredAt' => !empty($data['atd_enteredAt']) ? $data['atd_enteredAt'] . ':00' : now()->format('H:i:s'),
            ]
        );

        return back()->with('success', 'Attendance recorded.');
    }

    public function destroyAttendance(int $attendanceId): RedirectResponse
    {
        Attendance::findOrFail($attendanceId)->delete();

        return back()->with('success', 'Attendance record removed.');
    }


    public function downloadSubmissionFile(Request $request, int $submissionId): StreamedResponse
    {
    $submission = Submission::findOrFail($submissionId);

    if (!$submission->sbm_file_path || !Storage::disk('local')->exists($submission->sbm_file_path)) {
        abort(404, 'File not found.');
    }

    if ($request->boolean('download')) {
        return Storage::disk('local')->download($submission->sbm_file_path, $submission->sbm_file_name);
    }

    return Storage::disk('local')->response($submission->sbm_file_path, $submission->sbm_file_name);
    }
    // Route to download submission file ^
}