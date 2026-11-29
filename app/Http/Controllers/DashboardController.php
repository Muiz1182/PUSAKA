<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\ExamSchedule;
use App\Models\Proctor;
use App\Models\Room;
use App\Models\School;
use App\Models\SeatAllocation;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected function getActiveContext()
    {
        $school = School::firstOrCreate([], [
            'name' => 'SMP NEGERI 1 PUSAKA',
            'npsn' => '20108976',
            'principal_name' => 'Dr. H. Bambang Suryono, M.Pd.',
        ]);

        $assessment = Assessment::firstOrCreate(
            ['school_id' => $school->id, 'is_active' => true],
            [
                'name' => 'Asesmen Sumatif Akhir Semester (ASAS) Ganjil',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
            ]
        );

        return [$school, $assessment];
    }

    public function index()
    {
        [$school, $assessment] = $this->getActiveContext();

        $stats = [
            'students_count' => Student::where('school_id', $school->id)->count(),
            'allocated_count' => SeatAllocation::where('assessment_id', $assessment->id)->count(),
            'rooms_count' => Room::where('school_id', $school->id)->count(),
            'total_capacity' => Room::where('school_id', $school->id)->sum('capacity'),
            'proctors_count' => Proctor::where('school_id', $school->id)->count(),
            'schedules_count' => ExamSchedule::where('assessment_id', $assessment->id)->count(),
        ];

        $rooms = Room::where('school_id', $school->id)
            ->withCount(['seatAllocations' => function ($q) use ($assessment) {
                $q->where('assessment_id', $assessment->id);
            }])
            ->orderBy('code')
            ->get();

        $schedules = ExamSchedule::where('assessment_id', $assessment->id)
            ->withCount('assignments')
            ->orderBy('exam_date')
            ->orderBy('session_number')
            ->get();

        return view('dashboard.index', compact('school', 'assessment', 'stats', 'rooms', 'schedules'));
    }

    public function rooms()
    {
        [$school, $assessment] = $this->getActiveContext();

        $rooms = Room::where('school_id', $school->id)
            ->with(['seatAllocations.student'])
            ->orderBy('code')
            ->get();

        return view('dashboard.rooms', compact('school', 'assessment', 'rooms'));
    }

    public function students(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $query = Student::where('school_id', $school->id);

        if ($request->filled('class_name')) {
            $query->where('class_name', $request->class_name);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('class_name')->orderBy('name')->paginate(20)->withQueryString();
        $classes = Student::where('school_id', $school->id)->distinct()->pluck('class_name')->sort();

        return view('dashboard.students', compact('school', 'assessment', 'students', 'classes'));
    }

    public function proctors()
    {
        [$school, $assessment] = $this->getActiveContext();

        $proctors = Proctor::where('school_id', $school->id)
            ->withCount(['assignments' => function ($q) use ($assessment) {
                $q->where('assessment_id', $assessment->id);
            }])
            ->orderBy('name')
            ->get();

        $schedules = ExamSchedule::where('assessment_id', $assessment->id)
            ->with(['assignments.proctor', 'assignments.room'])
            ->orderBy('exam_date')
            ->get();

        return view('dashboard.proctors', compact('school', 'assessment', 'proctors', 'schedules'));
    }

    public function settings()
    {
        [$school, $assessment] = $this->getActiveContext();
        return view('dashboard.settings', compact('school', 'assessment'));
    }

    public function updateSchool(Request $request)
    {
        [$school] = $this->getActiveContext();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'npsn' => 'required|string|max:20',
            'header_line_1' => 'nullable|string|max:255',
            'header_line_2' => 'nullable|string|max:255',
            'address' => 'required|string',
            'subdistrict' => 'required|string',
            'regency' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'required|string|max:10',
            'phone' => 'required|string',
            'email' => 'required|email',
            'website' => 'nullable|string',
            'principal_name' => 'required|string',
            'principal_nip' => 'required|string',
            'committee_leader_name' => 'required|string',
            'committee_leader_nip' => 'required|string',
            'logo_left' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'logo_right' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'card_header_line_1' => 'nullable|string|max:255',
            'card_header_line_2' => 'nullable|string|max:255',
            'card_school_name' => 'nullable|string|max:255',
            'card_school_address' => 'nullable|string|max:255',
            'card_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'label_header_line_1' => 'nullable|string|max:255',
            'label_header_line_2' => 'nullable|string|max:255',
            'label_school_name' => 'nullable|string|max:255',
            'label_school_address' => 'nullable|string|max:255',
            'label_city_date' => 'nullable|string|max:255',
            'label_signer_title' => 'nullable|string|max:255',
            'label_signer_name' => 'nullable|string|max:255',
            'label_signer_nip' => 'nullable|string|max:255',
            'label_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'label_stamp' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'idcard_header_line_1' => 'nullable|string|max:255',
            'idcard_school_name' => 'nullable|string|max:255',
            'idcard_sub_title' => 'nullable|string|max:255',
            'idcard_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        $validated['show_logo_left'] = $request->has('show_logo_left');
        $validated['show_logo_right'] = $request->has('show_logo_right');

        // Pastikan penandatangan label meja otomatis mengikuti Kepala Sekolah dari pengaturan
        if (empty($validated['label_signer_name'])) {
            $validated['label_signer_name'] = $validated['principal_name'];
        }
        if (empty($validated['label_signer_nip'])) {
            $validated['label_signer_nip'] = $validated['principal_nip'];
        }
        if (empty($validated['label_signer_title'])) {
            $validated['label_signer_title'] = 'Kepala ' . ($validated['label_school_name'] ?? $validated['name']);
        }

        // Handle Logo Kiri Upload / Remove
        if ($request->has('remove_logo_left')) {
            $validated['logo_left_url'] = null;
        } elseif ($request->hasFile('logo_left')) {
            $path = $request->file('logo_left')->store('logos', 'public');
            $validated['logo_left_url'] = \Illuminate\Support\Facades\Storage::url($path);
        }

        // Handle Logo Kanan Upload / Remove
        if ($request->has('remove_logo_right')) {
            $validated['logo_right_url'] = null;
        } elseif ($request->hasFile('logo_right')) {
            $path = $request->file('logo_right')->store('logos', 'public');
            $validated['logo_right_url'] = \Illuminate\Support\Facades\Storage::url($path);
        }

        // Handle Logo Khusus Kartu Peserta
        if ($request->has('remove_card_logo')) {
            $validated['card_logo_url'] = null;
        } elseif ($request->hasFile('card_logo')) {
            $path = $request->file('card_logo')->store('logos', 'public');
            $validated['card_logo_url'] = \Illuminate\Support\Facades\Storage::url($path);
        }

        // Handle Logo Khusus Label Meja
        if ($request->has('remove_label_logo')) {
            $validated['label_logo_url'] = null;
        } elseif ($request->hasFile('label_logo')) {
            $path = $request->file('label_logo')->store('logos', 'public');
            $validated['label_logo_url'] = \Illuminate\Support\Facades\Storage::url($path);
        }

        // Handle Stempel & TTD Label Meja
        if ($request->has('remove_label_stamp')) {
            $validated['label_stamp_url'] = null;
        } elseif ($request->hasFile('label_stamp')) {
            $path = $request->file('label_stamp')->store('logos', 'public');
            $validated['label_stamp_url'] = \Illuminate\Support\Facades\Storage::url($path);
        }

        // Handle Logo Khusus Kartu Panitia / ID Card
        if ($request->has('remove_idcard_logo')) {
            $validated['idcard_logo_url'] = null;
        } elseif ($request->hasFile('idcard_logo')) {
            $path = $request->file('idcard_logo')->store('logos', 'public');
            $validated['idcard_logo_url'] = \Illuminate\Support\Facades\Storage::url($path);
        }

        unset($validated['logo_left'], $validated['logo_right'], $validated['card_logo'], $validated['label_logo'], $validated['label_stamp'], $validated['idcard_logo']);

        $school->update($validated);
        return back()->with('success', 'Data Kop Surat, Logo, dan Identitas Sekolah berhasil diperbarui.');
    }
}
