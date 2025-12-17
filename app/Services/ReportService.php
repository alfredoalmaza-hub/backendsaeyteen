<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Aspirant;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportService
{
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(): array
    {
        $activeBatch = Batch::where('status', 'active')
            ->withCount('aspirants')
            ->with('phases')
            ->first();

        $totalBatches = Batch::count();
        $totalAspirants = Aspirant::count();
        $installedAspirants = Aspirant::where('is_installed', true)->count();

        $stats = [
            'total_batches' => $totalBatches,
            'total_aspirants' => $totalAspirants,
            'installed_aspirants' => $installedAspirants,
            'active_batch' => $activeBatch ? [
                'id' => $activeBatch->id,
                'name' => $activeBatch->name,
                'total_aspirants' => $activeBatch->aspirants_count,
                'active_phase' => $activeBatch->activePhase(),
            ] : null,
        ];

        return $stats;
    }

    /**
     * Get recruitment analytics
     */
    public function getRecruitmentAnalytics(?int $batchId = null): array
    {
        $query = Batch::query();

        if ($batchId) {
            $query->where('id', $batchId);
        }

        $batches = $query
            ->withCount([
                'aspirants',
                'aspirants as installed_count' => fn($q) => $q->where('is_installed', true),
                'phases as phases_completed' => fn($q) => $q->where('status', 'completed')
            ])
            ->get();

        $analytics = $batches->map(function ($batch) {
            return [
                'batch_id' => $batch->id,
                'batch_name' => $batch->name,
                'status' => $batch->status,
                'total_aspirants' => $batch->aspirants_count,
                'installed_count' => $batch->installed_count,
                'phases_completed' => $batch->phases_completed,
                'created_at' => $batch->created_at,
                'completed_at' => $batch->completed_at,
            ];
        });

        return $analytics->toArray();
    }

    /**
     * Generate batch report PDF
     */
    public function generateBatchReport(Batch $batch): \Illuminate\Http\Response
    {
        $aspirants = $batch->aspirants()
            ->with(['zone', 'chapel', 'addedBy'])
            ->where('is_installed', true)
            ->get();

        $data = [
            'batch' => $batch,
            'aspirants' => $aspirants,
            'generated_at' => now(),
        ];

        $pdf = Pdf::loadView('reports.batch', $data);

        return $pdf->download($batch->name . '_report.pdf');
    }

    /**
     * Get installed aspirants by batch
     */
    /**
     * Get installed aspirants by batch
     */
    public function getInstalledAspirantsByBatch(int $batchId): array
    {
        $batch = Batch::with(['aspirants' => function ($query) {
            $query->where('is_installed', true)
                ->select(['id', 'aspirant_id', 'first_name', 'last_name', 'contact_number', 'birthdate', 'zone_id', 'chapel_id', 'batch_id', 'added_by'])
                ->with([
                    'zone:id,zone_number,name',
                    'chapel:id,name',
                    'addedBy:id,username'
                ]);
        }])->findOrFail($batchId);

        return [
            'batch' => $batch,
            'aspirants' => $batch->aspirants,
            'total_installed' => $batch->aspirants->count(),
        ];
    }

    /**
     * Get all batches with installed aspirants
     */
    public function getAllBatchesWithInstalledAspirants(): array
    {
        $batches = Batch::withCount([
            'aspirants',
            'aspirants as installed_count' => function ($query) {
                $query->where('is_installed', true);
            }
        ])->get();

        return $batches->map(function ($batch) {
            return [
                'id' => $batch->id,
                'name' => $batch->name,
                'status' => $batch->status,
                'total_aspirants' => $batch->aspirants_count,
                'installed_count' => $batch->installed_count,
                'created_at' => $batch->created_at,
                'completed_at' => $batch->completed_at,
            ];
        })->toArray();
    }
}
