<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Phase;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BatchService
{
    /**
     * Generate batch name
     * Format: "YYYY-N" (e.g. 2025-1, 2025-2)
     */
    public function generateBatchName(): string
    {
        $year = Carbon::now()->year;

        $count = Batch::where('name', 'like', "{$year}-%")->count() + 1;
        $name = "{$year}-{$count}";

        while (Batch::where('name', $name)->exists()) {
            $count++;
            $name = "{$year}-{$count}";
        }

        return $name;
    }

    /**
     * Check if an active batch exists
     */
    public function hasActiveBatch(): bool
    {
        return Batch::where('status', 'active')->exists();
    }

    /**
     * Get the active batch (SAFE)
     */
    public function getActiveBatch(): ?Batch
    {
        return Batch::where('status', 'active')
            ->orderBy('activated_at', 'desc')
            ->first();
    }

    /**
     * Create a new batch with phases
     */
    public function createBatch(int $userId): Batch
    {
        return DB::transaction(function () use ($userId) {

            $batch = Batch::create([
                'name'       => $this->generateBatchName(),
                'status'     => 'draft',
                'created_by' => $userId,
            ]);

            $phases = [
                ['phase_number' => 1, 'name' => 'Phase 1'],
                ['phase_number' => 2, 'name' => 'Phase 2'],
                ['phase_number' => 3, 'name' => 'Phase 3'],
                ['phase_number' => 4, 'name' => 'Phase 4'],
                ['phase_number' => 5, 'name' => 'Installment'],
            ];

            foreach ($phases as $phase) {
                Phase::create([
                    'batch_id'     => $batch->id,
                    'phase_number' => $phase['phase_number'],
                    'name'         => $phase['name'],
                    'status'       => 'pending',
                ]);
            }

            return $batch;
        });
    }

    /**
     * Activate batch
     */
    public function activateBatch(Batch $batch, int $userId): Batch
    {
        $batch->update([
            'status'       => 'active',
            'activated_at' => now(),
        ]);

        return $batch;
    }

    /**
     * ✅ SOLUTION A:
     * Delete batch with FULL cascade (no FK failures, no silent rollbacks)
     */
    public function deleteBatch(Batch $batch): bool
    {
        return DB::transaction(function () use ($batch) {

            // 1️⃣ Delete attendances linked to this batch's phases
            Attendance::whereIn(
                'phase_id',
                $batch->phases()->pluck('id')
            )->delete();

            // 2️⃣ Delete aspirants belonging to this batch
            $batch->aspirants()->delete();

            // 3️⃣ Delete phases
            $batch->phases()->delete();

            // 4️⃣ Finally delete the batch itself
            $batch->delete();

            return true;
        });
    }

    /**
     * Complete batch and mark aspirants as installed
     */
    public function completeBatch(Batch $batch): Batch
    {
        return DB::transaction(function () use ($batch) {

            $installmentPhase = $batch->phases()
                ->where('phase_number', 5)
                ->first();

            if ($installmentPhase) {
                $presentAspirantIds = Attendance::where('phase_id', $installmentPhase->id)
                    ->where('status', 'present')
                    ->pluck('aspirant_id');

                $batch->aspirants()
                    ->whereIn('id', $presentAspirantIds)
                    ->update(['is_installed' => true]);
            }

            $batch->update([
                'status'       => 'completed',
                'completed_at' => now(),
            ]);

            return $batch;
        });
    }
}
