<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enquiries</title>
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
</head>
<body>
    <div class="enquiries-container">

        <a href="{{ route('dashboard') }}" class="btn-blue">
            &larr; Back to Dashboard
        </a>

        <h1>Enquiries</h1>

        <p>Select an enquiry to generate its results.</p>

        <div class="enquiry-box">

            <form method="GET" action="{{ route('admin.enquiries.index') }}">

                <label for="report">Select an enquiry:</label>

                <select name="report" id="report" required>

                    <option value="">
                        -- Choose an enquiry --
                    </option>

                    <option value="average_grade">
                        Average Grade by Course
                    </option>

                    <option value="top_students">
                        Top 10 Students
                    </option>

                    <option value="popular_courses">
                        Most Popular Courses
                    </option>

                    <option value="lecture_attendance">
                        Lecture Attendance
                    </option>

                    <option value="assignmentGrade">Assignment Grades</option>

                    <option value="studentEnrollment">Student Enrolments</option>

                    <option value="teacherPublication">Teacher Publications</option>

                    <option value="submissionPercent">Assignment Submission Percentage</option>

                    <option value="courseLoad">Course Workload</option>

                    <option value="studentAttendence">Student Attendance</option>

                </select>

                <button type="submit">
                    Generate Report
                </button>

            </form>

        </div>

        @if ($results !== null)

            <div class="results-box">

                <h2>{{ $reportTitle }}</h2>

                @if ($results->isEmpty())

                    <p>No data available.</p>

                @else

                    <table class="enquiry-table">
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    <th>{{ $column }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($results as $result)

                                <tr>
                                    @foreach ($result as $value)

                                        <td>{{ $value }}</td>

                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        @endif
    </div>
</body>