<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\School;
use App\Services\DistributionEngine;
use App\Services\ProctorScheduleEngine;
use Illuminate\Http\Request;

class DistributionController extends Controller
{
    public function allocateSeats(Request $request, DistributionEngine $engine)
    {
        $school = School::firstOrFail();
        $assessment = Assessment::where('school_id', $school->id)->where('is_active', true)->firstOrFail();

        $strategy = $request->input('strategy', 'interleaved_class');

        try {
            $result = $engine->allocate($assessment, $strategy);
            return back()->with('success', "Otomasi Berhasil: {$result['allocated']} siswa berhasil dialokasikan ke {$result['rooms_used']} ruangan ujian menggunakan strategi " . ($strategy === 'interleaved_class' ? 'Campur Silang Antar Kelas' : 'Urut Kelas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan alokasi ruang: ' . $e->getMessage());
        }
    }

    public function generateProctorSchedule(Request $request, ProctorScheduleEngine $engine)
    {
        $school = School::firstOrFail();
        $assessment = Assessment::where('school_id', $school->id)->where('is_active', true)->firstOrFail();

        try {
            $result = $engine->generate($assessment);
            return back()->with('success', "Otomasi Berhasil: {$result['total_assigned']} tugas pengawasan ujian telah di-rolling secara adil tanpa bentrok jadwal.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyusun jadwal pengawas: ' . $e->getMessage());
        }
    }
}
