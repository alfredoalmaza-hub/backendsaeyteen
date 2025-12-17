<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Phase;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Mark attendance for an aspirant in a phase
     */
    public function markAttendance(int $aspirantId, int $phaseId, string $status, int $userId): Attendance
    {
        $attendance = Attendance::where('aspirant_id', $aspirantId)
            ->where('phase_id', $phaseId)
            ->firstOrFail();

        $attendance->update([
            'status' => $status,
            'marked_by' => $userId,
            'marked_at' => now(),
        ]);

        return $attendance;
    }

    /**
     * Get attendance for a phase
     */
    public function getPhaseAttendance(Phase $phase)
    {
        return Attendance::where('phase_id', $phase->id)
            ->with(['aspirant.zone', 'aspirant.chapel', 'markedBy'])
            ->get();
    }

    /**
     * Get attendance summary for a phase
     */
    public function getAttendanceSummary(Phase $phase): array
    {
        $summary = Attendance::where('phase_id', $phase->id)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present')
            ->selectRaw('SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent')
            ->selectRaw('SUM(CASE WHEN status IS NULL THEN 1 ELSE 0 END) as unmarked')
            ->first();

        $total = $summary->total ?? 0;
        $present = $summary->present ?? 0;

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $summary->absent ?? 0,
            'unmarked' => $summary->unmarked ?? 0,
            'percentage_present' => $total > 0 ? round(($present / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Bulk mark attendance
     */
    public function bulkMarkAttendance(array $attendanceData, int $userId): array
    {
        $updated = [];

        DB::transaction(function () use ($attendanceData, $userId, &$updated) {
            foreach ($attendanceData as $data) {
                $attendance = $this->markAttendance(
                    $data['aspirant_id'],
                    $data['phase_id'],
                    $data['status'],
                    $userId
                );
                $updated[] = $attendance;
            }
        });

        return $updated;
    }
}
