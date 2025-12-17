<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Phase;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- ADD THIS

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    /**
     * Get attendance for a phase
     */
    public function getPhaseAttendance(Phase $phase)
    {
        $attendance = $this->attendanceService->getPhaseAttendance($phase);
        $summary = $this->attendanceService->getAttendanceSummary($phase);

        return response()->json([
            'attendance' => $attendance,
            'summary' => $summary,
        ]);
    }

    /**
     * Mark single attendance
     */
    public function markAttendance(Request $request)
    {
        $request->validate([
            'aspirant_id' => 'required|exists:aspirants,id',
            'phase_id' => 'required|exists:phases,id',
            'status' => 'required|in:present,absent',
        ]);

        $attendance = $this->attendanceService->markAttendance(
            $request->aspirant_id,
            $request->phase_id,
            $request->status,
            $request->user()->id
        );

        return response()->json([
            'message' => 'Attendance marked successfully',
            'attendance' => $attendance,
        ]);
    }

    /**
     * Bulk mark attendance
     */
    public function bulkMarkAttendance(Request $request)
    {
        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.aspirant_id' => 'required|exists:aspirants,id',
            'attendances.*.phase_id' => 'required|exists:phases,id',
            'attendances.*.status' => 'required|in:present,absent',
        ]);

        $updated = $this->attendanceService->bulkMarkAttendance(
            $request->attendances,
            $request->user()->id
        );

        return response()->json([
            'message' => 'Bulk attendance marked successfully',
            'updated_count' => count($updated),
        ]);
    }

    /**
 * Finish installment phase and mark present aspirants as installed
 */
public function finishInstallment(Phase $phase)
{
    $batch = $phase->batch;

    DB::transaction(function () use ($phase, $batch) {
        // Get all aspirants marked present in this phase
        $presentIds = \App\Models\Attendance::where('phase_id', $phase->id)
            ->where('status', 'present')
            ->pluck('aspirant_id');

        // Mark them as installed
        if ($presentIds->isNotEmpty()) {
            $batch->aspirants()
                ->whereIn('id', $presentIds)
                ->update(['is_installed' => true]);
        }

        // Complete phase
        $phase->update(['status' => 'completed']);

        // Complete batch
        $batch->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);
    });

    return response()->json([
        'message' => 'Installment phase finished successfully',
    ]);
}

}
