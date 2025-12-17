<?php

namespace App\Services;

use App\Models\Aspirant;
use App\Models\Batch;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AspirantService
{
    /**
     * Generate unique aspirant ID in format: YY-NNNN (e.g., 25-0001)
     * where YY is the current year and NNNN is the sequential count
     */
    public function generateAspirantId(Batch $batch): string
    {
        // Year as last two digits (e.g. 25 for 2025)
        $yearTwoDigits = (int) $batch->created_at->format('y');

        // Derive batch number from name, e.g. "2025-1" => 1
        $batchNumber = 1;
        if (!empty($batch->name) && str_contains($batch->name, '-')) {
            [$yearStr, $batchNumberStr] = explode('-', $batch->name, 2);
            $batchNumber = (int) $batchNumberStr ?: 1;
        }

        // Prefix: YY + B -> 25 + 1 = 251, 25 + 2 = 252, etc.
        $prefix = $yearTwoDigits . $batchNumber;

        // Find last aspirant ID in THIS batch with this prefix
        $last = Aspirant::where('batch_id', $batch->id)
            ->where('aspirant_id', 'like', $prefix . '-%')
            ->orderBy('aspirant_id', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->aspirant_id, strpos($last->aspirant_id, '-') + 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $sequence = str_pad($nextNumber, 4, '0', STR_PAD_LEFT); // 0001, 0002, ...

        return $prefix . '-' . $sequence; // e.g. 251-0001, 252-0001
    }

    /**
     * Check for duplicate aspirants based on first and last name.
     * Only considers aspirants that are already installed as duplicates.
     * Returns array with 'is_duplicate' boolean and 'duplicate' aspirant if found.
     */
    public function checkDuplicate(string $firstName, string $lastName, ?int $excludeId = null): array
    {
        $query = Aspirant::where('first_name', $firstName)
            ->where('last_name', $lastName)
            // NEW: only treat installed aspirants as duplicates
            ->where('is_installed', true)
            ->with([
                'zone:id,zone_number,name',
                'chapel:id,name',
                'batch:id,name,status'
            ]);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $duplicate = $query->first();

        return [
            'is_duplicate' => $duplicate !== null,
            'duplicate'    => $duplicate,
        ];
    }

    /**
     * Create aspirant
     */
    public function createAspirant(array $data, int $userId, int $batchId): Aspirant
    {
        $batch = Batch::findOrFail($batchId);

        $data['aspirant_id'] = $this->generateAspirantId($batch);
        $data['added_by']    = $userId;
        $data['batch_id']    = $batchId;

        $aspirant = Aspirant::create($data);

        // Create attendance records for all active phases
        $this->createAttendanceForAspirant($aspirant);

        return $aspirant;
    }

    /**
     * Create attendance records for aspirant based on batch phases
     */
    protected function createAttendanceForAspirant(Aspirant $aspirant): void
    {
        $batch  = $aspirant->batch;
        $phases = $batch->phases;

        foreach ($phases as $phase) {
            // Only create attendance for Phase 1 if it's not completed yet
            if ($phase->phase_number === 1 && $phase->status !== 'completed') {
                Attendance::create([
                    'aspirant_id' => $aspirant->id,
                    'phase_id'    => $phase->id,
                    'status'      => 'absent', // Mark as absent since added after recruitment started
                ]);
            }
            // Don't create attendance for other phases if they're already active
        }
    }

    /**
     * Replace duplicate aspirant
     */
    public function replaceDuplicate(Aspirant $original, array $newData): Aspirant
    {
        return DB::transaction(function () use ($original, $newData) {
            $original->update($newData);
            return $original;
        });
    }

    /**
     * Import aspirants from CSV with duplicate detection
     */
    public function importFromCsv(array $csvData, int $userId, int $batchId): array
    {
        $imported   = [];
        $errors     = [];
        $duplicates = [];

        foreach ($csvData as $index => $row) {
            try {
                // Check for duplicates (only against installed aspirants)
                $duplicateCheck = $this->checkDuplicate(
                    $row['first_name'],
                    $row['last_name']
                );

                if ($duplicateCheck['is_duplicate']) {
                    $duplicates[] = [
                        'row'      => $index + 2, // +2 because index is 0-based and row 1 is header
                        'data'     => $row,
                        'existing' => $duplicateCheck['duplicate'],
                    ];
                    continue; // Skip this row
                }

                $birthdate = null;
                if (!empty($row['birthdate'])) {
                    $birthdate = date('Y-m-d', strtotime($row['birthdate']));
                }

                $aspirant = $this->createAspirant([
                    'first_name'     => $row['first_name'],
                    'last_name'      => $row['last_name'],
                    'contact_number' => $row['contact_number'],
                    'birthdate'      => $birthdate,
                    'zone_id'        => $row['zone_id'],
                    'chapel_id'      => $row['chapel_id'],
                ], $userId, $batchId);

                $imported[] = $aspirant;
            } catch (\Exception $e) {
                $errors[] = [
                    'row'   => $index + 2, // +2 because index is 0-based and row 1 is header
                    'error' => $e->getMessage(),
                ];
            }
        }

        return [
            'imported'   => $imported,
            'duplicates' => $duplicates,
            'errors'     => $errors,
        ];
    }
}
