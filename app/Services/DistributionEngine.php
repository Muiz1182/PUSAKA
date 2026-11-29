<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Room;
use App\Models\SeatAllocation;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DistributionEngine
{
    /**
     * Auto allocate seats for an assessment.
     *
     * @param Assessment $assessment
     * @param string $strategy 'interleaved_class' | 'sequential'
     * @return array Summary of distribution
     */
    public function allocate(Assessment $assessment, string $strategy = 'interleaved_class'): array
    {
        return DB::transaction(function () use ($assessment, $strategy) {
            // Bersihkan alokasi sebelumnya untuk asesmen ini
            SeatAllocation::where('assessment_id', $assessment->id)->delete();

            $students = Student::where('school_id', $assessment->school_id)
                ->orderBy('class_name')
                ->orderBy('name')
                ->get();

            if ($students->isEmpty()) {
                return [
                    'total_students' => 0,
                    'allocated' => 0,
                    'rooms_used' => 0,
                    'strategy' => $strategy,
                ];
            }

            // Cek apakah data murid memiliki target Ruang yang ditentukan secara eksplisit
            $hasExplicitRooms = $students->filter(fn($s) => !empty($s->room_target))->count() > 0;

            if ($hasExplicitRooms) {
                // Kelompokkan siswa per target ruangan yang sudah diinput
                $studentsByRoom = $students->groupBy(function ($s) {
                    $targetRoomRaw = trim((string) $s->room_target);
                    $roomNum = (int) preg_replace('/[^0-9]/', '', $targetRoomRaw) ?: 1;
                    return $roomNum;
                })->sortKeys();

                $allocatedCount = 0;
                $usedRoomIds = [];

                foreach ($studentsByRoom as $roomNum => $roomStudents) {
                    $roomCode = sprintf('R-%02d', $roomNum);
                    $roomName = 'Ruang ' . sprintf('%02d', $roomNum);

                    $room = Room::firstOrCreate(
                        ['school_id' => $assessment->school_id, 'code' => $roomCode],
                        ['name' => $roomName, 'capacity' => max(20, $roomStudents->count()), 'columns_count' => 4]
                    );

                    // Pastikan kapasitas ruangan mencukupi seluruh siswa di ruangan ini
                    if ($room->capacity < $roomStudents->count()) {
                        $room->update(['capacity' => $roomStudents->count()]);
                    }

                    $usedRoomIds[$room->id] = true;

                    // ALOKASI TEMPAT DUDUK: Tidak ada yang sebangku satu kelas.
                    // Sisa siswa kelas lain duduk sendirian di mejanya masing-masing.
                    $roomAllocated = $this->allocateRoomSeats($assessment, $room, $roomStudents);
                    $allocatedCount += $roomAllocated;
                }

                return [
                    'total_students' => $students->count(),
                    'allocated' => $allocatedCount,
                    'rooms_used' => count($usedRoomIds),
                    'strategy' => 'explicit_room_cross_desk',
                ];
            }

            // Pastikan ruangan ujian tersedia cukup untuk menampung seluruh siswa
            $this->ensureSufficientRooms($assessment->school_id, $students->count());

            $rooms = Room::where('school_id', $assessment->school_id)
                ->orderBy('code')
                ->get();

            // Susun urutan siswa berdasarkan strategi (Campur Silang atau Urut)
            $orderedStudents = $this->prepareStudentPool($students, $strategy);

            $currentRoomIndex = 0;
            $currentSeatNumber = 1;
            $allocatedCount = 0;

            // Tracking nomor urut per jenjang kelas untuk format 7001, 8001, 9001
            $levelCounters = [];

            foreach ($orderedStudents as $student) {
                if ($currentRoomIndex >= $rooms->count()) {
                    // Jika ruangan habis, berhenti
                    break;
                }

                $room = $rooms[$currentRoomIndex];

                // Nomor Peserta diambil langsung dari NIS murid yang telah diinput di data murid
                $examNumber = !empty($student->nis) ? trim((string) $student->nis) : $this->generateExamNumber($student, $levelCounters);

                SeatAllocation::create([
                    'assessment_id' => $assessment->id,
                    'room_id' => $room->id,
                    'student_id' => $student->id,
                    'seat_number' => $currentSeatNumber,
                    'session_number' => 1,
                    'exam_number' => $examNumber,
                ]);

                $allocatedCount++;
                $currentSeatNumber++;

                if ($currentSeatNumber > $room->capacity) {
                    $currentRoomIndex++;
                    $currentSeatNumber = 1;
                }
            }

            $roomsUsed = $allocatedCount > 0 ? min($currentRoomIndex + ($currentSeatNumber > 1 ? 1 : 0), $rooms->count()) : 0;

            return [
                'total_students' => $students->count(),
                'allocated' => $allocatedCount,
                'rooms_used' => $roomsUsed,
                'strategy' => $strategy,
            ];
        });
    }

    /**
     * Generate Nomor Peserta sesuai format contoh foto: 7001, 7002, 8001, dll.
     */
    protected function generateExamNumber(Student $student, array &$levelCounters): string
    {
        $class = strtoupper(trim($student->class_name));
        $level = '7';

        if (str_starts_with($class, 'IX') || preg_match('/\bIX\b/i', $class) || str_starts_with($class, '9')) {
            $level = '9';
        } elseif (str_starts_with($class, 'VIII') || preg_match('/\bVIII\b/i', $class) || str_starts_with($class, '8')) {
            $level = '8';
        } elseif (str_starts_with($class, 'VII') || preg_match('/\bVII\b/i', $class) || str_starts_with($class, '7')) {
            $level = '7';
        } elseif (preg_match('/(\d+)/', $class, $matches)) {
            $level = substr($matches[1], 0, 1);
        }

        if (!isset($levelCounters[$level])) {
            $levelCounters[$level] = 1;
        } else {
            $levelCounters[$level]++;
        }

        return sprintf('%s%03d', $level, $levelCounters[$level]);
    }

    /**
     * Memastikan kapasitas ruangan cukup menampung semua murid yang diinput.
     */
    protected function ensureSufficientRooms(int $schoolId, int $totalStudents): void
    {
        $currentCapacity = Room::where('school_id', $schoolId)->sum('capacity') ?: 0;
        $roomCount = Room::where('school_id', $schoolId)->count();

        // Jika belum ada ruangan sama sekali, buat minimal ruangan awal
        if ($roomCount === 0) {
            $neededRooms = max(1, (int) ceil($totalStudents / 20));
            for ($i = 1; $i <= $neededRooms; $i++) {
                Room::create([
                    'school_id' => $schoolId,
                    'code' => sprintf('R-%02d', $i),
                    'name' => sprintf('Ruang %02d', $i),
                    'capacity' => 20,
                    'columns_count' => 4,
                ]);
            }
            return;
        }

        // Jika kapasitas kurang dari jumlah siswa, tambahkan ruangan baru secara otomatis
        if ($currentCapacity < $totalStudents) {
            $deficit = $totalStudents - $currentCapacity;
            $roomsToAdd = (int) ceil($deficit / 20);

            for ($i = 1; $i <= $roomsToAdd; $i++) {
                $newIndex = $roomCount + $i;
                Room::create([
                    'school_id' => $schoolId,
                    'code' => sprintf('R-%02d', $newIndex),
                    'name' => sprintf('Ruang %02d', $newIndex),
                    'capacity' => 20,
                    'columns_count' => 4,
                ]);
            }
        }
    }

    /**
     * Susun pool siswa berdasarkan strategi (Campur Silang atau Urut).
     */
    protected function prepareStudentPool($students, string $strategy)
    {
        if ($strategy === 'sequential') {
            return $students;
        }

        if ($strategy === 'interleaved_class') {
            // Kelompokkan per kelas dan selang-seling (Meja 1 Kelas A, Meja 2 Kelas B, dst.)
            $byClass = $students->groupBy('class_name');
            $classKeys = $byClass->keys()->toArray();
            $interleaved = collect();

            $maxPerClass = $byClass->map->count()->max();

            for ($i = 0; $i < $maxPerClass; $i++) {
                foreach ($classKeys as $key) {
                    if (isset($byClass[$key][$i])) {
                        $interleaved->push($byClass[$key][$i]);
                    }
                }
            }

            return $interleaved;
        }

        return $students;
    }

    /**
     * Mengalokasikan kursi untuk siswa di satu ruangan:
     * - Siswa Kelas 1 menempati Kursi Kiri (Seat 1, 3, 5, ...)
     * - Siswa Kelas 2 menempati Kursi Kanan (Seat 2, 4, 6, ...)
     * - Tidak ada siswa yang sebangku satu kelas.
     * - Jika satu kelas sudah penuh/habis, sisa siswa kelas lain DUDUK SENDIRIAN di mejanya masing-masing
     *   (sisi sebelahnya dibiarkan KOSONG).
     */
    protected function allocateRoomSeats(Assessment $assessment, Room $room, $roomStudents): int
    {
        $byClass = $roomStudents->groupBy('class_name');

        if ($byClass->count() <= 1) {
            // Jika dalam satu ruangan hanya ada 1 kelas, tempatkan 1 siswa per meja (kursi kiri saja)
            $studentsList = $roomStudents->sortBy('nis')->values();
            $allocated = 0;
            foreach ($studentsList as $idx => $st) {
                $seatNumber = ($idx * 2) + 1; // Duduk sendirian di tiap meja (Kursi Kiri)
                $examNum = !empty($st->nis) ? trim((string)$st->nis) : (string)(7000 + $idx + 1);

                SeatAllocation::create([
                    'assessment_id' => $assessment->id,
                    'room_id' => $room->id,
                    'student_id' => $st->id,
                    'seat_number' => $seatNumber,
                    'session_number' => 1,
                    'exam_number' => $examNum,
                ]);
                $allocated++;
            }
            return $allocated;
        }

        // Helper bobot jenjang: VII (7) < VIII (8) < IX (9)
        $getLevelWeight = function ($className) {
            $cn = strtoupper(trim((string)$className));
            if (str_starts_with($cn, 'IX') || preg_match('/\bIX\b/i', $cn) || str_starts_with($cn, '9')) {
                return 9;
            }
            if (str_starts_with($cn, 'VIII') || preg_match('/\bVIII\b/i', $cn) || str_starts_with($cn, '8')) {
                return 8;
            }
            if (str_starts_with($cn, 'VII') || preg_match('/\bVII\b/i', $cn) || str_starts_with($cn, '7')) {
                return 7;
            }
            return 10;
        };

        // Urutkan kelas berdasarkan jenjang kelas (7 < 8 < 9):
        // - Jika VII dipasangkan dengan VIII: VII di Kiri (Group 1), VIII di Kanan (Group 2)
        // - Jika VII dipasangkan dengan IX: VII di Kiri (Group 1), IX di Kanan (Group 2)
        // - Jika kelas VII sudah habis dan VIII dipasangkan dengan IX: VIII di Kiri (Group 1), IX tetap di Kanan (Group 2)
        $sortedClasses = $byClass->sort(function ($studentsA, $studentsB) use ($getLevelWeight) {
            $classA = $studentsA->first()->class_name ?? '';
            $classB = $studentsB->first()->class_name ?? '';
            $weightA = $getLevelWeight($classA);
            $weightB = $getLevelWeight($classB);
            if ($weightA !== $weightB) {
                return $weightA <=> $weightB;
            }
            return strcmp($classA, $classB);
        });
        $classNames = $sortedClasses->keys()->all();

        // Group 1: Kelas dengan jenjang lebih rendah (Kursi Kiri: Seat 1, 3, 5, ...), terurut NIS
        $group1 = $sortedClasses[$classNames[0]]->sortBy('nis')->values()->all();

        // Group 2: Kelas dengan jenjang lebih tinggi (Kursi Kanan: Seat 2, 4, 6, ...), terurut NIS
        $group2 = isset($classNames[1]) ? $sortedClasses[$classNames[1]]->sortBy('nis')->values()->all() : [];

        // Jika ada kelas tambahan ke-3 dst, gabungkan ke group2
        for ($c = 2; $c < count($classNames); $c++) {
            $extra = $sortedClasses[$classNames[$c]]->sortBy('nis')->values()->all();
            $group2 = array_merge($group2, $extra);
        }

        $maxDesks = max(count($group1), count($group2));
        $allocated = 0;

        for ($k = 0; $k < $maxDesks; $k++) {
            $deskNumber = $k + 1;
            $seatLeftNumber = ($deskNumber * 2) - 1; // Kursi Kiri Meja k+1 (1, 3, 5, 7, ...)
            $seatRightNumber = $deskNumber * 2;      // Kursi Kanan Meja k+1 (2, 4, 6, 8, ...)

            // Kursi Kiri: Siswa Group 1 (Kelas A). Jika group1 sudah habis, kursi ini dibiarkan KOSONG!
            if (isset($group1[$k])) {
                $st1 = $group1[$k];
                $examNum1 = !empty($st1->nis) ? trim((string)$st1->nis) : (string)(7000 + $allocated + 1);

                SeatAllocation::create([
                    'assessment_id' => $assessment->id,
                    'room_id' => $room->id,
                    'student_id' => $st1->id,
                    'seat_number' => $seatLeftNumber,
                    'session_number' => 1,
                    'exam_number' => $examNum1,
                ]);
                $allocated++;
            }

            // Kursi Kanan: Siswa Group 2 (Kelas B). Jika group2 sudah habis, kursi ini dibiarkan KOSONG!
            if (isset($group2[$k])) {
                $st2 = $group2[$k];
                $examNum2 = !empty($st2->nis) ? trim((string)$st2->nis) : (string)(7000 + $allocated + 1);

                SeatAllocation::create([
                    'assessment_id' => $assessment->id,
                    'room_id' => $room->id,
                    'student_id' => $st2->id,
                    'seat_number' => $seatRightNumber,
                    'session_number' => 1,
                    'exam_number' => $examNum2,
                ]);
                $allocated++;
            }
        }

        return $allocated;
    }
}
