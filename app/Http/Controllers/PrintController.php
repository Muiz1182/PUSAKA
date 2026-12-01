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

        if ($request->filled('class_name')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_name', $request->class_name);
            });
        }

        $sortBy = $request->input('sort_by', 'class'); // Default: urut per kelas (VII A -> IX G)
        $pageMode = $request->input('page_mode', 'class_separated'); // 'class_separated' (halaman baru per kelas) atau 'continuous'
        $sideMode = $request->input('side_mode', 'duplex'); // 'duplex' (depan & belakang), 'front' (depan saja), 'back_master' (1 lembar belakang saja)
        if (!in_array($sideMode, ['duplex', 'front', 'back_master'])) {
            $sideMode = 'duplex';
        }

        $allocations = $query->get();

        $getClassSortKey = function ($className) {
            $c = strtoupper(trim((string)$className));
            if (str_starts_with($c, 'VIII') || preg_match('/^(VIII|8)\b/i', $c)) {
                $level = 8;
                $sub = trim(preg_replace('/^(VIII|8)[\s\-_]*/i', '', $c));
            } elseif (str_starts_with($c, 'VII') || preg_match('/^(VII|7)\b/i', $c)) {
                $level = 7;
                $sub = trim(preg_replace('/^(VII|7)[\s\-_]*/i', '', $c));
            } elseif (str_starts_with($c, 'IX') || preg_match('/^(IX|9)\b/i', $c)) {
                $level = 9;
                $sub = trim(preg_replace('/^(IX|9)[\s\-_]*/i', '', $c));
            } else {
                $level = 10;
                $sub = $c;
            }
            return sprintf('%02d_%s', $level, $sub);
        };

        if ($sortBy === 'class') {
            $allocations = $allocations->sort(function ($a, $b) use ($getClassSortKey) {
                $classA = $getClassSortKey($a->student?->class_name ?? '');
                $classB = $getClassSortKey($b->student?->class_name ?? '');

                if ($classA !== $classB) {
                    return strcmp($classA, $classB);
                }

                // Dalam kelas yang sama, urutkan berdasarkan nomor peserta, lalu nama
                $numA = (int) preg_replace('/[^0-9]/', '', (string)$a->exam_number);
                $numB = (int) preg_replace('/[^0-9]/', '', (string)$b->exam_number);
                if ($numA !== $numB) {
                    return $numA <=> $numB;
                }

                return strcmp($a->student?->name ?? '', $b->student?->name ?? '');
            })->values();
        } else {
            // Urutan per ruangan lalu nomor meja
            $allocations = $allocations->sortBy([
                ['room_id', 'asc'],
                ['seat_number', 'asc'],
            ])->values();
        }

        // Daftar kelas yang sudah terurut untuk dropdown filter
        $allClasses = \App\Models\Student::where('school_id', $school->id)
            ->whereNotNull('class_name')
            ->distinct()
            ->pluck('class_name')
            ->toArray();
        usort($allClasses, fn($a, $b) => strcmp($getClassSortKey($a), $getClassSortKey($b)));

        $rooms = Room::where('school_id', $school->id)->orderBy('code')->get();

        $schedules = ExamSchedule::where('assessment_id', $assessment->id)
            ->orderBy('exam_date')
            ->orderBy('session_number')
            ->orderBy('time_start')
            ->get();

        return view('print.student-cards', compact(
            'school', 'assessment', 'allocations', 'allClasses', 'rooms', 'sortBy', 'pageMode', 'sideMode', 'schedules'
        ));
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

        $allRooms = Room::where('school_id', $school->id)->orderBy('code')->get();
        $selectedRoomId = $request->input('room_id', 'all');

        $roomsQuery = Room::where('school_id', $school->id);
        if ($selectedRoomId !== 'all') {
            $roomsQuery->where('id', $selectedRoomId);
        }
        $rooms = $roomsQuery->orderBy('code')->get();

        return view('print.desk-labels', compact('school', 'assessment', 'rooms', 'allRooms', 'selectedRoomId'));
    }

    public function deskNumbers(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $allRooms = Room::where('school_id', $school->id)->orderBy('code')->get();
        
        $selectedRoomId = $request->input('room_id', 'all');
        $perPage = (int) $request->input('per_page', 6);
        if (!in_array($perPage, [4, 6, 8])) {
            $perPage = 6;
        }

        $maxDesksInput = $request->input('max_desks', null);

        // Siapkan paket ruangan target
        $targetRooms = collect();
        if ($selectedRoomId === 'universal') {
            // Mode universal: 1 ruangan virtual tanpa label nama ruang spesifik
            $virtualRoom = new Room([
                'code' => '',
                'name' => 'Universal',
                'capacity' => $maxDesksInput ? (int)$maxDesksInput : 20,
            ]);
            $targetRooms->push($virtualRoom);
        } elseif ($selectedRoomId !== 'all') {
            $targetRoom = Room::where('school_id', $school->id)->find($selectedRoomId);
            if ($targetRoom) {
                $cloned = clone $targetRoom;
                if ($maxDesksInput) {
                    $cloned->capacity = (int)$maxDesksInput;
                }
                $targetRooms->push($cloned);
            } else {
                $targetRooms = $allRooms;
            }
        } else {
            $targetRooms = $allRooms->map(function ($r) use ($maxDesksInput) {
                $cloned = clone $r;
                if ($maxDesksInput) {
                    $cloned->capacity = (int)$maxDesksInput;
                }
                return $cloned;
            });
        }

        return view('print.desk-numbers', compact(
            'school', 'assessment', 'allRooms', 'targetRooms', 'selectedRoomId', 'perPage', 'maxDesksInput'
        ));
    }

    public function roomDoorLabels(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $roomsQuery = Room::where('school_id', $school->id);
        if ($request->filled('room_id')) {
            $roomsQuery->where('id', $request->room_id);
        }
        $rooms = $roomsQuery->orderBy('code')->get();

        return view('print.room-door-label', compact('school', 'assessment', 'rooms'));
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
