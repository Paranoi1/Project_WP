<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\Assignment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->query('month', now()->month);
        $year = $request->query('year', now()->year);

        // Validate the month and year.
        $request->validate([
            'month' => ['sometimes', 'integer', 'between:1,12'],
            'year' => ['sometimes', 'integer', 'between:2000,2100'],
        ]);

        $monthDate = Carbon::createFromDate(
            (int) $year,
            (int) $month,
            1
        );

        $monthStart = $monthDate->copy()->startOfMonth();
        $monthEnd = $monthDate->copy()->endOfMonth();

        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

        // Include the days from the previous/next month
        // needed to complete the calendar grid.
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

        $studentId = Auth::id();

        // Get lectures from the student's enrolled courses.
        $lectures = Lecture::whereBetween('lct_date', [
                $calendarStart,
                $calendarEnd
            ])
            ->whereHas('module.course.users', function ($query) use ($studentId) {
                $query->where('users.id', $studentId);
            })
            ->with('module.course')
            ->get();

        // Get assignments from the student's enrolled courses.
        $assignments = Assignment::whereBetween('sgn_deadline', [
                $calendarStart,
                $calendarEnd
            ])
            ->whereHas('module.course.users', function ($query) use ($studentId) {
                $query->where('users.id', $studentId);
            })
            ->with('module.course')
            ->get();
            

        // Group lectures and assignments by calendar date.
        $eventsByDate = collect();

        foreach ($lectures as $lecture) {
            $date = Carbon::parse($lecture->lct_date)->toDateString();

            $eventsByDate->put(
                $date,
                $eventsByDate->get($date, collect())->push([
                    'type' => 'lecture',
                    'title' => $lecture->lct_title,
                    'course' => $lecture->module->course->crs_title,
                ])
            );
        }

        foreach ($assignments as $assignment) {
            $date = Carbon::parse($assignment->sgn_deadline)->toDateString();

            $eventsByDate->put(
                $date,
                $eventsByDate->get($date, collect())->push([
                    'type' => 'assignment',
                    'title' => $assignment->sgn_desc,
                    'course' => $assignment->module->course->crs_title,
                ])
            );
        }

        return view('student.calendar.index', compact(
            'monthDate',
            'calendarStart',
            'calendarEnd',
            'eventsByDate'
        ));
    }
}
