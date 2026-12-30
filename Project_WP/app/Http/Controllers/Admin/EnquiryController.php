<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;


class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'report' => [
                'nullable',
                'in:average_grade,top_students,popular_courses,lecture_attendance,assignmentGrade,studentEnrollment,teacherPublication,submissionPercent,courseLoad,studentAttendence'
            ],
        ]);

        $report = $request->query('report');

        $results = null;
        $reportTitle = '';
        $columns = [];

        switch ($report) {

            case 'average_grade':
                $reportTitle = 'Average Grade by Course';
                $columns = ['Course','Average Grade (%)'];
                $results = $this->averageGradeByCourse();
            break;


            case 'top_students':
                $reportTitle = 'Top 10 Students';
                $columns = ['Student','Average Grade (%)'];
                $results = $this->topStudents();
            break;


            case 'popular_courses':
                $reportTitle = 'Most Popular Courses';
                $columns = ['Course','Enrolled Students'];
                $results = $this->popularCourses();
            break;


            case 'lecture_attendance':
                $reportTitle = 'lecture attendance';
                $columns = ['Lecture','Date','Student'];
                $results = $this->LectureAttendance();
            break;


            case 'assignmentGrade':
                $reportTitle = 'Assignment Grades';
                $columns = ['Student','Teacher','Assignment ID','Assignment Grade (%)'];
                $results = $this->assignmentGrade();
            break;


            case 'studentEnrollment':
                $reportTitle = 'Student Enrolments';
                $columns = ['Student','Course','Enrollment Date'];
                $results = $this->studentEnrollment();
            break;

            case 'teacherPublication':
                $reportTitle = 'Teacher Publications';
                $columns = ['Teacher','Forum Title','Publication'];
                $results = $this->teacherPublication();
            break;


            case 'submissionPercent':
                $reportTitle = 'Assignment Submission Percentage';
                $columns = ['Module','Assignment ID','Submission Percentage (%)'];
                $results = $this->submissionPercent();
            break;


            case 'courseLoad':
                $reportTitle = 'Course Workload';
                $columns = ['Course','Lecture Count','Assignment Count'];
                $results = $this->courseLoad();
            break;


            case 'studentAttendence':
                $reportTitle = 'Student Attendance';
                $columns = ['Student','Attended Lectures','Total Lectures','Attendance Percentage (%)'];
                $results = $this->studentAttendence();
            break;
        }

        return view('admin.enquiries.index', compact(
            'results',
            'reportTitle',
            'columns'
        ));
    }

    private function averageGradeByCourse()
    {
        return DB::table('course as c')
            ->join('module as m', 'm.mod_course', '=', 'c.crs_ID')
            ->join('assignment as a', 'a.sgn_module', '=', 'm.mod_ID')
            ->join('studentassignment as sa', 'sa.stSgn_assignment', '=', 'a.sgn_ID')
            ->join('submission as s', 's.sbm_StudentAssignment', '=', 'sa.stSgn_ID')
            ->whereNotNull('s.sbm_score')
            ->where('a.sgn_maxScore', '>', 0)
            ->select(
                'c.crs_title',
                DB::raw('ROUND(AVG(s.sbm_score * 100.0 / a.sgn_maxScore), 2) as average_grade')
            )
            ->groupBy('c.crs_ID', 'c.crs_title')
            ->orderByDesc('average_grade')
            ->get();
    }

    private function topStudents()
    {
        return DB::table('users as u')
            ->join('studentassignment as sa', 'sa.stSgn_student', '=', 'u.id')
            ->join('assignment as a', 'a.sgn_ID', '=', 'sa.stSgn_assignment')
            ->join('submission as s', 's.sbm_StudentAssignment', '=', 'sa.stSgn_ID')
            ->whereNotNull('s.sbm_score')
            ->where('a.sgn_maxScore', '>', 0)
            ->select(
                'u.name',
                DB::raw('ROUND(AVG(s.sbm_score * 100.0 / a.sgn_maxScore), 2) as average_grade')
            )
            ->groupBy('u.id', 'u.name')
            ->orderByDesc('average_grade')
            ->limit(10)
            ->get();
    }

    private function popularCourses()
    {
        return DB::table('course as c')
            ->leftJoin('enrollment as e', 'e.enr_course', '=', 'c.crs_ID')
            ->select(
                'c.crs_title',
                DB::raw('COUNT(DISTINCT e.enr_user) as total_students')
            )
            ->groupBy('c.crs_ID', 'c.crs_title')
            ->orderByDesc('total_students')
            ->get();
    }

    private function lectureAttendance()
    {
    return DB::table('lecture as l')
        ->join('attendance as a','a.atd_lecture','=','l.lct_ID')
        ->join('users as u', 'u.id', '=', 'a.atd_student')
        ->select(
            'l.lct_title',
            'l.lct_date',
            'u.name'
        )
        ->orderBy('l.lct_date', 'desc')
        ->orderBy('u.name', 'asc')
        ->get();
    }


    private function assignmentGrade()
    {
    return DB::table('studentassignment as sa')
        ->join('users as student', 'student.id', '=', 'sa.stSgn_student')
        ->join('assignment as a', 'a.sgn_ID', '=', 'sa.stSgn_assignment')
        ->join('users as teacher', 'teacher.id', '=', 'a.sgn_publisher')
        ->join('submission as s', 's.sbm_StudentAssignment', '=', 'sa.stSgn_ID')
        ->whereNotNull('s.sbm_score')
        ->where('a.sgn_maxScore', '>', 0)
        ->select(
            'student.name as student_name',
            'teacher.name as teacher_name',
            'a.sgn_ID as assignment_id',
            DB::raw('ROUND(s.sbm_score * 100.0 / a.sgn_maxScore, 2) as assignment_grade')
        )
        ->orderBy('student.name')
        ->orderBy('a.sgn_ID')
        ->get();
    }



    private function studentEnrollment()
    {
    return DB::table('enrollment as e')
        ->join('users as u', 'u.id', '=', 'e.enr_user')
        ->join('course as c', 'c.crs_ID', '=', 'e.enr_course')
        ->select(
            'u.name as student_name',
            'c.crs_title as course_title',
            'e.enr_date as enrollment_date'
        )
        ->orderBy('u.name')
        ->orderBy('e.enr_date', 'desc')
        ->get();
    }


    private function teacherPublication()
    {
    return DB::table('publication as p')
        ->join('users as u', 'u.id', '=', 'p.pbl_publisher')
        ->join('forum as f', 'f.frm_ID', '=', 'p.pbl_forum')
        ->select(
            'u.name as teacher_name',
            'f.frm_title as forum_title',
            'p.pbl_content as publication'
        )
        ->orderBy('u.name')
        ->orderBy('f.frm_title')
        ->get();
    }


    private function submissionPercent()
    {
    return DB::table('module as m')
        ->join('assignment as a', 'a.sgn_module', '=', 'm.mod_ID')
        ->leftJoin('studentassignment as sa', 'sa.stSgn_assignment', '=', 'a.sgn_ID')
        ->leftJoin('submission as s', 's.sbm_StudentAssignment', '=', 'sa.stSgn_ID')
        ->select(
            'm.mod_title as module_title',
            'a.sgn_ID as assignment_id',
            DB::raw('
                CASE
                    WHEN COUNT(DISTINCT sa.stSgn_ID) = 0 THEN 0
                    ELSE ROUND(
                        COUNT(DISTINCT CASE
                            WHEN s.sbm_ID IS NOT NULL THEN sa.stSgn_ID
                        END) * 100.0
                        / COUNT(DISTINCT sa.stSgn_ID),
                        2
                    )
                END as submission_percentage
            ')
        )
        ->groupBy('m.mod_ID', 'm.mod_title', 'a.sgn_ID')
        ->orderBy('m.mod_title')
        ->orderBy('a.sgn_ID')
        ->get();
    }


    private function courseLoad()
    {
    $lectureCounts = DB::table('module as m')
        ->join('lecture as l', 'l.lct_module', '=', 'm.mod_ID')
        ->select(
            'm.mod_course',
            DB::raw('COUNT(l.lct_ID) as lecture_count')
        )
        ->groupBy('m.mod_course');

    $assignmentCounts = DB::table('module as m')
        ->join('assignment as a', 'a.sgn_module', '=', 'm.mod_ID')
        ->select(
            'm.mod_course',
            DB::raw('COUNT(a.sgn_ID) as assignment_count')
        )
        ->groupBy('m.mod_course');

    return DB::table('course as c')
        ->leftJoinSub($lectureCounts, 'lc', function ($join) {
            $join->on('lc.mod_course', '=', 'c.crs_ID');
        })
        ->leftJoinSub($assignmentCounts, 'ac', function ($join) {
            $join->on('ac.mod_course', '=', 'c.crs_ID');
        })
        ->select(
            'c.crs_title as course_title',
            DB::raw('COALESCE(lc.lecture_count, 0) as lecture_count'),
            DB::raw('COALESCE(ac.assignment_count, 0) as assignment_count')
        )
        ->orderBy('c.crs_title')
        ->get();
    }


    private function studentAttendence()
    {
    return DB::table('users as u')
        ->join('enrollment as e', 'e.enr_user', '=', 'u.id')
        ->join('module as m', 'm.mod_course', '=', 'e.enr_course')
        ->join('lecture as l', 'l.lct_module', '=', 'm.mod_ID')
        ->leftJoin('attendance as a', function ($join) {
            $join->on('a.atd_lecture', '=', 'l.lct_ID')
                 ->on('a.atd_student', '=', 'u.id');
        })
        ->select(
            'u.id',
            'u.name as student_name',
            DB::raw('COUNT(DISTINCT CASE
                WHEN a.atd_ID IS NOT NULL THEN l.lct_ID
            END) as attended_lectures'),
            DB::raw('COUNT(DISTINCT l.lct_ID) as total_lectures'),
            DB::raw('ROUND(
                COUNT(DISTINCT CASE
                    WHEN a.atd_ID IS NOT NULL THEN l.lct_ID
                END) * 100.0
                / NULLIF(COUNT(DISTINCT l.lct_ID), 0),
                2
            ) as attendance_percentage')
        )
        ->groupBy('u.id', 'u.name')
        ->orderBy('u.name')
        ->get();
    }


}