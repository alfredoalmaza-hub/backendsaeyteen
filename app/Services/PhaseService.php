<?php

namespace App\Services;

use App\Models\Phase;
use App\Models\Attendance;
use App\Models\Batch;
use Illuminate\Support\Facades\DB;

class PhaseService
{
    /**
     * Check if phase can be activated
     */
    public function canActivatePhase(Phase $phase): array
    {
        $batch = $phase->batch;

        // Phase 1 can be activated if batch is active
        if ($phase->phase_number === 1) {
            if ($batch->status !== 'active') {
                return [
                    'can_activate' => false,
                    'reason' => 'Batch must be activated first',
                ];
            }
            return ['can_activate' => true];
        }

        // Other phases require previous phase to be completed
        $previousPhase = $batch->phases()
            ->where('phase_number', $phase->phase_number - 1)
            ->first();

        if (!$previousPhase || $previousPhase->status !== 'completed') {
            return [
                'can_activate' => false,
                'reason' => 'Previous phase must be completed first',
            ];
        }

        return ['can_activate' => true];
    }

    /**
     * Activate phase (President only)
     */
    public function activatePhase(Phase $phase, int $userId): Phase
    {
        return DB::transaction(function () use ($phase, $userId) {
            $phase->update([
                'status' => 'active',
                'activated_by' => $userId,
                'activated_at' => now(),
            ]);

            // Create attendance records for all aspirants in this batch
            $aspirants = $phase->batch->aspirants;

            foreach ($aspirants as $aspirant) {
                // Check if attendance already exists
                $existingAttendance = Attendance::where('aspirant_id', $aspirant->id)
                    ->where('phase_id', $phase->id)
                    ->first();

                if (!$existingAttendance) {
                    Attendance::create([
                        'aspirant_id' => $aspirant->id,
                        'phase_id' => $phase->id,
                    ]);
                }
            }

            return $phase;
        });
    }

    /**
     * Complete phase (President only)
     */
    public function completePhase(Phase $phase): Phase
    {
        // Complete the phase
        $phase->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // If this is the Installment phase, mark aspirants as installed
        if (strtolower($phase->name) === 'installment' || $phase->phase_number === 5) {
            // Get all attendances marked as 'present' for this phase
            $presentAttendances = $phase->attendances()->where('status', 'present')->get();

            foreach ($presentAttendances as $attendance) {
                $aspirant = $attendance->aspirant;
                if ($aspirant) {
                    $aspirant->update(['installed' => true]);
                }
            }
        }

        return $phase;
    }

    /**
     * Reset phase attendance (President only)
     */
    public function resetPhaseAttendance(Phase $phase): Phase
    {
        Attendance::where('phase_id', $phase->id)
            ->update([
                'status' => null,
                'marked_by' => null,
                'marked_at' => null,
            ]);

        return $phase;
    }

    /**
     * Reactivate phase (President only)
     * Can only reactivate if next phase is not activated
     */
    public function reactivatePhase(Phase $phase): Phase
    {
        $batch = $phase->batch;

        // Check if next phase is activated
        $nextPhase = $batch->phases()
            ->where('phase_number', $phase->phase_number + 1)
            ->first();

        if ($nextPhase && $nextPhase->status !== 'pending') {
            throw new \Exception('Cannot reactivate phase. Next phase is already activated.');
        }

        $phase->update([
            'status' => 'active',
            'completed_at' => null,
        ]);

        return $phase;
    }
}
