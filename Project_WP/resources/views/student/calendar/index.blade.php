<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar</title>
    @vite(['resources/css/student-calendar.css'])
</head>

    <div name="header">
        <div>
            <h2>
                My Calendar
            </h2>
        </div>
    <div>

    <div class="calendar-page">
        <div>

            {{-- Calendar header --}}
            
<div class="calendar-header">
    <div>
        <p class="text-blue-200 text-sm uppercase tracking-wider">
            Academic Schedule
        </p>

        <h1 class="text-3xl font-bold mt-1">
            {{ $monthDate->format('F Y') }}
        </h1>

        <p class="text-blue-100 text-sm mt-2">
            Keep track of your lectures and deadlines.
        </p>
    </div>

    {{-- Month and year selection --}}
    <form method="GET"
          action="{{ route('student.calendar') }}"
          class="calendar-selector">

        <div>
                <label for="month" class="calendar-label">Month</label>

                <select name="month" id="month" class="calendar-input">
                    @foreach (range(1, 12) as $monthNumber)
                        <option value="{{ $monthNumber }}"
                            {{ $monthDate->month == $monthNumber ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create()->month($monthNumber)->format('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="year" class="calendar-label">Year</label>

                <input
                    type="number"
                    name="year"
                    id="year"
                    class="calendar-input year-input"
                    value="{{ $monthDate->year }}"
                    min="2000"
                    max="2100"
                    required
                >
            </div>

            <button type="submit" class="calendar-go">
                Go
            </button>
        </div>
    </form>


            {{-- Calendar --}}
            
            @php
                $day = $calendarStart->copy();
                $totalDays = $calendarStart->diffInDays($calendarEnd) + 1;
                $weeks = (int) ceil($totalDays / 7);
            @endphp

            <div class="calendar-container">
                <table class="calendar-table">
                    <thead>
                        <tr>
                            <th>Monday</th>
                            <th>Tuesday</th>
                            <th>Wednesday</th>
                            <th>Thursday</th>
                            <th>Friday</th>
                            <th>Saturday</th>
                            <th>Sunday</th>
                        </tr>
                    </thead>

                    <tbody>
                        @for ($week = 0; $week < $weeks; $week++)
                            <tr>
                                @for ($weekday = 0; $weekday < 7; $weekday++)

                                    @php
                                        $dateKey = $day->toDateString();
                                        $events = $eventsByDate->get($dateKey, collect());
                                        $isCurrentMonth = $day->month === $monthDate->month;
                                        $isToday = $day->isToday();
                                    @endphp

                                    <td class="
                                        {{ !$isCurrentMonth ? 'other-month' : '' }}
                                        {{ $isToday ? 'today' : '' }}
                                    ">
                                        <div class="calendar-day-number">
                                            {{ $day->day }}

                                            @if ($isToday)
                                                <span class="today-label">Today</span>
                                            @endif
                                        </div>

                                        <div class="calendar-events">
                                            @foreach ($events as $event)
                                                <div class="calendar-event
                                                    {{ $event['type'] === 'lecture'
                                                        ? 'lecture-event'
                                                        : 'assignment-event' }}">

                                                    <strong>
                                                        {{ $event['type'] === 'lecture'
                                                            ? 'LECTURE'
                                                            : 'ASSIGNMENT' }}
                                                    </strong>

                                                    <p>{{ $event['title'] }}</p>

                                                    <small>{{ $event['course'] }}</small>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>

                                    @php
                                        $day->addDay();
                                    @endphp

                                @endfor
                            </tr>
                        @endfor
                    </tbody>

                </table>
            </div>


            {{-- Back button --}}
            <div>
                <a href="{{ route('dashboard') }}" class="back-link">
                    &larr; Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</body>
</html>