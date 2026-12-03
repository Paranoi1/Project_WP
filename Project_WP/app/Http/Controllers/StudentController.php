<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Forum;
use App\Models\Lecture;
use App\Models\Publication;
use App\Models\Studentassignment;
use App\Models\Submission;
use App\Models\User;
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
        $user = User::with([
            'role',
            'courses.forums.publications.user',
            'courses.modules.assignments',
            'courses.modules.lectures',
            'studentassignments.submissions',
            'attendances',
        ])->findOrFail(Auth::id());

        $courses = $user->courses;
        $studentAssignmentsMap = $user->studentassignments->keyBy('stSgn_assignment');
        $attendancesMap = $user->attendances->keyBy('atd_lecture');

        $allAssignments = collect();
        $calendarItems = collect();
        $coursesPayload = [];

        foreach ($courses as $course) {
            $courseForums = $course->forums->map(function ($forum) {
                $pubs = $forum->publications->map(fn($p) => [
                    'id'      => $p->pbl_ID,
                    'title'   => $p->pbl_title,
                    'content' => $p->pbl_content,
                    'author'  => $p->user->name ?? 'User',
                ])->values()->all();

                return [
                    'id'           => $forum->frm_ID,
                    'title'        => $forum->frm_title,
                    'desc'         => $forum->frm_desc,
                    'publications' => $pubs,
                ];
            })->values()->all();

            $modulesData = [];

            foreach ($course->modules as $module) {
                $modLectures = [];
                $modAssignments = [];

                foreach ($module->lectures as $lecture) {
                    $lectureDate = $lecture->lct_date ? $lecture->lct_date->format('d.m.Y') : 'No date';
                    $attRecord = $attendancesMap->get($lecture->lct_ID);

                    $modLectures[] = [
                        'id'          => $lecture->lct_ID,
                        'title'       => $lecture->lct_title,
                        'description' => $lecture->lct_description,
                        'file_name'   => $lecture->lct_file_name,
                        'file_url'    => $lecture->lct_file_path
                            ? route('student.lectures.file', $lecture->lct_ID)
                            : null,
                        'date'        => $lectureDate,
                        'attended'    => (bool) $attRecord,
                        'entered_at'  => $attRecord ? \Carbon\Carbon::parse($attRecord->atd_enteredAt)->format('H:i') : null,
                    ];

                    if ($lecture->lct_date) {
                        $calendarItems->push([
                            'sort_date' => $lecture->lct_date->format('Y-m-d'),
                            'date'      => $lectureDate,
                            'text'      => "Lecture: {$lecture->lct_title} ({$module->mod_title} / {$course->crs_title})",
                        ]);
                    }
                }

                foreach ($module->assignments as $assignment) {
                    $stAssignment = $studentAssignmentsMap->get($assignment->sgn_ID);
                    $latestSubmission = $stAssignment?->submissions->sortByDesc('sbm_ID')->first();
                    $deadlineFormatted = $assignment->sgn_deadline ? $assignment->sgn_deadline->format('d.m.Y') : 'No deadline';

                    $assignmentData = [
                        'id'                => $assignment->sgn_ID,
                        'course_title'      => $course->crs_title,
                        'module'            => $module->mod_title,
                        'desc'              => $assignment->sgn_desc,
                        'task_file_name'    => $assignment->sgn_file_name,
                        'task_file_url'     => $assignment->sgn_file_path
                            ? route('student.assignments.file', $assignment->sgn_ID)
                            : null,
                        'deadline'          => $deadlineFormatted,
                        'max_score'         => $assignment->sgn_maxScore,
                        'status'            => $latestSubmission ? 'submitted' : 'not_submitted',
                        'submitted_content' => $latestSubmission?->sbm_content,
                        'file_name'         => $latestSubmission?->sbm_file_name,
                        'file_url'          => $latestSubmission?->sbm_file_path
                            ? route('student.submissions.file', $latestSubmission->sbm_ID)
                            : null,
                        'score'             => $latestSubmission?->sbm_score,
                        'feedback'          => $latestSubmission?->sbm_feedback,
                    ];

                    $modAssignments[] = $assignmentData;
                    $allAssignments->push($assignmentData);

                    if ($assignment->sgn_deadline) {
                        $calendarItems->push([
                            'sort_date' => $assignment->sgn_deadline->format('Y-m-d'),
                            'date'      => $deadlineFormatted,
                            'text'      => "Deadline: {$assignment->sgn_desc} ({$module->mod_title})",
                        ]);
                    }
                }

                $modulesData[] = [
                    'id'          => $module->mod_ID,
                    'title'       => $module->mod_title,
                    'lectures'    => $modLectures,
                    'assignments' => $modAssignments,
                ];
            }

            $coursesPayload[$course->crs_ID] = [
                'id'          => $course->crs_ID,
                'title'       => $course->crs_title,
                'description' => $course->crs_description,
                'forums'      => $courseForums,
                'modules'     => $modulesData,
            ];
        }

        $calendarItems = $calendarItems->sortBy('sort_date')->values();

        return view('student.dashboard', compact('user', 'courses', 'allAssignments', 'calendarItems', 'coursesPayload'));
    }

    public function submitAssignment(Request $request, int $assignmentId): RedirectResponse
    {
        $assignment = Assignment::findOrFail($assignmentId);

        $data = $request->validate([
            'sbm_content' => ['required_without:sbm_file', 'nullable', 'string', 'max:2000'],
            'sbm_file'    => ['required_without:sbm_content', 'nullable', 'file', 'max:10240'],
        ], [
            'sbm_content.required_without' => 'Please enter a text answer or attach a file.',
            'sbm_file.required_without'    => 'Please attach a file or enter a text answer.',
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('sbm_file')) {
            $file = $request->file('sbm_file');
            $filePath = $file->store('submissions');
            $fileName = $file->getClientOriginalName();
        }

        $studentAssignment = Studentassignment::firstOrCreate([
            'stSgn_student'    => Auth::id(),
            'stSgn_assignment' => $assignment->sgn_ID,
        ]);

        Submission::create([
            'sbm_content'           => $data['sbm_content'] ?? null,
            'sbm_file_path'         => $filePath,
            'sbm_file_name'         => $fileName,
            'sbm_StudentAssignment' => $studentAssignment->stSgn_ID,
            'sbm_score'             => null,
            'sbm_feedback'          => null,
            'sbm_date'              => now(),
            'sbm_reviewedBy'        => null,
        ]);

        return back()->with('success', 'Assignment submitted successfully.');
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

        if ($submission->studentassignment?->stSgn_student !== Auth::id()) {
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
    // Route to download lecture file ^

    public function storePublication(Request $request, int $forumId): RedirectResponse
    {
        Forum::findOrFail($forumId);

        $data = $request->validate([
            'pbl_title'   => 'required|string|max:100',
            'pbl_content' => 'required|string|max:200',
        ]);

        Publication::create([
            'pbl_forum'     => $forumId,
            'pbl_title'     => $data['pbl_title'],
            'pbl_content'   => $data['pbl_content'],
            'pbl_publisher' => Auth::id(),
        ]);

        return back()->with('success', 'Message posted to the course forum.');
    }
}