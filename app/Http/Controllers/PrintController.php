<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\ExamSchedule;
use App\Models\Proctor;
use App\Models\Room;
use App\Models\School;
use App\Models\SeatAllocation;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    protected function getActiveContext()
    {
        $school = School::firstOrFail();
        $assessment = Assessment::where('school_id', $school->id)->where('is_active', true)->firstOrFail();
        return [$school, $assessment];
    }

    public function studentCards(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $query = SeatAllocation::with(['student', 'room'])
            ->where('assessment_id', $assessment->id);

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        $allocations = $query->orderBy('room_id')->orderBy('seat_number')->get();

        return view('print.student-cards', compact('school', 'assessment', 'allocations'));
    }

    public function proctorCards(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();
        $proctors = Proctor::where('school_id', $school->id)->orderBy('role')->orderBy('name')->get();

        return view('print.proctor-cards', compact('school', 'assessment', 'proctors'));
    }

    public function attendanceList(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $schedulesQuery = ExamSchedule::where('assessment_id', $assessment->id)
            ->with(['assignments.proctor', 'assignments.room'])
            ->orderBy('exam_date')
            ->orderBy('session_number');

        if ($request->filled('schedule_id')) {
            $schedules = $schedulesQuery->where('id', $request->schedule_id)->get();
        } else {
            $schedules = $schedulesQuery->get();
        }

        $allProctors = Proctor::where('school_id', $school->id)->orderBy('name')->get();
        $rooms = Room::where('school_id', $school->id)->orderBy('code')->get();

        return view('print.attendance-list', compact('school', 'assessment', 'schedules', 'allProctors', 'rooms'));
    }

    public function officialReport(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $roomsQuery = Room::where('school_id', $school->id);
        if ($request->filled('room_id')) {
            $roomsQuery->where('id', $request->room_id);
        }
        $rooms = $roomsQuery->orderBy('code')->get();

        $schedule = null;
        if ($request->filled('schedule_id')) {
            $schedule = ExamSchedule::where('assessment_id', $assessment->id)->find($request->schedule_id);
        } else {
            $schedule = ExamSchedule::where('assessment_id', $assessment->id)->first();
        }

        return view('print.official-report', compact('school', 'assessment', 'rooms', 'schedule'));
    }

    public function roomLayout(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $roomsQuery = Room::where('school_id', $school->id);
        if ($request->filled('room_id')) {
            $roomsQuery->where('id', $request->room_id);
        }
        $rooms = $roomsQuery->orderBy('code')->get();

        return view('print.room-layout', compact('school', 'assessment', 'rooms'));
    }

    public function deskLabels(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $roomsQuery = Room::where('school_id', $school->id);
        if ($request->filled('room_id')) {
            $roomsQuery->where('id', $request->room_id);
        }
        $rooms = $roomsQuery->orderBy('code')->get();

        return view('print.desk-labels', compact('school', 'assessment', 'rooms'));
    }

    public function proctorMatrix(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $rooms = Room::where('school_id', $school->id)->orderBy('code')->get();
        $schedules = ExamSchedule::where('assessment_id', $assessment->id)
            ->with(['assignments.proctor'])
            ->orderBy('exam_date')
            ->orderBy('session_number')
            ->get();

        $proctors = Proctor::where('school_id', $school->id)
            ->withCount(['assignments' => function ($q) use ($assessment) {
                $q->where('assessment_id', $assessment->id);
            }])
            ->get()
            ->sortBy(function ($p) {
                $num = preg_replace('/[^0-9]/', '', (string)($p->code ?? ''));
                return $num !== '' ? (int)$num : 9999;
            })
            ->values();

        return view('print.proctor-matrix', compact('school', 'assessment', 'rooms', 'schedules', 'proctors'));
    }
}
