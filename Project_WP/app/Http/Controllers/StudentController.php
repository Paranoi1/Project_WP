<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Forum;
use App\Models\Lecture;
use App\Models\Publication;
use App\Models\Studentassignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load('role');

        $courses = $user->courses()
            ->with(['modules', 'forums'])
            ->orderBy('crs_title')
            ->get();

        return view('student.dashboard', compact('user', 'courses'));
    }

    public function showCourse(int $courseId): View
    {
        $user = Auth::user();

        $course = $user->courses()
            ->where('course.crs_ID', $courseId)
            ->with([
                'forums.publications.user',
                'modules.lectures.attendances' => fn($q) => $q->where('atd_student', $user->id),
                'modules.assignments.studentassignments' => fn($q) => $q->where('stSgn_student', $user->id),
                'modules.assignments.studentassignments.submissions' => fn($q) => $q->orderByDesc('sbm_ID'),
            ])
            ->firstOrFail();

        return view('student.courses.show', compact('user', 'course'));
    }

    public function assignments(): View
    {
        $user = Auth::user();

        $courses = $user->courses()
            ->with([
                'modules.assignments.studentassignments' => fn($q) => $q->where('stSgn_student', $user->id),
                'modules.assignments.studentassignments.submissions' => fn($q) => $q->orderByDesc('sbm_ID'),
            ])
            ->get();

        $assignments = collect();

        foreach ($courses as $course) {
            foreach ($course->modules as $module) {
                foreach ($module->assignments as $assignment) {
                    $stAssign = $assignment->studentassignments->first();
                    $latestSubmission = $stAssign?->submissions->first();

                    $assignments->push([
                        'assignment' => $assignment,
                        'course'     => $course,
                        'module'     => $module,
                        'submitted'  => (bool) $latestSubmission,
                        'submission' => $latestSubmission,
                    ]);
                }
            }
        }

        $assignments = $assignments->sortBy(fn($item) => $item['assignment']->sgn_deadline ?? now()->addYears(10))->values();

        return view('student.assignments.index', compact('user', 'assignments'));
    }

    public function showAssignment(int $assignmentId): View
    {
        $user = Auth::user();

        $assignment = Assignment::with(['module.course'])->findOrFail($assignmentId);
        $module = $assignment->module;
        $course = $module->course;

        $isEnrolled = $user->courses()
            ->where('course.crs_ID', $course->crs_ID)
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'You are not enrolled in this course.');
        }

        $studentAssignment = Studentassignment::where('stSgn_student', $user->id)
            ->where('stSgn_assignment', $assignment->sgn_ID)
            ->with([
                'submissions' => fn($q) => $q->orderByDesc('sbm_ID'),
                'submissions.user',
            ])
            ->first();

        $submissions = $studentAssignment ? $studentAssignment->submissions : collect();

        return view('student.assignments.show', compact(
            'user',
            'course',
            'module',
            'assignment',
            'submissions'
        ));
    }

    public function schedule(): View
    {
        $user = Auth::user();

        $courses = $user->courses()
            ->with(['modules.lectures', 'modules.assignments'])
            ->get();

        $items = collect();

        foreach ($courses as $course) {
            foreach ($course->modules as $module) {
                foreach ($module->lectures as $lecture) {
                    if ($lecture->lct_date) {
                        $items->push([
                            'sort_date' => $lecture->lct_date->format('Y-m-d'),
                            'date'      => $lecture->lct_date->format('d.m.Y'),
                            'type'      => 'Lecture',
                            'title'     => $lecture->lct_title,
                            'course'    => $course,
                            'module'    => $module,
                            'url'       => route('student.courses.show', $course->crs_ID),
                        ]);
                    }
                }

                foreach ($module->assignments as $assignment) {
                    if ($assignment->sgn_deadline) {
                        $items->push([
                            'sort_date' => $assignment->sgn_deadline->format('Y-m-d'),
                            'date'      => $assignment->sgn_deadline->format('d.m.Y'),
                            'type'      => 'Deadline',
                            'title'     => $assignment->sgn_desc,
                            'course'    => $course,
                            'module'    => $module,
                            'url'       => route('student.assignments.show', $assignment->sgn_ID),
                        ]);
                    }
                }
            }
        }

        $scheduleItems = $items->sortBy('sort_date')->values();

        return view('student.schedule.index', compact('user', 'scheduleItems'));
    }

    public function submitAssignment(Request $request, int $assignmentId): RedirectResponse
    {
        $user = Auth::user();
        $assignment = Assignment::with('module.course')->findOrFail($assignmentId);

        $isEnrolled = $user->courses()
            ->where('course.crs_ID', $assignment->module->course->crs_ID)
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'You are not enrolled in this course.');
        }

        $data = $request->validate([
            'sbm_content' => ['required_without:sbm_file', 'nullable', 'string', 'max:2000'],
            'sbm_file'    => ['required_without:sbm_content', 'nullable', 'file', 'max:10240'],
        ], [
            'sbm_content.required_without' => 'Please enter a text answer or attach a file.',
            'sbm_file.required_without'    => 'Please attach a file or enter a text answer.',
        ]);

        $studentAssignment = Studentassignment::firstOrCreate([
            'stSgn_student'    => $user->id,
            'stSgn_assignment' => $assignment->sgn_ID,
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('sbm_file')) {
            $file = $request->file('sbm_file');
            $filePath = $file->store('submissions');
            $fileName = $file->getClientOriginalName();
        }

        Submission::create([
            'sbm_studentAssignment' => $studentAssignment->stSgn_ID,
            'sbm_content'           => $data['sbm_content'] ?? '',
            'sbm_file_path'         => $filePath,
            'sbm_file_name'         => $fileName,
            'sbm_date'              => now(),
        ]);

        return back()->with('success', 'Your work has been submitted.');
    }

    public function storePublication(Request $request, int $forumId): RedirectResponse
    {
        $user = Auth::user();
        $forum = Forum::findOrFail($forumId);

        $isEnrolled = $user->courses()
            ->where('course.crs_ID', $forum->frm_course)
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'You are not enrolled in this course.');
        }

        $data = $request->validate([
            'pbl_title'   => ['required', 'string', 'max:100'],
            'pbl_content' => ['required', 'string', 'max:200'],
        ]);

        Publication::create([
            'pbl_forum'     => $forum->frm_ID,
            'pbl_title'     => $data['pbl_title'],
            'pbl_content'   => $data['pbl_content'],
            'pbl_publisher' => $user->id,
        ]);

        return back()->with('success', 'Message posted to the forum.');
    }

    public function downloadAssignmentFile(Request $request, int $assignmentId): StreamedResponse
    {
        $assignment = Assignment::findOrFail($assignmentId);

        $isEnrolled = Auth::user()->courses()
            ->whereHas('modules', fn($q) => $q->where('mod_ID', $assignment->sgn_module))
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'Access denied.');
        }

        if (!$assignment->sgn_file_path || !Storage::disk('local')->exists($assignment->sgn_file_path)) {
            abort(404, 'File not found.');
        }

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($assignment->sgn_file_path, $assignment->sgn_file_name);
        }

        return Storage::disk('local')->response($assignment->sgn_file_path, $assignment->sgn_file_name);
    }

    public function downloadSubmissionFile(Request $request, int $submissionId): StreamedResponse
    {
        $submission = Submission::with('studentassignment')->findOrFail($submissionId);

        if ($submission->studentassignment->stSgn_student !== Auth::id()) {
            abort(403, 'Access denied.');
        }

        if (!$submission->sbm_file_path || !Storage::disk('local')->exists($submission->sbm_file_path)) {
            abort(404, 'File not found.');
        }

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($submission->sbm_file_path, $submission->sbm_file_name);
        }

        return Storage::disk('local')->response($submission->sbm_file_path, $submission->sbm_file_name);
    }

    public function downloadLectureFile(Request $request, int $lectureId): StreamedResponse
    {
        $lecture = Lecture::findOrFail($lectureId);

        $isEnrolled = Auth::user()->courses()
            ->whereHas('modules', fn($q) => $q->where('mod_ID', $lecture->lct_module))
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'Access denied.');
        }

        if (!$lecture->lct_file_path || !Storage::disk('local')->exists($lecture->lct_file_path)) {
            abort(404, 'File not found.');
        }

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($lecture->lct_file_path, $lecture->lct_file_name);
        }

        return Storage::disk('local')->response($lecture->lct_file_path, $lecture->lct_file_name);
    }
}