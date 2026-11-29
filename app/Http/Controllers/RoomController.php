<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Room;
use App\Models\School;
use App\Models\Student;
use App\Services\DistributionEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    protected function getActiveContext()
    {
        $school = School::firstOrFail();
        $assessment = Assessment::where('school_id', $school->id)->where('is_active', true)->firstOrFail();
        return [$school, $assessment];
    }

    /**
     * Tambah Satu Ruangan Baru
     */
    public function store(Request $request, DistributionEngine $engine)
    {
        [$school, $assessment] = $this->getActiveContext();

        $request->validate([
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1|max:100',
            'columns_count' => 'required|integer|min:2|max:10',
        ]);

        $code = strtoupper(trim($request->code));

        if (Room::where('school_id', $school->id)->where('code', $code)->exists()) {
            return back()->with('error', "Ruangan dengan kode {$code} sudah ada. Silakan gunakan kode lain.");
        }

        Room::create([
            'school_id' => $school->id,
            'code' => $code,
            'name' => trim($request->name),
            'capacity' => (int) $request->capacity,
            'columns_count' => (int) $request->columns_count,
        ]);

        // Jika sudah ada murid, otomatis re-alokasi agar ruangan baru langsung terpakai
        if (Student::where('school_id', $school->id)->exists()) {
            $engine->allocate($assessment, 'interleaved_class');
        }

        return redirect()->route('rooms')->with('success', "Ruangan {$code} ({$request->name}) berhasil ditambahkan dengan kapasitas {$request->capacity} meja.");
    }

    /**
     * Update Ruangan
     */
    public function update(Request $request, Room $room, DistributionEngine $engine)
    {
        [$school, $assessment] = $this->getActiveContext();

        $request->validate([
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1|max:100',
            'columns_count' => 'required|integer|min:2|max:10',
        ]);

        $code = strtoupper(trim($request->code));

        if (Room::where('school_id', $school->id)->where('code', $code)->where('id', '!=', $room->id)->exists()) {
            return back()->with('error', "Ruangan dengan kode {$code} sudah digunakan ruangan lain.");
        }

        $room->update([
            'code' => $code,
            'name' => trim($request->name),
            'capacity' => (int) $request->capacity,
            'columns_count' => (int) $request->columns_count,
        ]);

        if (Student::where('school_id', $school->id)->exists()) {
            $engine->allocate($assessment, 'interleaved_class');
        }

        return redirect()->route('rooms')->with('success', "Data Ruangan {$code} berhasil diperbarui.");
    }

    /**
     * Hapus Ruangan
     */
    public function destroy(Room $room, DistributionEngine $engine)
    {
        [$school, $assessment] = $this->getActiveContext();
        $code = $room->code;

        $room->delete();

        if (Student::where('school_id', $school->id)->exists()) {
            $engine->allocate($assessment, 'interleaved_class');
        }

        return redirect()->route('rooms')->with('success', "Ruangan {$code} berhasil dihapus.");
    }

    /**
     * Generator Ruang Cepat (Bisa buat 10, 15, 20, 30 ruang sekaligus)
     */
    public function generateBatch(Request $request, DistributionEngine $engine)
    {
        [$school, $assessment] = $this->getActiveContext();

        $request->validate([
            'count' => 'required|integer|min:1|max:50',
            'capacity' => 'required|integer|min:1|max:100',
            'columns_count' => 'required|integer|min:2|max:10',
            'mode' => 'required|in:append,replace',
        ]);

        $count = (int) $request->count;
        $capacity = (int) $request->capacity;
        $columns = (int) $request->columns_count;
        $mode = $request->mode;

        DB::transaction(function () use ($school, $count, $capacity, $columns, $mode) {
            if ($mode === 'replace') {
                Room::where('school_id', $school->id)->delete();
                $startIndex = 1;
            } else {
                $maxExisting = Room::where('school_id', $school->id)->count();
                $startIndex = $maxExisting + 1;
            }

            for ($i = 0; $i < $count; $i++) {
                $num = $startIndex + $i;
                $code = sprintf('R-%02d', $num);
                $name = sprintf('Ruang %02d', $num);

                Room::create([
                    'school_id' => $school->id,
                    'code' => $code,
                    'name' => $name,
                    'capacity' => $capacity,
                    'columns_count' => $columns,
                ]);
            }
        });

        if (Student::where('school_id', $school->id)->exists()) {
            $engine->allocate($assessment, 'interleaved_class');
        }

        $totalRooms = Room::where('school_id', $school->id)->count();
        $totalCap = Room::where('school_id', $school->id)->sum('capacity');

        return redirect()->route('rooms')->with('success', "Generator Berhasil! Saat ini tersedia {$totalRooms} ruangan ujian dengan total daya tampung {$totalCap} peserta.");
    }
}
