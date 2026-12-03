<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Forum;
use App\Models\Lecture;
use App\Models\Module;
use App\Models\Publication;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherController extends Controller
{
    private function getTeacherCourses(array $relations = [])
    {
        $teacher = Auth::user();
        $assignedCourses = $teacher->courses()->with($relations)->get();

        return $assignedCourses->isNotEmpty()
            ? $assignedCourses
            : Course::with($relations)->get();
    }

    public function index(): View
    {
        $teacher = Auth::user()->load('role');

        $courses = $this->getTeacherCourses([
            'modules',
            'forums.publications.user',
            'users.role',
        ]);

        return view('teacher.dashboard', compact('teacher', 'courses'));
    }

    public function showCourse(int $courseId): View
    {
        $course = Course::with([
            'modules.lectures',
            'modules.assignments',
            'forums.publications.user',
            'users.role',
        ])->findOrFail($courseId);

        return view('teacher.courses.show', compact('course'));
    }

    public function showSubject(int $courseId, int $moduleId): View
    {
        $course = Course::with(['users.role'])->findOrFail($courseId);

        $module = Module::where('mod_course', $course->crs_ID)
            ->with([
                'lectures.attendances.user',
                'assignments',
            ])
            ->findOrFail($moduleId);

        $students = $course->users->filter(fn($u) => $u->role?->rl_name === 'Student');

        return view('teacher.subjects.show', compact('course', 'module', 'students'));
    }

    public function subjectAssignments(int $courseId, int $moduleId): View
    {
        $course = Course::with(['users.role'])->findOrFail($courseId);

        $module = Module::where('mod_course', $course->crs_ID)
            ->with(['assignments.studentassignments.submissions'])
            ->findOrFail($moduleId);

        $totalStudents = $course->users
            ->filter(fn($u) => $u->role?->rl_name === 'Student')
            ->count();

        return view('teacher.subjects.assignments', compact('course', 'module', 'totalStudents'));
    }

    public function showAssignment(int $assignmentId): View
    {
        $assignment = Assignment::with([
            'module.course.users.role',
            'studentassignments.submissions',
        ])->findOrFail($assignmentId);

        $module = $assignment->module;
        $course = $module->course;

        $students = $course->users
            ->filter(fn($u) => $u->role?->rl_name === 'Student')
            ->sortBy('name')
            ->values();

        $studentAssignmentsByStudent = $assignment->studentassignments->keyBy('stSgn_student');

        $studentStatuses = $students->map(function ($student) use ($studentAssignmentsByStudent) {
            $stAssign = $studentAssignmentsByStudent->get($student->id);
            $latestSubmission = $stAssign?->submissions->sortByDesc('sbm_ID')->first();

            return [
                'student'    => $student,
                'submitted'  => (bool) $latestSubmission,
                'submission' => $latestSubmission,
            ];
        });

        return view('teacher.assignments.show', compact('course', 'module', 'assignment', 'studentStatuses'));
    }

    public function showStudentSubmission(int $assignmentId, int $studentId): View
    {
        $assignment = Assignment::with(['module.course'])->findOrFail($assignmentId);
        $module = $assignment->module;
        $course = $module->course;
        $student = User::with('role')->findOrFail($studentId);

        $studentAssignment = $assignment->studentassignments()
            ->where('stSgn_student', $student->id)
            ->with(['submissions' => fn($q) => $q->orderByDesc('sbm_ID'), 'submissions.user'])
            ->first();

        $submissions = $studentAssignment ? $studentAssignment->submissions : collect();

        return view('teacher.assignments.student', compact(
            'course',
            'module',
            'assignment',
            'student',
            'submissions'
        ));
    }

    public function storeLecture(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lct_module'      => ['required', 'exists:module,mod_ID'],
            'lct_title'       => ['required', 'string', 'max:100'],
            'lct_description' => ['required_without:lct_file', 'nullable', 'string', 'max:2000'],
            'lct_file'        => ['required_without:lct_description', 'nullable', 'file', 'max:20480'],
            'lct_date'        => ['required', 'date'],
        ], [
            'lct_description.required_without' => 'Please enter a lecture description or attach a file.',
            'lct_file.required_without'        => 'Please attach a lecture file or enter a description.',
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('lct_file')) {
            $file = $request->file('lct_file');
            $filePath = $file->store('lectures');
            $fileName = $file->getClientOriginalName();
        }

        Lecture::create([
            'lct_module'      => $data['lct_module'],
            'lct_title'       => $data['lct_title'],
            'lct_description' => $data['lct_description'] ?? null,
            'lct_file_path'   => $filePath,
            'lct_file_name'   => $fileName,
            'lct_date'        => $data['lct_date'],
            'lct_lecturer'    => Auth::id(),
        ]);

        return back()->with('success', 'Lecture / material added to the subject.');
    }

    public function downloadLectureFile(Request $request, int $lectureId): StreamedResponse
    {
        $lecture = Lecture::findOrFail($lectureId);

        if (!$lecture->lct_file_path || !Storage::disk('local')->exists($lecture->lct_file_path)) {
            abort(404, 'File not found.');
        }

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($lecture->lct_file_path, $lecture->lct_file_name);
        }

        return Storage::disk('local')->response($lecture->lct_file_path, $lecture->lct_file_name);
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

        return back()->with('success', 'Forum created for the student group.');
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

        return back()->with('success', 'Publication posted to the forum.');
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

        return back()->with('success', 'Grade saved.');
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
}