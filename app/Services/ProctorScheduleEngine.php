<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Proctor;
use App\Models\ProctorAssignment;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class ProctorScheduleEngine
{
    /**
     * Auto generate fair and conflict-free proctor assignments.
     *
     * @param Assessment $assessment
     * @return array
     */
    public function generate(Assessment $assessment): array
    {
        return DB::transaction(function () use ($assessment) {
            // Clear existing assignments for this assessment
            ProctorAssignment::where('assessment_id', $assessment->id)->delete();

            $schedules = $assessment->examSchedules()->orderBy('exam_date')->orderBy('session_number')->get();
            $rooms = Room::where('school_id', $assessment->school_id)->orderBy('code')->get();
            $proctors = Proctor::where('school_id', $assessment->school_id)->get();

            if ($schedules->isEmpty() || $rooms->isEmpty() || $proctors->isEmpty()) {
                throw new \RuntimeException('Data jadwal ujian, ruang, atau pengawas belum lengkap.');
            }

            $totalAssignments = 0;
            $proctorPool = $proctors->shuffle(); // Start with varied distribution
            $proctorIndex = 0;
            $proctorCount = $proctorPool->count();

            foreach ($schedules as $schedule) {
                $assignedInThisSlot = [];

                foreach ($rooms as $roomIndex => $room) {
                    // Find an eligible proctor (not already assigned in this slot, and preferably not teaching the subject)
                    $chosenProctor = null;
                    $attempts = 0;

                    while ($attempts < $proctorCount) {
                        $candidate = $proctorPool[$proctorIndex % $proctorCount];
                        $proctorIndex++;
                        $attempts++;

                        // Conflict check 1: Already assigned to another room in this identical schedule/time slot
                        if (in_array($candidate->id, $assignedInThisSlot)) {
                            continue;
                        }

                        // Conflict check 2: Integrity check - Avoid teacher proctoring their own subject
                        $isOwnSubject = $candidate->subject && stripos($schedule->subject_name, $candidate->subject) !== false;
                        if ($isOwnSubject && $attempts < ($proctorCount - 2)) {
                            // Skip if we still have alternative choices
                            continue;
                        }

                        $chosenProctor = $candidate;
                        break;
                    }

                    // Fallback if strict search exhausted
                    if (!$chosenProctor) {
                        $chosenProctor = $proctorPool[$proctorIndex % $proctorCount];
                        $proctorIndex++;
                    }

                    $assignedInThisSlot[] = $chosenProctor->id;

                    ProctorAssignment::create([
                        'assessment_id' => $assessment->id,
                        'exam_schedule_id' => $schedule->id,
                        'room_id' => $room->id,
                        'proctor_id' => $chosenProctor->id,
                        'duty_role' => 'Pengawas Utama',
                    ]);

                    $totalAssignments++;
                }
            }

            return [
                'total_schedules' => $schedules->count(),
                'rooms_count' => $rooms->count(),
                'total_assigned' => $totalAssignments,
            ];
        });
    }
}
